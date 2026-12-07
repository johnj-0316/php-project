// public/assets/js/auth.js
// Interacts with public/auth/login.php and public/auth/register.php.

function validateEmail(emailInput) {
    const email = emailInput.value.trim();

    emailInput.setCustomValidity("");

    if (email.length < 15) {
        emailInput.setCustomValidity("Email must be at least 15 characters.");
    } else if (email.length > 50) {
        emailInput.setCustomValidity("Email must be no more than 50 characters.");
    } else if (emailInput.validity.typeMismatch) {
        // depends on html, check login and register.php
        emailInput.setCustomValidity("Enter a valid email address.");
    }
}

function validatePassword(passwordInput) {
    passwordInput.setCustomValidity("");

    if (passwordInput.value.length < 8) {
        passwordInput.setCustomValidity("Password must be at least 8 characters.");
    }
}

function initializeAuthValidation() {
    const authForms = document.querySelectorAll(".auth-form");

    authForms.forEach((form) => {
        const emailInput = form.querySelector('input[name="email"]');
        const passwordInput = form.querySelector('input[name="password"]');

        // validate when user leaves input
        emailInput.addEventListener("blur", () => validateEmail(emailInput));
        passwordInput.addEventListener("blur", () => validatePassword(passwordInput));

        form.addEventListener("submit", (event) => {
            emailInput.value = emailInput.value.trim();
            validateEmail(emailInput);
            validatePassword(passwordInput);

            if (!form.checkValidity()) {
                event.preventDefault();
                form.reportValidity();
            }
        });
    });
}

if (typeof document !== "undefined") {
    initializeAuthValidation();
}

// commonjs imports for testing in validation.test.js

if (typeof module !== "undefined" && module.exports) {
    module.exports = {
        validateEmail,
        validatePassword,
    };
}

