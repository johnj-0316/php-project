// Handles optimistic cart-page quantities, totals, and debounced persistence.
// Interacts with cart.php, cart-item.php, cart.view.php, and checkout.js.

const CART_PAGE_DEBOUNCE_MS = 2000;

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
    const placeOrderButton = document.querySelector(".cart-summary__place-order");
    const emptyState = cartList?.querySelector(".empty-state");

    if (!cartList || !checkoutSummary || !placeOrderButton) {
        return;
    }

    const debounceMs = Number(cartList.dataset.debounceMs) || CART_PAGE_DEBOUNCE_MS;
    const pendingUpdates = new Map();
    const updateVersions = new Map();
    let updateTimer;
    let activeRequests = 0;

    // button state checker after timer ends or cart updates

    const syncPlaceOrderState = () => {
        const isUpdating = pendingUpdates.size > 0 || activeRequests > 0;
        const isCartEmpty = cartList.querySelector(
            ".cart-item:not([hidden])"
        ) === null;

        placeOrderButton.disabled = isUpdating || isCartEmpty;
        placeOrderButton.textContent = isUpdating
            ? "Processing..."
            : "Place Order";
    };

    // ui update after writes

    const updateSummaryLine = (productId, quantity, unitPrice) => {
        const summaryItem = document.querySelector(
            `.checkout-summary__item[data-product-id="${productId}"]`
        );

        if (!summaryItem) {
            return;
        }

        summaryItem.hidden = quantity === 0;
        summaryItem.querySelector(".checkout-summary__item-label span").textContent = quantity;
        summaryItem.querySelector(".checkout-summary__item-price").textContent =
            `$${(Number(unitPrice) * quantity).toFixed(2)}`;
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

        if (emptyState) {
            emptyState.hidden = items.length > 0;
        }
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

            if (!response.ok || !result.success) {
                throw new Error(result.message || "Unable to update the cart.");
            }

            if (updateVersions.get(productId) !== version) {
                return;
            }

            const summaryItem = document.querySelector(
                `.checkout-summary__item[data-product-id="${productId}"]`
            );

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
        } finally {
            activeRequests -= 1;
            syncPlaceOrderState();
        }
    };

    const persistPendingUpdates = () => {
        const updates = [...pendingUpdates.values()];
        pendingUpdates.clear();
        activeRequests += updates.length;
        syncPlaceOrderState();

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
        syncPlaceOrderState();
        clearTimeout(updateTimer);
        updateTimer = setTimeout(persistPendingUpdates, debounceMs);
    });
}

if (typeof document !== "undefined") {
    initializeCartQuantity();
}

if (typeof module !== "undefined" && module.exports) {
    module.exports = { calculateCartTotals };
}
