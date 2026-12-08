const assert = require("node:assert/strict");
const {
    validateEmail,
    validatePassword,
} = require("../public/assets/js/auth.js");

function createInput(value, typeMismatch = false, minLength = 15, maxLength = 50) {
    return {
        value,
        minLength,
        maxLength,
        validity: { typeMismatch },
        validationMessage: "",
        setCustomValidity(message) {
            this.validationMessage = message;
        },
    };
}

function expectValidationMessage(name, validator, input, expectedMessage) {
    validator(input);

    try {
        assert.equal(input.validationMessage, expectedMessage);
    } catch (error) {
        throw new Error(`${name} failed: ${error.message}`, { cause: error });
    }
}

expectValidationMessage(
    "valid email",
    validateEmail,
    createInput("valid@example.com"),
    ""
);

expectValidationMessage(
    "valid presentation admin email",
    validateEmail,
    createInput("administrator@meluvfud"),
    ""
);

expectValidationMessage(
    "email shorter than 15 characters",
    validateEmail,
    createInput("a@b.co"),
    "Email must be at least 15 characters."
);

expectValidationMessage(
    "email longer than 50 characters",
    validateEmail,
    createInput(`${"a".repeat(39)}@example.com`),
    "Email must be no more than 50 characters."
);

expectValidationMessage(
    "invalid email format",
    validateEmail,
    createInput("not-an-email-value", true),
    "Enter a valid email address."
);

expectValidationMessage(
    "email whitespace trimming",
    validateEmail,
    createInput("  valid@example.com  "),
    ""
);

expectValidationMessage(
    "valid eight-character password",
    validatePassword,
    createInput("12345678", false, 8),
    ""
);

expectValidationMessage(
    "password shorter than eight characters",
    validatePassword,
    createInput("1234567", false, 8),
    "Password must be at least 8 characters."
);

console.log("Validation tests passed.");
