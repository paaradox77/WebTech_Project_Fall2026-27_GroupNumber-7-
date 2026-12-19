"use strict";

var loginForm = document.getElementById("loginForm");
var emailInput = document.getElementById("email");
var emailError = document.getElementById("emailError");
var passwordInput = document.getElementById("password");
var passwordError = document.getElementById("passwordError");
var loginMessage = document.getElementById("loginMessage");

loginForm.addEventListener("submit", function (event) {
    event.preventDefault();
    emailError.hidden = true;
    emailError.textContent = "";
    passwordError.hidden = true;
    passwordError.textContent = "";
    loginMessage.hidden = true;

    var email = emailInput.value.trim().toLowerCase();
    if (!validateRequired(email) || !validateEmail(email)) {
        showError(emailInput, "Enter a valid email address.");
        return;
    }

    if (!validateRequired(passwordInput.value)) {
        showError(passwordInput, "Enter your password.");
        return;
    }

    var clients = readStorage("sb_clients", []);
    var client = Array.isArray(clients) ? clients.find(function (item) {
        return String(item.email || "").toLowerCase() === email;
    }) : null;

    if (!client) {
        loginMessage.textContent = "No client account was found with that email.";
        loginMessage.hidden = false;
        return;
    }

    if (!writeStorage("sb_client_session", { clientId: client.id, role: "Client" })) return;
    loginMessage.textContent = "You are logged in as " + client.name + ".";
    loginMessage.hidden = false;
});

emailInput.addEventListener("input", function () {
    clearError(emailInput);
    loginMessage.hidden = true;
});

passwordInput.addEventListener("input", function () {
    clearError(passwordInput);
    loginMessage.hidden = true;
});

loginForm.addEventListener("reset", function () {
    clearError(emailInput);
    clearError(passwordInput);
    loginMessage.hidden = true;
});
