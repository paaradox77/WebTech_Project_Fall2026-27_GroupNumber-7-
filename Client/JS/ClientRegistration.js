"use strict";



var registrationForm = document.getElementById("registrationForm");
var fullNameInput = document.getElementById("fullName");
var emailInput = document.getElementById("email");
var phoneInput = document.getElementById("phone");
var companyNameInput = document.getElementById("companyName");
var passwordInput = document.getElementById("password");
var confirmPasswordInput = document.getElementById("confirmPassword");
var registrationResult = document.getElementById("registrationResult");

function validateField(input) {
    var value = input.value.trim();
    var error = "";

    if (input.id === "fullName") {
        if (!validateRequired(value)) error = "Please enter your full name.";
        else if (!validateTextLength(value, 2, 80)) error = "Name must be 2 to 80 characters.";
    } else if (input.id === "email") {
        if (!validateRequired(value)) error = "Please enter your email.";
        else if (!validateEmail(value)) error = "Enter a valid email address.";
    } else if (input.id === "phone") {
        if (!validateRequired(value)) error = "Please enter your mobile number.";
        else if (!validatePhone(value)) error = "Enter a valid Bangladesh mobile number.";
    } else if (input.id === "companyName") {
        if (value && !validateTextLength(value, 1, 100)) error = "Company name cannot exceed 100 characters.";
    } else if (input.id === "password") {
        if (!validateRequired(input.value)) error = "Please enter a demo password.";
        else if (input.value.length < 8) error = "Password must be at least 8 characters.";
    } else if (input.id === "confirmPassword") {
        if (!validateRequired(input.value)) error = "Please confirm your demo password.";
        else if (!validateConfirmPassword(input.value, passwordInput.value)) error = "Passwords do not match.";
    }

    if (error) return showError(input, error);
    clearError(input);
    return true;
}

var fields = [fullNameInput, emailInput, phoneInput, companyNameInput, passwordInput, confirmPasswordInput];

fields.forEach(function (input) {
    input.addEventListener("blur", function () {
        validateField(input);
    });
    input.addEventListener("input", function () {
        if (input.classList.contains("input-invalid")) validateField(input);
        if (input === passwordInput && confirmPasswordInput.value) {
            validateField(confirmPasswordInput);
        }
    });
});

registrationForm.addEventListener("submit", function (event) {
    event.preventDefault();
    registrationResult.hidden = true;

    var formIsValid = true;
    fields.forEach(function (input) {
        if (!validateField(input)) formIsValid = false;
    });

    if (!formIsValid) {
        var firstInvalid = registrationForm.querySelector(".input-invalid");
        if (firstInvalid) firstInvalid.focus();
        return;
    }

    var clients = readStorage("sb_clients", []);
    if (!Array.isArray(clients)) clients = [];

    var email = emailInput.value.trim().toLowerCase();

    var client = {
        id: "CLI-" + String(Date.now()),
        name: fullNameInput.value.trim(),
        email: email,
        phone: phoneInput.value.trim(),
        companyName: companyNameInput.value.trim(),
        role: "Client",
        status: "Active",
        createdAt: new Date().toISOString()
    };

    clients.push(client);
    if (!writeStorage("sb_clients", clients)) return;

    registrationForm.reset();
    fields.forEach(function (input) {
        input.classList.remove("input-valid", "input-invalid");
        input.removeAttribute("aria-invalid");
        var error = input.closest(".form-field").querySelector(".field-error");
        if (error) { error.textContent = ""; error.hidden = true; }
    });
    passwordInput.type = "password";
    confirmPasswordInput.type = "password";

    registrationResult.hidden = true;
});

registrationForm.addEventListener("reset", function () {
    registrationResult.hidden = true;
    fields.forEach(function (input) {
        input.classList.remove("input-valid", "input-invalid");
        input.removeAttribute("aria-invalid");
        var error = input.closest(".form-field").querySelector(".field-error");
        if (error) { error.textContent = ""; error.hidden = true; }
    });
    passwordInput.type = "password";
    confirmPasswordInput.type = "password";
});
