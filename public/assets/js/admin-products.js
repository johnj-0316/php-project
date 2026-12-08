// Handles inline stock and product-detail updates on the admin products page.
// Interacts with admin-product-row.php and admin/products.php.

function initializeAdminProducts() {
    const list = document.querySelector(".admin-products__list");

    if (!list) {
        return;
    }

    const requestUpdate = async (body) => {
        const response = await fetch("/views/logic/admin/products.php", {
            method: "POST",
            headers: {
                Accept: "application/json",
                "Content-Type": "application/x-www-form-urlencoded",
            },
            body: body.toString(),
        });
        const result = await response.json();

        if (response.status === 401 && result.requires_login) {
            window.location.assign("/views/logic/login.php");
            return null;
        }

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Unable to update the product.");
        }

        return result;
    };

    const deleteProduct = async (deleteButton) => {
        const row = deleteButton.closest(".admin-product");
        const name = row.querySelector('input[name="name"]').value;

        if (!window.confirm(`Delete "${name}"? It will be removed from the menu and all carts.`)) {
            return;
        }

        deleteButton.disabled = true;

        try {
            const result = await requestUpdate(new URLSearchParams({
                action: "delete_product",
                product_id: row.dataset.productId,
            }));

            if (result === null) {
                return;
            }

            row.remove();
            updateProductCount();
        } catch (error) {
            window.alert(error.message);
            deleteButton.disabled = false;
        }
    };

    const updateProductCount = () => {
        const count = document.querySelector(".admin-products__count");
        const shownItems = Math.max(0, Number(count.dataset.shownItems) - 1);
        const totalItems = Math.max(0, Number(count.dataset.totalItems) - 1);

        count.dataset.shownItems = shownItems;
        count.dataset.totalItems = totalItems;
        count.textContent = `Showing ${shownItems} out of ${totalItems} products`;

        const emptyState = list.querySelector(".empty-state");

        if (emptyState && shownItems === 0) {
            emptyState.hidden = false;
        }
    };

    list.addEventListener("click", async (event) => {
        const editButton = event.target.closest(".admin-product__edit");

        if (editButton) {
            const details = editButton.closest(".admin-product")
                .querySelector(".admin-product__details");
            details.hidden = !details.hidden;
            return;
        }

        const deleteButton = event.target.closest(".admin-product__delete");

        if (deleteButton) {
            await deleteProduct(deleteButton);
            return;
        }

        const stockButton = event.target.closest(".admin-product__stock button");

        if (!stockButton) {
            return;
        }

        const row = stockButton.closest(".admin-product");
        const stockValue = row.querySelector(".admin-product__stock-value");
        const stockInput = row.querySelector('input[name="stock_quantity"]');
        const body = new URLSearchParams({
            action: "adjust_stock",
            product_id: row.dataset.productId,
            change: stockButton.dataset.change,
        });

        stockButton.disabled = true;

        try {
            const result = await requestUpdate(body);

            if (result === null) {
                return;
            }

            stockValue.textContent = result.stock_quantity;
            stockInput.value = result.stock_quantity;
        } catch (error) {
            window.alert(error.message);
        } finally {
            stockButton.disabled = false;
        }
    });

    list.addEventListener("submit", async (event) => {
        const form = event.target.closest(".admin-product__details");

        if (!form) {
            return;
        }

        event.preventDefault();

        const row = form.closest(".admin-product");
        const saveButton = form.querySelector(".admin-product__save");
        const body = new URLSearchParams(new FormData(form));
        body.set("action", "update_product");
        saveButton.disabled = true;
        saveButton.textContent = "Saving...";

        try {
            const result = await requestUpdate(body);

            if (result === null) {
                return;
            }

            row.querySelector(".admin-product__name").textContent = result.product.name;
            row.querySelector(".admin-product__stock-value").textContent =
                result.product.stock_quantity;
            row.querySelector(".admin-product__image").src = result.product.image_url;
            form.hidden = true;
        } catch (error) {
            window.alert(error.message);
        } finally {
            saveButton.disabled = false;
            saveButton.textContent = "Save";
        }
    });
}

if (typeof document !== "undefined") {
    initializeAdminProducts();
}

