const assert = require("node:assert/strict");
const { cleanMenuSearch } = require("../public/assets/js/catalog.js");

assert.equal(
    cleanMenuSearch("  spicy\n\t chicken  "),
    "spicy chicken",
    "JavaScript search cleaning did not normalize whitespace."
);
assert.equal(
    cleanMenuSearch("a".repeat(150), 100).length,
    100,
    "JavaScript search cleaning did not enforce the configured length."
);
assert.equal(
    cleanMenuSearch("burger' OR 1=1 --"),
    "burger' OR 1=1 --",
    "JavaScript cleaning should not pretend to replace SQL parameterization."
);

console.log("Menu search JavaScript tests passed.");
