// public/assets/js/cart.js
// Interacts with public/views/logic/menu.php, cart.php, and checkout.php,
// public/components/cart-item.php, and checkout.js.


// NOTE: using js api calls to prevent page reloads
// using php will refresh on every add and removal
const DEBOUNCE_VALUE = 2000;

function initializeAddToCart() {
    const buttons = document.querySelectorAll(".product-card__add");

    buttons.forEach((button) => {
        button.addEventListener("click", async () => {
            const card = button.closest(".product-card");
            const requestBody = new URLSearchParams({
                product_id: button.dataset.productId,
            });

            button.disabled = true;
            button.textContent = "Adding...";

            try {
                const response = await fetch("/views/logic/menu.php", {
                    method: "POST",
                    headers: {
                        Accept: "application/json",
                        "Content-Type": "application/x-www-form-urlencoded",
                    },
                    body: requestBody.toString(),
                });
                const result = await response.json();

                if (response.status === 401 && result.requires_login) {
                    window.location.assign("/views/logic/login.php");
                    return;
                }

                if (!response.ok || !result.success) {
                    throw new Error(result.message || "Unable to update the cart.");
                }

                card.dataset.inCart = "true";
                button.textContent = "Added";
                document.querySelector(".filter-form")?.dispatchEvent(
                    new Event("change")
                );
            } catch (error) {
                button.disabled = false;
                button.textContent = "Add to order";
            }
        });
    });
}

function updateCheckoutSummary(summary) {
    const itemsTotal = document.querySelector(".checkout-summary__items-total");
    const taxTotal = document.querySelector(".checkout-summary__tax-total");
    const grandTotal = document.querySelector(".checkout-summary__grand-total");

    if (itemsTotal) {
        itemsTotal.textContent = `$${summary.items}`;
    }

    if (taxTotal) {
        taxTotal.textContent = `$${summary.tax}`;
    }

    if (grandTotal) {
        grandTotal.textContent = `$${summary.total}`;
    }
}

function calculateCartTotals(items, taxRate) {
    const subtotalCents = items.reduce(
        (subtotal, item) => subtotal
            + (Math.round(Number(item.unitPrice) * 100) * Number(item.quantity)),
        0
    );
    const taxCents = Math.round(subtotalCents * taxRate);

    return {
        items: (subtotalCents / 100).toFixed(2),
        tax: (taxCents / 100).toFixed(2),
        total: ((subtotalCents + taxCents) / 100).toFixed(2),
    };
}

function initializeCartQuantity() {
    const cartList = document.querySelector(".cart-list");
    const checkoutSummary = document.querySelector(".checkout-summary");

    if (!cartList || !checkoutSummary) {
        return;
    }


    // we use a ui trick (optimistic updates via debouncing)
    const debounceMs = Number(cartList.dataset.debounceMs) || DEBOUNCE_VALUE;
    const pendingUpdates = new Map();
    const updateVersions = new Map();
    let updateTimer;

    const updateSummaryLine = (productId, quantity, unitPrice) => {
        const summaryItem = document.querySelector(`.checkout-summary__item[data-product-id="${productId}"]`);

        if (!summaryItem) {
            return;
        }

        summaryItem.hidden = quantity === 0;
        summaryItem.querySelector(".checkout-summary__item-label span").textContent = quantity;
        summaryItem.querySelector(".checkout-summary__item-price").textContent = `$${(Number(unitPrice) * quantity).toFixed(2)}`;
    };

    const updateOptimisticTotals = () => {
        const items = [...cartList.querySelectorAll(".cart-item:not([hidden])")]
            .map((cartItem) => ({
                unitPrice: cartItem.dataset.unitPrice,
                quantity: cartItem.dataset.quantity,
            }));
        const totals = calculateCartTotals(
            items,
            Number(checkoutSummary.dataset.taxRate)
        );

        updateCheckoutSummary(totals);
    };

    const persistQuantity = async (cartItem, version) => {
        const productId = cartItem.dataset.productId;
        const quantity = Number(cartItem.dataset.quantity);
        const requestBody = new URLSearchParams({ product_id: productId, quantity });

        try {
            const response = await fetch("/views/logic/cart.php", {
                method: "POST",
                headers: {
                    Accept: "application/json",
                    "Content-Type": "application/x-www-form-urlencoded",
                },
                body: requestBody.toString(),
            });
            const result = await response.json();

            if (response.status === 401 && result.requires_login) {
                window.location.assign("/views/logic/login.php");
                return;
            }

            // on response fail, throw error to reload page
            if (!response.ok || !result.success) {
                throw new Error(result.message || "Unable to update the cart.");
            }

            if (updateVersions.get(productId) !== version) {
                return;
            }

            const summaryItem = document.querySelector(`.checkout-summary__item[data-product-id="${productId}"]`);

            if (result.removed) {
                cartItem.remove();
                summaryItem?.remove();
            } else {
                cartItem.dataset.quantity = result.quantity;
                cartItem.querySelector(".cart-item__amount").textContent = result.quantity;
                updateSummaryLine(
                    productId,
                    result.quantity,
                    cartItem.dataset.unitPrice
                );
            }

            updateOptimisticTotals();
        } catch (error) {
            window.location.reload();
        }
    };

    const persistPendingUpdates = () => {
        const updates = [...pendingUpdates.values()];
        pendingUpdates.clear();

        updates.forEach(({ cartItem, version }) => {
            persistQuantity(cartItem, version);
        });
    };

    cartList.addEventListener("click", (event) => {
        const button = event.target.closest(".cart-item__quantity-button");

        if (!button) {
            return;
        }

        const cartItem = button.closest(".cart-item");
        const productId = cartItem.dataset.productId;
        const currentQuantity = Number(cartItem.dataset.quantity);
        const stockQuantity = Number(cartItem.dataset.stock);
        const requestedQuantity = Math.max(
            0,
            Math.min(currentQuantity + Number(button.dataset.change), stockQuantity)
        );

        if (requestedQuantity === currentQuantity) {
            return;
        }

        cartItem.dataset.quantity = requestedQuantity;
        cartItem.querySelector(".cart-item__amount").textContent = requestedQuantity;
        cartItem.hidden = requestedQuantity === 0;
        updateSummaryLine(productId, requestedQuantity, cartItem.dataset.unitPrice);
        updateOptimisticTotals();

        const version = (updateVersions.get(productId) || 0) + 1;
        updateVersions.set(productId, version);
        pendingUpdates.set(productId, { cartItem, version });
        clearTimeout(updateTimer);
        updateTimer = setTimeout(persistPendingUpdates, debounceMs);
    });
}

if (typeof document !== "undefined") {
    initializeAddToCart();
    initializeCartQuantity();
}

if (typeof module !== "undefined" && module.exports) {
    module.exports = { calculateCartTotals };
}

