// Places the current cart order, then sends its confirmation through EmailJS.
// Interacts with checkout.php, cartPage.js, and the external EmailJS browser SDK.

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
            const response = await fetch("/views/logic/checkout.php", {
                method: "POST",
                headers: {
                    Accept: "application/json",
                },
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
            const { admin_notifications: adminNotifications = [], ...customerEmail } =
                placedOrder;

            const publicKey = placeOrderButton.dataset.emailjsPublicKey;
            const serviceId = placeOrderButton.dataset.emailjsServiceId;
            const templateId = placeOrderButton.dataset.emailjsTemplateId;
            const adminTemplateId =
                placeOrderButton.dataset.emailjsAdminTemplateId || templateId;

            if (!publicKey || !serviceId || !templateId || !window.emailjs) {
                throw new Error(
                    `Order ${placedOrder.order_id} was placed, but the confirmation email is not configured.`
                );
            }

            await window.emailjs.send(
                serviceId,
                templateId,
                customerEmail,
                { publicKey }
            );

            // one email per product admin; a failed admin email never blocks the customer
            const adminResults = await Promise.allSettled(
                adminNotifications.map((notification) => window.emailjs.send(
                    serviceId,
                    adminTemplateId,
                    notification,
                    { publicKey }
                ))
            );

            adminResults
                .filter((adminResult) => adminResult.status === "rejected")
                .forEach((adminResult) => console.error("Admin order email failed", adminResult.reason));

            placeOrderButton.textContent = `Order ${placedOrder.order_id} placed`;
            window.setTimeout(() => {
                window.location.assign("/views/logic/orders.php");
            }, 1500);
        } catch (error) {
            if (placedOrder !== null) {
                placeOrderButton.textContent = `Order ${placedOrder.order_id} placed`;
                window.alert(error.message);
                window.setTimeout(() => {
                    window.location.assign("/views/logic/orders.php");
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

