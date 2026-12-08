// Handles add-to-cart and optimistic quantity controls on the menu page.
// Interacts with menu.php, cart.php, product-card.php, and catalog.js.

const MENU_CART_DEBOUNCE_MS = 2000;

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

    const debounceMs = Number(grid.dataset.debounceMs) || MENU_CART_DEBOUNCE_MS;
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

if (typeof document !== "undefined") {
    initializeAddToCart();
    initializeMenuQuantity();
}
