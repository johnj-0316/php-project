const assert = require("node:assert/strict");
const { calculateCartTotals } = require("../public/assets/js/cartPage.js");

assert.deepEqual(
    calculateCartTotals([
        { unitPrice: "10.00", quantity: "2" },
        { unitPrice: "5.50", quantity: "1" },
    ], 0.0125),
    {
        items: "25.50",
        tax: "0.32",
        total: "25.82",
    }
);

assert.deepEqual(
    calculateCartTotals([], 0.0125),
    {
        items: "0.00",
        tax: "0.00",
        total: "0.00",
    }
);

console.log("Cart quantity tests passed.");
