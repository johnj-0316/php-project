// public/assets/js/auth.js
// Interacts with public/views/logic/login.php and public/views/logic/register.php.

function validateEmail(emailInput) {
    const email = emailInput.value.trim();
    const regularEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const presentationAdminEmail = /^[^\s@]+@meluvfud$/;

    emailInput.setCustomValidity("");

    if (email.length < emailInput.minLength) {
        emailInput.setCustomValidity(
            `Email must be at least ${emailInput.minLength} characters.`
        );
    } else if (email.length > emailInput.maxLength) {
        emailInput.setCustomValidity(
            `Email must be no more than ${emailInput.maxLength} characters.`
        );
    } else if (
        !regularEmail.test(email)
        && !presentationAdminEmail.test(email)
    ) {
        emailInput.setCustomValidity("Enter a valid email address.");
    }
}

function validatePassword(passwordInput) {
    passwordInput.setCustomValidity("");

    if (passwordInput.value.length < passwordInput.minLength) {
        passwordInput.setCustomValidity(
            `Password must be at least ${passwordInput.minLength} characters.`
        );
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

