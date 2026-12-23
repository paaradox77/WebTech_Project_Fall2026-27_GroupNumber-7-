"use strict";

document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll("[data-role]").forEach(function (button) {
        button.addEventListener("click", function () {
            var role = button.dataset.role;
            var destinations = {
                freelancer: "Freelancer/View/Pages/FreelancerLogin.php",
                client: "Client/View/Pages/ClientLogin.php",
                admin: "Admin/View/Pages/AdminLogin.php",
                moderator: "Moderator/View/Pages/ModeratorLogin.php"
            };
            if (destinations[role]) {
                window.location.href = destinations[role];
                return;
            }
            showToast(role.charAt(0).toUpperCase() + role.slice(1) + " pages are not available in this project module.", "error");
        });
    });
});