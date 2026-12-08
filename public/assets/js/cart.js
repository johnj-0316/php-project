// public/assets/js/cart.js
// Interacts with public/views/logic/menu.php, cart.php, and checkout.php,
// public/components/cart-item.php, and checkout.js.


// NOTE: using js api calls to prevent page reloads
// using php will refresh on every add and removal
const DEBOUNCE_VALUE = 2000;

// in place of react, we edit button directly with js

function refreshMenuFilters() {
    document.querySelector(".filter-form")?.dispatchEvent(new Event("change"));
}

function replaceAddButtonWithQuantity(button, quantity) {
    const quantityControl = document.createElement("div");
    const decrease = document.createElement("button");
    const amount = document.createElement("span");
    const increase = document.createElement("button");

    quantityControl.className = "product-card__quantity-control";
    decrease.type = "button";
    decrease.dataset.change = "-1";
    decrease.textContent = "−";
    amount.className = "product-card__quantity-value";
    amount.textContent = quantity;
    increase.type = "button";
    increase.dataset.change = "1";
    increase.textContent = "+";
    quantityControl.append(decrease, amount, increase);
    button.replaceWith(quantityControl);
}

function replaceQuantityWithAddButton(quantityControl, productId) {
    const button = document.createElement("button");

    button.className = "product-card__add";
    button.type = "button";
    button.dataset.productId = productId;
    button.textContent = "Add to order";
    quantityControl.replaceWith(button);
}

function initializeAddToCart() {
    const grid = document.querySelector(".product-grid");

    if (!grid) {
        return;
    }

    grid.addEventListener("click", async (event) => {
        const button = event.target.closest(".product-card__add");

        if (!button) {
            return;
        }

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
            replaceAddButtonWithQuantity(button, result.quantity);
            // run again after in cart status changes
            refreshMenuFilters();
        } catch (error) {
            button.disabled = false;
            button.textContent = "Add to order";
        }
    });
}

function initializeMenuQuantity() {
    const grid = document.querySelector(".product-grid");

    if (!grid) {
        return;
    }

    const debounceMs = Number(grid.dataset.debounceMs) || DEBOUNCE_VALUE;
    const pendingUpdates = new Map();
    const updateVersions = new Map();
    let updateTimer;

    const persistQuantity = async (card, version, quantity) => {
        const productId = card.dataset.productId;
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

            const quantityControl = card.querySelector(
                ".product-card__quantity-control"
            );

            if (result.removed) {
                replaceQuantityWithAddButton(quantityControl, productId);
                card.dataset.inCart = "false";
            } else {
                quantityControl.querySelector(
                    ".product-card__quantity-value"
                ).textContent = result.quantity;
                card.dataset.inCart = "true";
            }

            refreshMenuFilters();
        } catch (error) {
            window.location.reload();
        }
    };

    const persistPendingUpdates = () => {
        const updates = [...pendingUpdates.values()];
        pendingUpdates.clear();

        updates.forEach(({ card, version, quantity }) => {
            persistQuantity(card, version, quantity);
        });
    };

    grid.addEventListener("click", (event) => {
        const button = event.target.closest(".product-card__quantity-control button");

        if (!button) {
            return;
        }

        const card = button.closest(".product-card");
        const amount = card.querySelector(".product-card__quantity-value");
        const productId = card.dataset.productId;
        const currentQuantity = Number(amount.textContent);
        const stockQuantity = Number(card.dataset.stock);
        const requestedQuantity = Math.max(
            0,
            Math.min(currentQuantity + Number(button.dataset.change), stockQuantity)
        );

        if (requestedQuantity === currentQuantity) {
            return;
        }

        amount.textContent = requestedQuantity;
        card.dataset.inCart = requestedQuantity > 0 ? "true" : "false";
        refreshMenuFilters();

        const version = (updateVersions.get(productId) || 0) + 1;
        updateVersions.set(productId, version);
        pendingUpdates.set(productId, {
            card,
            version,
            quantity: requestedQuantity,
        });
        clearTimeout(updateTimer);
        updateTimer = setTimeout(persistPendingUpdates, debounceMs);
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
    const placeOrderButton = document.querySelector(".cart-summary__place-order");

    if (!cartList || !checkoutSummary || !placeOrderButton) {
        return;
    }

    // we use a ui trick (optimistic updates via debouncing)
    const debounceMs = Number(cartList.dataset.debounceMs) || DEBOUNCE_VALUE;
    const pendingUpdates = new Map();
    const updateVersions = new Map();
    let updateTimer;
    let activeRequests = 0;

    const syncPlaceOrderState = () => {
        placeOrderButton.disabled = pendingUpdates.size > 0 || activeRequests > 0;
        placeOrderButton.textContent = placeOrderButton.disabled ? "Processing..." : "Place Order"
    };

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
    initializeAddToCart();
    initializeMenuQuantity();
    initializeCartQuantity();
}

if (typeof module !== "undefined" && module.exports) {
    module.exports = { calculateCartTotals };
}

