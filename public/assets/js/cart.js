// public/assets/js/cart.js
// Interacts with public/views/logic/menu.php, cart.php, and checkout.php,
// public/components/cart-item.php, and checkout.js.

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

if (typeof document !== "undefined") {
    initializeAddToCart();
}

