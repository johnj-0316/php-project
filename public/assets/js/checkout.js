// Places the current cart order, then sends its confirmation through EmailJS.
// Interacts with cart.php, cart.js, and the external EmailJS browser SDK.

function initializeCheckout() {
    const placeOrderButton = document.querySelector(".cart-summary__place-order");

    if (!placeOrderButton) {
        return;
    }

    placeOrderButton.addEventListener("click", async () => {
        if (placeOrderButton.disabled) {
            return;
        }

        const originalText = placeOrderButton.textContent.trim();
        let placedOrder = null;
        placeOrderButton.disabled = true;
        placeOrderButton.textContent = "Placing order...";

        try {
            const response = await fetch("/views/logic/cart.php", {
                method: "POST",
                headers: {
                    Accept: "application/json",
                    "Content-Type": "application/x-www-form-urlencoded",
                },
                body: new URLSearchParams({ action: "place_order" }).toString(),
            });
            const result = await response.json();

            if (response.status === 401 && result.requires_login) {
                window.location.assign("/views/logic/login.php");
                return;
            }

            if (!response.ok || !result.success) {
                throw new Error(result.message || "Unable to place the order.");
            }

            placedOrder = result.order;

            const publicKey = placeOrderButton.dataset.emailjsPublicKey;
            const serviceId = placeOrderButton.dataset.emailjsServiceId;
            const templateId = placeOrderButton.dataset.emailjsTemplateId;

            if (!publicKey || !serviceId || !templateId || !window.emailjs) {
                throw new Error(
                    `Order ${placedOrder.order_id} was placed, but the confirmation email is not configured.`
                );
            }

            await window.emailjs.send(
                serviceId,
                templateId,
                placedOrder,
                { publicKey }
            );

            placeOrderButton.textContent = `Order ${placedOrder.order_id} placed`;
            window.setTimeout(() => {
                window.location.assign("/views/logic/menu.php");
            }, 1500);
        } catch (error) {
            if (placedOrder !== null) {
                placeOrderButton.textContent = `Order ${placedOrder.order_id} placed`;
                window.alert(error.message);
                window.setTimeout(() => {
                    window.location.assign("/views/logic/menu.php");
                }, 1500);
                return;
            }

            placeOrderButton.disabled = false;
            placeOrderButton.textContent = originalText;
            window.alert(error.message || "Unable to place the order.");
        }
    });
}

if (typeof document !== "undefined") {
    initializeCheckout();
}

