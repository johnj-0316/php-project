// public/assets/js/catalog.js
// Interacts with public/views/logic/menu.php, public/components/product-card.php,
// and menuCart.js.

function cleanMenuSearch(search, maxLength = 100) {
    return search
        .replace(/[\u0000-\u001F\u007F]/g, " ")
        .trim()
        .replace(/\s+/g, " ")
        .slice(0, maxLength);
}

function initializeMenuSearch() {
    const form = document.querySelector(".menu-search");
    const input = form?.querySelector('input[name="search"]');

    if (!form || !input) {
        return;
    }

    // debounce after 750 ms
    const debounceMs = Number(input.dataset.debounceMs) || 750;
    let debounceTimer;

    input.addEventListener("input", () => {
        clearTimeout(debounceTimer);

        debounceTimer = setTimeout(() => {
            input.value = cleanMenuSearch(input.value, input.maxLength);
            form.requestSubmit();
        }, debounceMs);
    });
}

function normalizeMenuTag(tag) {
    return tag
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9]+/g, "-")
        .replace(/^-+|-+$/g, "");
}

function productMatchesFilters(card, filters) {
    const category = normalizeMenuTag(card.dataset.category || "");
    const price = Number(card.dataset.price);
    const isInCart = card.dataset.inCart === "true";

    if (filters.tags.size > 0 && !filters.tags.has(category)) {
        return false;
    }

    if (filters.minimumPrice !== null && price < filters.minimumPrice) {
        return false;
    }

    if (filters.maximumPrice !== null && price > filters.maximumPrice) {
        return false;
    }

    if (filters.cartStatus === "in-cart" && !isInCart) {
        return false;
    }

    if (filters.cartStatus === "not-in-cart" && isInCart) {
        return false;
    }

    return true;
}

function optionalPrice(input) {
    if (input.value.trim() === "") {
        return null;
    }

    const price = Number(input.value);

    return Number.isFinite(price) ? price : null;
}

function initializeMenuFilters() {
    const form = document.querySelector(".filter-form");
    const cards = [...document.querySelectorAll(".product-card")];
    const resultCount = document.querySelector(".product-results__count");
    const emptyState = document.querySelector(".product-results .empty-state");

    if (!form || !resultCount) {
        return;
    }

    const minimumPriceInput = form.querySelector('input[name="minimum_price"]');
    const maximumPriceInput = form.querySelector('input[name="maximum_price"]');

    const applyFilters = () => {
        const tags = new Set(
            [...form.querySelectorAll('input[name="tags[]"]:checked')]
                .map((input) => input.value)
        );
        const selectedCartStatus = form.querySelector(
            'input[name="cart_status"]:checked'
        );
        const filters = {
            tags,
            minimumPrice: optionalPrice(minimumPriceInput),
            maximumPrice: optionalPrice(maximumPriceInput),
            cartStatus: selectedCartStatus?.value || "",
        };
        let visibleItems = 0;

        cards.forEach((card) => {
            const isVisible = productMatchesFilters(card, filters);
            card.hidden = !isVisible;
            visibleItems += isVisible ? 1 : 0;
        });

        resultCount.textContent =
            `Showing ${visibleItems} out of ${resultCount.dataset.totalItems} items`;

        if (emptyState) {
            emptyState.hidden = visibleItems > 0;
        }
    };

    // every time we update the filter, it will apply them automatically

    form.addEventListener("submit", (event) => event.preventDefault());
    form.addEventListener("change", applyFilters);
    minimumPriceInput.addEventListener("input", applyFilters);
    maximumPriceInput.addEventListener("input", applyFilters);
    applyFilters();
}

// basically comparator class in java

function compareMenuProducts(left, right, sortBy, direction) {
    const multiplier = direction === "desc" ? -1 : 1;
    let comparison;

    if (sortBy === "price" || sortBy === "stock") {
        comparison = Number(left.dataset[sortBy]) - Number(right.dataset[sortBy]);
    } else {
        comparison = (left.dataset[sortBy] || "").localeCompare(
            right.dataset[sortBy] || "",
            undefined,
            { sensitivity: "base" }
        );
    }

    return comparison * multiplier;
}

// reactive sort button using function

function initializeMenuSorting() {
    const grid = document.querySelector(".product-grid");
    const sortSelect = document.querySelector(".menu-sort");
    const directionButton = document.querySelector(".menu-sort-direction");

    if (!grid || !sortSelect || !directionButton) {
        return;
    }

    const applySorting = () => {
        const cards = [...grid.querySelectorAll(".product-card")];
        const direction = directionButton.dataset.direction;

        cards
            .sort((left, right) => compareMenuProducts(
                left,
                right,
                sortSelect.value,
                direction
            ))
            .forEach((card) => grid.append(card));
    };

    sortSelect.addEventListener("change", applySorting);
    directionButton.addEventListener("click", () => {
        const isAscending = directionButton.dataset.direction === "asc";
        directionButton.dataset.direction = isAscending ? "desc" : "asc";
        directionButton.title = isAscending
            ? "Descending"
            : "Ascending";
        directionButton.querySelector("i").className = isAscending
            ? "fa-solid fa-arrow-down-wide-short"
            : "fa-solid fa-arrow-up-short-wide";
        applySorting();
    });
}

// run on domload

if (typeof document !== "undefined") {
    initializeMenuSearch();
    initializeMenuFilters();
    initializeMenuSorting();
}

// exports for testing

if (typeof module !== "undefined" && module.exports) {
    module.exports = {
        cleanMenuSearch,
        normalizeMenuTag,
        productMatchesFilters,
        compareMenuProducts,
    };
}

