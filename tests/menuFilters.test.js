const assert = require("node:assert/strict");
const {
    normalizeMenuTag,
    productMatchesFilters,
} = require("../public/assets/js/catalog.js");

const card = {
    dataset: {
        category: "Sides & Soups",
        price: "12.50",
        inCart: "false",
    },
};

assert.equal(normalizeMenuTag("Sides & Soups"), "sides-soups");
assert.equal(productMatchesFilters(card, {
    tags: new Set(["sides-soups"]),
    minimumPrice: 10,
    maximumPrice: 15,
    cartStatus: "not-in-cart",
}), true);
assert.equal(productMatchesFilters(card, {
    tags: new Set(["desserts"]),
    minimumPrice: null,
    maximumPrice: null,
    cartStatus: "",
}), false);
assert.equal(productMatchesFilters(card, {
    tags: new Set(),
    minimumPrice: 13,
    maximumPrice: null,
    cartStatus: "",
}), false);
assert.equal(productMatchesFilters(card, {
    tags: new Set(),
    minimumPrice: null,
    maximumPrice: null,
    cartStatus: "in-cart",
}), false);

console.log("Menu filter tests passed.");
