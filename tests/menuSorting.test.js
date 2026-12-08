const assert = require("node:assert/strict");
const { compareMenuProducts } = require("../public/assets/js/catalog.js");

const burger = {
    dataset: {
        name: "Burger",
        category: "Main Dishes",
        price: "12.99",
        stock: "30",
    },
};
const cake = {
    dataset: {
        name: "Cake",
        category: "Desserts",
        price: "7.50",
        stock: "10",
    },
};

assert.ok(compareMenuProducts(burger, cake, "name", "asc") < 0);
assert.ok(compareMenuProducts(burger, cake, "name", "desc") > 0);
assert.ok(compareMenuProducts(burger, cake, "price", "asc") > 0);
assert.ok(compareMenuProducts(burger, cake, "price", "desc") < 0);
assert.ok(compareMenuProducts(burger, cake, "stock", "asc") > 0);
assert.ok(compareMenuProducts(burger, cake, "category", "asc") > 0);

console.log("Menu sorting tests passed.");
