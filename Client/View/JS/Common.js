"use strict";

function validateRequired(value) {
    return String(value == null ? "" : value).trim().length > 0;
}

function validateEmail(value) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(String(value || "").trim());
}

function validatePhone(value) {
    return /^(?:\+?88)?01[3-9]\d{8}$/.test(String(value || "").trim());
}

function validatePassword(value) {
    return String(value || "").length >= 8;
}

function validateConfirmPassword(value, password) {
    return String(value || "") === String(password || "") && validateRequired(value);
}

function validateTextLength(value, min, max) {
    var length = String(value == null ? "" : value).trim().length;
    return length >= min && (max == null || length <= max);
}

function validateNumber(value, min, max) {
    var number = Number(value);
    return validateRequired(value) && Number.isFinite(number) &&
        (min == null || number >= min) && (max == null || number <= max);
}

function validateDecimal(value, min, max) {
    return validateNumber(value, min, max);
}

function validateDate(value) {
    if (!validateRequired(value)) return false;
    var date = new Date(value + "T00:00:00Z");
    return !Number.isNaN(date.getTime()) && date.toISOString().slice(0, 10) === value;
}

function validateDateWindow(value, minDate, maxDate) {
    if (!validateDate(value)) return false;
    return (!minDate || value >= minDate) && (!maxDate || value <= maxDate);
}

function validateDateRange(start, end) {
    return validateDate(start) && validateDate(end) && start <= end;
}

function validateTime(value) {
    return /^([01]\d|2[0-3]):[0-5]\d$/.test(String(value || ""));
}

function validateURL(value, requireProtocol) {
    try {
        var url = new URL(String(value || "").trim());
        return (url.protocol === "http:" || url.protocol === "https:") &&
            (!requireProtocol || /^https?:\/\//i.test(String(value || "").trim()));
    } catch (error) {
        return false;
    }
}

function validateFile(file, extensions, maxBytes) {
    if (!file) return false;
    var allowed = Array.isArray(extensions) ? extensions : [".jpg", ".jpeg", ".png", ".webp"];
    var extension = "." + String(file.name || "").split(".").pop().toLowerCase();
    var limit = maxBytes == null ? 5 * 1024 * 1024 : maxBytes;
    return allowed.map(function (item) { return item.toLowerCase(); }).indexOf(extension) !== -1 &&
        file.size <= limit;
}

function validateCheckbox(checkbox) {
    return Boolean(checkbox && checkbox.checked);
}

function validateSelect(value) {
    return validateRequired(value);
}

function validateDifferent(first, second) {
    return String(first == null ? "" : first) !== String(second == null ? "" : second);
}

function validateRange(value, min, max) {
    return validateNumber(value, min, max) && Number.isInteger(Number(value));
}

function validateBangladeshID(value, prefix) {
    var text = String(value || "").trim();
    if (prefix) {
        return new RegExp("^" + String(prefix).replace(/[.*+?^${}()|[\]\\]/g, "\\$&") + "-\\d{4}$", "i").test(text);
    }
    return /^(?:\d{10}|\d{13}|\d{17})$/.test(text);
}

function validateLuhn(value) {
    var digits = String(value || "").replace(/[\s-]/g, "");
    if (!/^\d+$/.test(digits)) return false;
    var sum = 0;
    var doubleDigit = false;
    for (var index = digits.length - 1; index >= 0; index -= 1) {
        var digit = Number(digits.charAt(index));
        if (doubleDigit) {
            digit *= 2;
            if (digit > 9) digit -= 9;
        }
        sum += digit;
        doubleDigit = !doubleDigit;
    }
    return sum % 10 === 0;
}

function showCharCount(input, counter, minimum, maximum) {
    var element = typeof counter === "string" ? document.querySelector(counter) : counter;
    if (!element || !input) return;
    var length = input.value.length;
    element.textContent = maximum == null
        ? length + (minimum ? " / " + minimum + " minimum" : " characters")
        : length + " / " + maximum + " characters" + (minimum ? " (minimum " + minimum + ")" : "");
    element.classList.toggle("char-count-met", !minimum || length >= minimum);
    element.classList.toggle("char-count-over", maximum != null && length > maximum);
}

function togglePassword(inputId, button) {
    var input = typeof inputId === "string" ? document.getElementById(inputId) : inputId;
    if (!input) return;
    var visible = input.type === "password";
    input.type = visible ? "text" : "password";
    if (button) button.textContent = visible ? "Hide" : "Show";
}

function getRadioValue(name, form) {
    var scope = form || document;
    var selected = scope.querySelector('input[type="radio"][name="' + name + '"]:checked');
    return selected ? selected.value : "";
}

function getToday() {
    var now = new Date();
    var local = new Date(now.getTime() - now.getTimezoneOffset() * 60000);
    return local.toISOString().slice(0, 10);
}

function daysBetween(first, second) {
    var start = new Date(first + "T00:00:00Z");
    var end = new Date(second + "T00:00:00Z");
    if (Number.isNaN(start.getTime()) || Number.isNaN(end.getTime())) return NaN;
    return Math.round((end.getTime() - start.getTime()) / 86400000);
}

function timeToMinutes(value) {
    if (!validateTime(value)) return NaN;
    var pieces = value.split(":");
    return Number(pieces[0]) * 60 + Number(pieces[1]);
}

function findErrorElement(input) {
    if (!input) return null;
    var field = input.closest(".form-field");
    if (field) return field.querySelector(".field-error");
    return input.parentElement ? input.parentElement.querySelector(".field-error") : null;
}

function showError(input, message) {
    if (input) {
        input.classList.remove("input-valid");
        input.classList.add("input-invalid");
        input.setAttribute("aria-invalid", "true");
        var error = findErrorElement(input);
        if (error) {
            error.textContent = message;
            error.hidden = false;
        }
    }
    return false;
}

function clearError(input) {
    if (!input) return;
    input.classList.remove("input-invalid");
    input.classList.add("input-valid");
    input.setAttribute("aria-invalid", "false");
    var error = findErrorElement(input);
    if (error) {
        error.textContent = "";
        error.hidden = true;
    }
}

function showSuccess(target, message) {
    var element = typeof target === "string" ? document.querySelector(target) : target;
    if (!element) return;
    element.textContent = message;
    element.className = "result-box success";
    element.hidden = false;
}

function showToast(message, type) {
    var toast = document.getElementById("toast");
    if (!toast) {
        toast = document.createElement("div");
        toast.id = "toast";
        toast.className = "toast";
        toast.setAttribute("role", "status");
        toast.setAttribute("aria-live", "polite");
        document.body.appendChild(toast);
    }
    toast.textContent = message;
    toast.className = "toast toast-" + (type || "success") + " is-visible";
    window.clearTimeout(showToast.timeoutId);
    showToast.timeoutId = window.setTimeout(function () {
        toast.classList.remove("is-visible");
    }, 3500);
}

function confirmAction(message) {
    return window.confirm(message || "Are you sure you want to continue?");
}

function getFormData(form) {
    var result = {};
    new FormData(form).forEach(function (value, key) {
        if (Object.prototype.hasOwnProperty.call(result, key)) {
            if (!Array.isArray(result[key])) result[key] = [result[key]];
            result[key].push(value);
        } else {
            result[key] = value;
        }
    });
    return result;
}

function getStatusBadgeClass(status) {
    var normalized = String(status || "").toLowerCase();
    if (normalized.indexOf("shortlist") !== -1 || normalized.indexOf("active") !== -1 ||
        normalized.indexOf("published") !== -1 || normalized.indexOf("approved") !== -1) return "badge badge-success";
    if (normalized.indexOf("pending") !== -1 || normalized.indexOf("review") !== -1) return "badge badge-pending";
    if (normalized.indexOf("withdraw") !== -1 || normalized.indexOf("closed") !== -1) return "badge badge-muted";
    return "badge";
}

function escapeHTML(value) {
    return String(value == null ? "" : value).replace(/[&<>"']/g, function (character) {
        return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[character];
    });
}

// Older versions saved demo accounts in the browser. The data now lives in MySQL.
try {
    ["sb_freelancers", "sb_projects", "sb_services", "sb_proposals"].forEach(function (key) {
        localStorage.removeItem(key);
    });
} catch (error) {
    // Storage can be switched off in the browser; nothing to clean then
}

// ---------------------------------------------------------------------------
// AJAX helpers: the pages use these to talk to the PHP controllers (HTML answers)
// ---------------------------------------------------------------------------

// Turns {name: "Rahim", age: 5} into "name=Rahim&age=5" (values are made safe for a URL)
function makeQuery(data) {
    var parts = [];
    Object.keys(data).forEach(function (key) {
        parts.push(encodeURIComponent(key) + "=" + encodeURIComponent(data[key]));
    });
    return parts.join("&");
}

// Reads the HTML made by toHtml() in common.php: <ol> is a list,
// <dl> holds name and value pairs, anything else is text
function readHtml(element) {
    var child = element.firstElementChild;
    if (!child) return element.textContent;
    if (child.tagName === "OL") return Array.from(child.children, readHtml);
    var result = {};
    for (var i = 0; i < child.children.length; i += 2) {
        result[child.children[i].textContent] = readHtml(child.children[i + 1]);
    }
    return result;
}

// Sends one AJAX request and gives the server's answer to callback(status, result)
function sendRequest(method, url, data, callback) {
    var xhr = new XMLHttpRequest();
    xhr.open(method, url, true);
    xhr.onload = function () {
        var page = new DOMParser().parseFromString(xhr.responseText, "text/html");
        var answer = page.getElementById("response");
        var result = answer ? readHtml(answer) : { ok: false, error: "The server sent an unreadable answer." };
        callback(xhr.status, result);
    };
    xhr.onerror = function () {
        callback(0, { ok: false, error: "Could not reach the server. Is Apache running?" });
    };
    if (method === "POST") {
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.send(makeQuery(data));
    } else {
        xhr.send();
    }
}

// Shows the errors sent by the server ({fieldName: message}) beside the matching inputs
function showServerErrors(errors, inputs) {
    var firstInvalid = null;
    Object.keys(errors || {}).forEach(function (name) {
        if (inputs[name]) {
            showError(inputs[name], errors[name]);
            if (!firstInvalid) firstInvalid = inputs[name];
        }
    });
    if (firstInvalid && firstInvalid.focus) firstInvalid.focus();
}

// Shows a red message for a failed action
function showFailure(target, message) {
    var element = typeof target === "string" ? document.querySelector(target) : target;
    if (!element) return;
    element.textContent = message;
    element.className = "client-attempt-message";
    element.hidden = false;
}

// ---------------------------------------------------------------------------
// ClientNav: runs only on the page that has .client-nav-logout
// ---------------------------------------------------------------------------
if (document.querySelector(".client-nav-logout")) (function () {
// Runs on every client page: shows who is logged in, handles Logout,
// and sends visitors of a protected page to the login page.
(function () {
    var controllerPath = "../../Controller/";
    var loginUrl = controllerPath + "ClientLoginController.php";
    var csrf = "";

    function setVisible(selector, visible) {
        document.querySelectorAll(selector).forEach(function (item) { item.hidden = !visible; });
    }

    sendRequest("GET", loginUrl, null, function (status, result) {
        if (status !== 200) return;
        if (!result.loggedIn) {
            if (document.body.hasAttribute("data-protected")) {
                window.location.replace("ClientLogin.php?required=1");
            }
            return;
        }
        csrf = result.csrf;
        document.querySelector(".client-user").textContent = result.name;
        setVisible("[data-guest]", false);
        setVisible("[data-member]", true);
    });

    document.querySelector(".client-nav-logout").addEventListener("click", function () {
        sendRequest("POST", loginUrl, { action: "logout", csrf: csrf }, function (status, result) {
            if (status === 200) window.location.href = "ClientLogin.php";
            else showToast(result.error, "error");
        });
    });
})();
})();

// ---------------------------------------------------------------------------
// ClientDashboard: runs only on the page that has #homeTitle
// ---------------------------------------------------------------------------
if (document.querySelector("#homeTitle")) (function () {
// Fills the three numbers on the home page from the existing controllers
function showCount(url, elementId, pick) {
    sendRequest("GET", url, null, function (status, result) {
        if (status === 200) {
            document.getElementById(elementId).textContent = pick(result);
            document.getElementById("summary").hidden = false;
        } else if (status !== 401) {
            showFailure("#homeMessage", result.error);
        }
    });
}

sendRequest("GET", "../../Controller/ClientLoginController.php", null, function (status, result) {
    if (status !== 200) {
        showFailure("#homeMessage", result.error);
        return;
    }
    if (!result.loggedIn) return;
    document.getElementById("homeTitle").textContent = "Welcome, " + result.name;

    showCount("../../Controller/PostProjectController.php", "openCount", function (data) {
        return data.projects.filter(function (p) { return p.status === "Open"; }).length;
    });
    showCount("../../Controller/HireFreelancerController.php", "hireCount", function (data) {
        return data.hires.filter(function (o) { return o.status !== "Cancelled"; }).length;
    });
    showCount("../../Controller/MakePaymentController.php", "dueCount", function (data) {
        return data.orders.length;
    });
});
})();

// ---------------------------------------------------------------------------
// ClientLogin: runs only on the page that has #loginForm
// ---------------------------------------------------------------------------
if (document.querySelector("#loginForm")) (function () {
var loginForm = document.getElementById("loginForm");
var emailInput = document.getElementById("email");
var emailError = document.getElementById("emailError");
var passwordInput = document.getElementById("password");
var passwordError = document.getElementById("passwordError");
var rememberInput = document.getElementById("rememberMe");
var logoutButton = document.getElementById("logoutButton");
var loginMessage = document.getElementById("loginMessage");

var loginUrl = "../../Controller/ClientLoginController.php";
var csrfToken = "";

function showNote(text) {
    loginMessage.textContent = text;
    loginMessage.className = "client-demo-note";
    loginMessage.hidden = false;
}

function showLoggedIn(name) {
    showNote("You are logged in as " + name + ".");
    logoutButton.hidden = false;
}

if (window.location.search.indexOf("required=1") !== -1) {
    showNote("Please login as a client first.");
}

// When the page opens: ask the server who is logged in and which email was remembered
sendRequest("GET", loginUrl, null, function (status, result) {
    if (status !== 200) return;
    if (result.rememberedEmail) {
        emailInput.value = result.rememberedEmail;
        rememberInput.checked = true;
    }
    if (result.loggedIn) {
        csrfToken = result.csrf;
        showLoggedIn(result.name);
    }
});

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

    sendRequest("POST", loginUrl, {
        action: "login",
        email: email,
        password: passwordInput.value,
        remember: rememberInput.checked ? "1" : "0"
    }, function (status, result) {
        if (status === 200) {
            csrfToken = result.csrf;
            passwordInput.value = "";
            window.location.href = "ClientDashboard.php";
        } else if (result.errors) {
            showServerErrors(result.errors, { email: emailInput, password: passwordInput });
        } else {
            showFailure(loginMessage, result.error);
        }
    });
});

logoutButton.addEventListener("click", function () {
    sendRequest("POST", loginUrl, { action: "logout", csrf: csrfToken }, function (status, result) {
        if (status === 200) {
            window.location.href = "ClientLogin.php";
        } else {
            showFailure(loginMessage, result.error);
        }
    });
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
})();

// ---------------------------------------------------------------------------
// ClientRegistration: runs only on the page that has #registrationForm
// ---------------------------------------------------------------------------
if (document.querySelector("#registrationForm")) (function () {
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
        else if (!/^[a-zA-Z. '-]{2,80}$/.test(value)) error = "Name must be 2 to 80 letters (space, dot, hyphen and apostrophe are allowed).";
    } else if (input.id === "email") {
        if (!validateRequired(value)) error = "Please enter your email.";
        else if (!validateEmail(value)) error = "Enter a valid email address.";
    } else if (input.id === "phone") {
        if (!validateRequired(value)) error = "Please enter your mobile number.";
        else if (!validatePhone(value)) error = "Enter a valid Bangladesh mobile number.";
    } else if (input.id === "companyName") {
        if (value && !validateTextLength(value, 1, 100)) error = "Company name cannot exceed 100 characters.";
    } else if (input.id === "password") {
        if (!validateRequired(input.value)) error = "Please enter a password.";
        else if (input.value.length < 8) error = "Password must be at least 8 characters.";
        else if (!/[A-Za-z]/.test(input.value) || !/[0-9]/.test(input.value)) error = "Password must contain at least one letter and one digit.";
    } else if (input.id === "confirmPassword") {
        if (!validateRequired(input.value)) error = "Please confirm your password.";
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

// Asks the server whether the email is free when the client leaves the field
var emailStatus = document.getElementById("emailStatus");

emailInput.addEventListener("input", function () { emailStatus.textContent = ""; });
emailInput.addEventListener("change", function () {
    var email = emailInput.value.trim();
    emailStatus.textContent = "";
    if (!validateEmail(email)) return;
    sendRequest("POST", "../../Controller/ClientRegistrationController.php",
        { action: "checkEmail", email: email }, function (status, result) {
            // Ignore a late answer for an email that has been changed since
            if (status !== 200 || emailInput.value.trim() !== email) return;
            if (result.available) emailStatus.textContent = "This email is available.";
            else showError(emailInput, "This email is already registered.");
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

    sendRequest("POST", "../../Controller/ClientRegistrationController.php", {
        fullName: fullNameInput.value.trim(),
        email: emailInput.value.trim(),
        phone: phoneInput.value.trim(),
        companyName: companyNameInput.value.trim(),
        password: passwordInput.value,
        confirmPassword: confirmPasswordInput.value
    }, function (status, result) {
        if (status === 201) {
            registrationForm.reset();
            emailStatus.textContent = "";
            fields.forEach(function (input) {
                input.classList.remove("input-valid", "input-invalid");
                input.removeAttribute("aria-invalid");
                var error = input.closest(".form-field").querySelector(".field-error");
                if (error) { error.textContent = ""; error.hidden = true; }
            });
            passwordInput.type = "password";
            confirmPasswordInput.type = "password";
            showSuccess(registrationResult, result.message);
        } else if (result.errors) {
            showServerErrors(result.errors, {
                fullName: fullNameInput,
                email: emailInput,
                phone: phoneInput,
                companyName: companyNameInput,
                password: passwordInput,
                confirmPassword: confirmPasswordInput
            });
        } else {
            showFailure(registrationResult, result.error);
        }
    });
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
})();

// ---------------------------------------------------------------------------
// PostProject: runs only on the page that has #postProjectForm
// ---------------------------------------------------------------------------
if (document.querySelector("#postProjectForm")) (function () {
var postProjectForm = document.getElementById("postProjectForm");
var projectTitle = document.getElementById("projectTitle");
var category = document.getElementById("category");
var description = document.getElementById("description");
var budget = document.getElementById("budget");
var deadline = document.getElementById("deadline");
var skillsGroup = document.getElementById("skillsGroup");
var publishButton = document.getElementById("publishButton");
var projectResult = document.getElementById("projectResult");
var projectsList = document.getElementById("myProjectsList");

var cancelEdit = document.getElementById("cancelEdit");
var editingId = 0; // 0 = a new project

var projectUrl = "../../Controller/PostProjectController.php";
var csrfToken = "";

// The server reports its errors with these names
var projectFields = {
    projectTitle: projectTitle,
    category: category,
    description: description,
    skills: skillsGroup,
    budget: budget,
    deadline: deadline
};

function selectedSkills() {
    return Array.from(skillsGroup.querySelectorAll('input[name="skills"]:checked')).map(function (item) {
        return item.value;
    });
}

function clearProjectErrors() {
    Object.keys(projectFields).forEach(function (name) {
        var input = projectFields[name];
        input.classList.remove("input-valid", "input-invalid", "client-group-invalid");
        input.removeAttribute("aria-invalid");
        var error = findErrorElement(input);
        if (error) { error.textContent = ""; error.hidden = true; }
    });
    projectResult.hidden = true;
}

function stopEditing() {
    editingId = 0;
    postProjectForm.reset();
    publishButton.textContent = "Publish Project";
    cancelEdit.hidden = true;
}

// Puts a project from the list back into the form
function startEditing(project) {
    clearProjectErrors();
    editingId = project.id;
    projectTitle.value = project.title;
    category.value = project.category;
    description.value = project.description;
    budget.value = project.budget;
    deadline.value = project.deadline;
    var skills = project.skills.split(",");
    skillsGroup.querySelectorAll('input[name="skills"]').forEach(function (box) {
        box.checked = skills.indexOf(box.value) !== -1;
    });
    publishButton.textContent = "Save Changes";
    cancelEdit.hidden = false;
    projectTitle.focus();
}

function deleteProject(project) {
    if (!confirmAction('Delete "' + project.title + '"? A project with proposals or history is closed instead.')) return;
    sendRequest("POST", projectUrl, { csrf: csrfToken, action: "delete", projectId: project.id }, function (status, result) {
        if (status === 200) {
            if (editingId === project.id) stopEditing();
            showToast(result.message);
            loadProjects();
        } else {
            showToast(result.error, "error");
        }
    });
}

function makeButton(text, onClick) {
    var button = document.createElement("button");
    button.type = "button";
    button.className = "client-card-button";
    button.textContent = text;
    button.addEventListener("click", onClick);
    return button;
}

function displayMyProjects(projects) {
    projectsList.textContent = projects.length ? "" : "You have not posted a project yet.";
    projects.forEach(function (project) {
        var card = document.createElement("article");
        card.className = "client-project-card";
        var heading = document.createElement("h4");
        heading.textContent = project.title;
        var meta = document.createElement("p");
        meta.textContent = project.category + " · BDT " + Number(project.budget).toLocaleString("en-BD") +
            " · Deadline: " + project.deadline + " · " + project.status;
        card.appendChild(heading);
        card.appendChild(meta);
        if (project.status === "Open") {
            card.appendChild(makeButton("Edit", function () { startEditing(project); }));
            card.appendChild(makeButton("Delete", function () { deleteProject(project); }));
        }
        projectsList.appendChild(card);
    });
}

// The form has "novalidate", so every field needs its own message
function validateProject() {
    var messages = {};
    var title = projectTitle.value.trim();
    var text = description.value.trim();
    if (!validateTextLength(title, 3, 100)) messages.projectTitle = "Title must be 3 to 100 characters.";
    if (!validateSelect(category.value)) messages.category = "Please choose a category.";
    if (!validateTextLength(text, 10, 2000)) messages.description = "Description must be 10 to 2000 characters.";
    if (selectedSkills().length === 0) messages.skills = "Select at least one required skill.";
    if (!validateRange(budget.value, 1, 100000000)) messages.budget = "Budget must be a positive whole BDT amount.";
    if (!validateDate(deadline.value) || deadline.value < getToday()) messages.deadline = "Choose today or a later date.";
    return messages;
}

function showProjectErrors(errors) {
    if (errors.skills) skillsGroup.classList.add("client-group-invalid");
    showServerErrors(errors, projectFields);
}

cancelEdit.addEventListener("click", function () {
    stopEditing();
    clearProjectErrors();
});

// Asks the server for my projects. A 401 answer means nobody is logged in.
function loadProjects() {
    sendRequest("GET", projectUrl, null, function (status, result) {
        if (status === 200) {
            csrfToken = result.csrf;
            publishButton.disabled = false;
            displayMyProjects(result.projects);
        } else {
            publishButton.disabled = true;
            projectsList.textContent = status === 401 ?
                "Please login as a client to post a project and see your projects." : result.error;
        }
    });
}

postProjectForm.addEventListener("submit", function (event) {
    event.preventDefault();
    clearProjectErrors();
    var errors = validateProject();
    if (Object.keys(errors).length) {
        showProjectErrors(errors);
        return;
    }

    sendRequest("POST", projectUrl, {
        csrf: csrfToken,
        action: editingId ? "update" : "",
        projectId: editingId,
        projectTitle: projectTitle.value.trim(),
        category: category.value,
        description: description.value.trim(),
        skills: selectedSkills().join(","),
        budget: budget.value,
        deadline: deadline.value
    }, function (status, result) {
        if (status === 200 || status === 201) {
            stopEditing();
            clearProjectErrors();
            showSuccess(projectResult, result.message);
            loadProjects();
        } else if (result.errors) {
            showProjectErrors(result.errors);
        } else {
            showFailure(projectResult, result.error);
        }
    });
});

deadline.min = getToday();
publishButton.disabled = true;
loadProjects();
})();

// ---------------------------------------------------------------------------
// HireFreelancer: runs only on the page that has #hireForm
// ---------------------------------------------------------------------------
if (document.querySelector("#hireForm")) (function () {
var hireForm = document.getElementById("hireForm");
var hireProject = document.getElementById("hireProject");
var hireFreelancer = document.getElementById("hireFreelancer");
var agreedPrice = document.getElementById("agreedPrice");
var deliveryDeadline = document.getElementById("deliveryDeadline");
var hireAgreement = document.getElementById("hireAgreement");
var confirmHireButton = document.getElementById("confirmHireButton");
var hireResult = document.getElementById("hireResult");
var projectInfo = document.getElementById("selectedProjectInfo");
var freelancerInfo = document.getElementById("selectedFreelancerInfo");
var proposalInfo = document.getElementById("relatedProposalInfo");
var myHiresList = document.getElementById("myHiresList");
var hireFields = [hireProject, hireFreelancer, agreedPrice, deliveryDeadline];

var hireUrl = "../../Controller/HireFreelancerController.php";
var csrfToken = "";
var clientLoggedIn = false;
var hireData = { projects: [], freelancers: [], proposals: [], hires: [] };

// Reads everything this page needs from the server in one request
function loadHireData() {
    sendRequest("GET", hireUrl, null, function (status, result) {
        if (status === 200) {
            clientLoggedIn = true;
            csrfToken = result.csrf;
            hireData = {
                projects: result.projects,
                freelancers: result.freelancers,
                proposals: result.proposals,
                hires: result.hires
            };
        } else {
            clientLoggedIn = false;
            hireData = { projects: [], freelancers: [], proposals: [], hires: [] };
            if (status !== 401) showFailure(hireResult, result.error);
        }
        fillHireOptions();
        displayMyHires();
    });
}

function chosenProject() {
    return hireData.projects.find(function (project) {
        return String(project.id) === hireProject.value;
    }) || null;
}

function chosenFreelancer() {
    return hireData.freelancers.find(function (person) {
        return String(person.id) === hireFreelancer.value;
    }) || null;
}

function matchingProposal() {
    return hireData.proposals.find(function (proposal) {
        return String(proposal.projectId) === hireProject.value &&
            String(proposal.freelancerId) === hireFreelancer.value;
    }) || null;
}

function addSelectOption(select, value, label) {
    var option = document.createElement("option");
    option.value = value;
    option.textContent = label;
    select.appendChild(option);
}

function fillHireOptions() {
    var previousProject = hireProject.value;
    var previousFreelancer = hireFreelancer.value;
    hireProject.length = 1;
    hireFreelancer.length = 1;

    hireData.projects.forEach(function (project) {
        addSelectOption(hireProject, project.id, project.title);
    });
    hireData.freelancers.forEach(function (person) {
        addSelectOption(hireFreelancer, person.id, person.name + " — " + (person.title || "Freelancer"));
    });
    hireProject.value = hireData.projects.some(function (p) { return String(p.id) === previousProject; }) ? previousProject : "";
    hireFreelancer.value = chosenFreelancerOptionExists(previousFreelancer) ? previousFreelancer : "";
    confirmHireButton.disabled = !clientLoggedIn || hireData.projects.length === 0;
    updateHireDetails();
}

function chosenFreelancerOptionExists(id) {
    for (var i = 0; i < hireFreelancer.options.length; i += 1) {
        if (hireFreelancer.options[i].value === id) return true;
    }
    return false;
}

function updateHireDetails() {
    var project = chosenProject();
    var freelancer = chosenFreelancer();
    projectInfo.hidden = !project;
    freelancerInfo.hidden = !freelancer;
    proposalInfo.hidden = true;
    if (project) {
        projectInfo.textContent = "Project: " + project.title + " | Budget: BDT " +
            Number(project.budget).toLocaleString("en-BD") + " | Deadline: " + project.deadline;
    }
    if (freelancer) {
        freelancerInfo.textContent = freelancer.name + " | " + (freelancer.title || "Freelancer") +
            " | ID: " + freelancer.id;
    }
    var proposal = matchingProposal();
    if (project && freelancer && proposal) {
        proposalInfo.hidden = false;
        proposalInfo.textContent = "Proposal #" + proposal.id + ": proposed BDT " +
            Number(proposal.proposedPrice).toLocaleString("en-BD") +
            " | " + proposal.deliveryDays + " delivery days | " + proposal.status;
    }
}

function validateHireField(input) {
    var message = "";
    var value = input.value.trim();
    if (input === hireProject) {
        if (!validateSelect(value) || !chosenProject()) message = "Select one of your open projects.";
    } else if (input === hireFreelancer) {
        if (!validateSelect(value) || !chosenFreelancer()) message = "Select an available freelancer.";
    } else if (input === agreedPrice) {
        if (!validateNumber(value, 1) || !Number.isInteger(Number(value))) {
            message = "Agreed price must be a positive whole BDT amount.";
        }
    } else if (input === deliveryDeadline) {
        if (!validateDate(value)) message = "Choose a valid delivery date.";
        else if (value <= getToday()) message = "Delivery date must be in the future.";
    }
    if (message) return showError(input, message);
    clearError(input);
    return true;
}

function validateHireAgreement() {
    if (!validateCheckbox(hireAgreement)) {
        return showError(hireAgreement, "You must agree before confirming the hire.");
    }
    clearError(hireAgreement);
    return true;
}

function displayMyHires() {
    myHiresList.textContent = "";
    if (!clientLoggedIn) { myHiresList.textContent = "Your hiring orders could not be loaded."; return; }
    if (!hireData.hires.length) { myHiresList.textContent = "You have not hired a freelancer yet."; return; }
    hireData.hires.forEach(function (order) {
        var card = document.createElement("article");
        card.className = "client-project-card";
        var heading = document.createElement("h4");
        heading.textContent = order.projectTitle + " — " + order.freelancerName;
        var details = document.createElement("p");
        details.textContent = "BDT " + Number(order.amount).toLocaleString("en-BD") + " | Delivery: " +
            order.deliveryDeadline + " | Status: " + order.status + " | Payment: " + order.paymentStatus;
        card.appendChild(heading);
        card.appendChild(details);
        if (order.status === "Hired" && order.paymentStatus === "Unpaid") {
            var pay = document.createElement("a");
            pay.className = "client-card-button";
            pay.href = "MakePayment.php?order=" + encodeURIComponent(order.id);
            pay.textContent = "Pay Now";
            var cancel = document.createElement("button");
            cancel.type = "button";
            cancel.className = "client-card-button";
            cancel.textContent = "Cancel Hiring";
            cancel.addEventListener("click", function () { cancelHire(order); });
            card.appendChild(pay);
            card.appendChild(cancel);
        }
        myHiresList.appendChild(card);
    });
}

function cancelHire(order) {
    if (!confirmAction("Cancel hiring " + order.freelancerName + " for " + order.projectTitle + "?")) return;
    sendRequest("POST", hireUrl, { csrf: csrfToken, action: "cancel", orderId: order.id }, function (status, result) {
        if (status === 200) showToast(result.message);
        else showToast(result.error, "error");
        loadHireData();
    });
}

// Removes the messages beside the fields
function clearHireErrors() {
    hireFields.concat([hireAgreement]).forEach(function (input) {
        input.classList.remove("input-valid", "input-invalid");
        input.removeAttribute("aria-invalid");
        var error = input.closest(".form-field").querySelector(".field-error");
        if (error) { error.textContent = ""; error.hidden = true; }
    });
}

function clearHireValidation() {
    clearHireErrors();
    hireResult.hidden = true;
}

hireFields.forEach(function (input) {
    input.addEventListener("blur", function () { validateHireField(input); });
    input.addEventListener("change", function () {
        if (input === hireProject || input === hireFreelancer) updateHireDetails();
        if (input.classList.contains("input-invalid")) validateHireField(input);
    });
    input.addEventListener("input", function () {
        if (input.classList.contains("input-invalid")) validateHireField(input);
    });
});
hireAgreement.addEventListener("change", function () {
    if (hireAgreement.checked || hireAgreement.classList.contains("input-invalid")) validateHireAgreement();
});

hireForm.addEventListener("submit", function (event) {
    event.preventDefault();
    clearHireValidation();
    if (!clientLoggedIn) {
        showFailure(hireResult, "Please login as a client first.");
        return;
    }
    var isValid = true;
    hireFields.forEach(function (input) {
        if (!validateHireField(input)) isValid = false;
    });
    if (!validateHireAgreement()) isValid = false;
    if (!isValid) {
        var firstInvalid = hireForm.querySelector(".input-invalid");
        if (firstInvalid) firstInvalid.focus();
        return;
    }

    sendRequest("POST", hireUrl, {
        csrf: csrfToken,
        projectId: hireProject.value,
        freelancerId: hireFreelancer.value,
        agreedPrice: agreedPrice.value,
        deliveryDeadline: deliveryDeadline.value,
        agreement: hireAgreement.checked ? "1" : "0"
    }, function (status, result) {
        if (status === 201) {
            hireForm.reset();
            clearHireValidation();
            loadHireData();
            showSuccess(hireResult, result.message);
        } else if (result.errors) {
            showServerErrors(result.errors, {
                projectId: hireProject,
                freelancerId: hireFreelancer,
                agreedPrice: agreedPrice,
                deliveryDeadline: deliveryDeadline,
                agreement: hireAgreement
            });
        } else {
            showFailure(hireResult, result.error);
        }
    });
});

hireForm.addEventListener("reset", function () {
    setTimeout(function () { clearHireErrors(); updateHireDetails(); }, 0);
});
deliveryDeadline.min = getToday();
confirmHireButton.disabled = true;
loadHireData();
})();

// ---------------------------------------------------------------------------
// MakePayment: runs only on the page that has #paymentForm
// ---------------------------------------------------------------------------
if (document.querySelector("#paymentForm")) (function () {
var paymentForm = document.getElementById("paymentForm");
var paymentOrder = document.getElementById("paymentOrder");
var paymentAmount = document.getElementById("paymentAmount");
var paymentMethod = document.getElementById("paymentMethod");
var mobilePaymentNumber = document.getElementById("mobilePaymentNumber");
var submitPayment = document.getElementById("submitPayment");
var paymentResult = document.getElementById("paymentResult");
var paymentOrderDetails = document.getElementById("paymentOrderDetails");

var paymentUrl = "../../Controller/MakePaymentController.php";
var csrfToken = "";
var payableOrders = [];
var paymentFields = [paymentOrder, paymentMethod, mobilePaymentNumber];

// "Pay Now" on the Hire page opens this page as MakePayment.php?order=5
var requestedOrder = new URLSearchParams(window.location.search).get("order");

function displayHistory(transactions) {
    var list = document.getElementById("paymentHistory");
    list.textContent = transactions.length ? "" : "No payments yet.";
    transactions.forEach(function (item) {
        var card = document.createElement("article");
        card.className = "client-project-card";
        var heading = document.createElement("h4");
        heading.textContent = item.projectTitle + " — " + item.freelancerName;
        var details = document.createElement("p");
        details.textContent = "BDT " + Number(item.amount).toLocaleString("en-BD") + " · " + item.method +
            " " + item.mobileNumber + " · " + item.status + " · " + item.paidAt;
        card.appendChild(heading);
        card.appendChild(details);
        list.appendChild(card);
    });
}

// Asks the server for my orders that still need a payment
function loadPaymentOrders() {
    sendRequest("GET", paymentUrl, null, function (status, result) {
        if (status === 200) {
            csrfToken = result.csrf;
            payableOrders = result.orders;
            displayHistory(result.transactions);
        } else {
            payableOrders = [];
            showFailure(paymentResult, status === 401 ? "Please login as a client to make a payment." : result.error);
        }
        fillPaymentOrders();
        if (requestedOrder) {
            paymentOrder.value = requestedOrder;
            requestedOrder = null;
            updateOrderDetails();
        }
    });
}

function chosenPaymentOrder() {
    return payableOrders.find(function (order) { return String(order.id) === paymentOrder.value; }) || null;
}

function fillPaymentOrders() {
    var previousValue = paymentOrder.value;
    paymentOrder.length = 1;
    payableOrders.forEach(function (order) {
        var option = document.createElement("option");
        option.value = order.id;
        option.textContent = order.projectTitle;
        paymentOrder.appendChild(option);
    });
    paymentOrder.value = payableOrders.some(function (order) { return String(order.id) === previousValue; }) ? previousValue : "";
    submitPayment.disabled = payableOrders.length === 0;
    updateOrderDetails();
}

function updateOrderDetails() {
    var order = chosenPaymentOrder();
    paymentOrderDetails.hidden = !order;
    if (order) {
        paymentOrderDetails.textContent = order.projectTitle + " · " + order.freelancerName;
        paymentAmount.value = String(order.amount);
    } else {
        paymentAmount.value = "";
    }
}

function clearPaymentErrors() {
    paymentFields.forEach(function (input) {
        input.classList.remove("input-valid", "input-invalid");
        input.removeAttribute("aria-invalid");
        var error = findErrorElement(input);
        if (error) { error.textContent = ""; error.hidden = true; }
    });
}

function validatePaymentFields() {
    var isValid = true;
    if (!chosenPaymentOrder()) { showError(paymentOrder, "Select a project that is waiting for payment."); isValid = false; }
    if (!validateSelect(paymentMethod.value)) { showError(paymentMethod, "Select a payment method."); isValid = false; }
    if (!validatePhone(mobilePaymentNumber.value.trim())) {
        showError(mobilePaymentNumber, "Enter a valid Bangladesh mobile number.");
        isValid = false;
    }
    return isValid;
}

paymentOrder.addEventListener("change", updateOrderDetails);

paymentForm.addEventListener("submit", function (event) {
    event.preventDefault();
    paymentResult.hidden = true;
    clearPaymentErrors();
    if (!validatePaymentFields()) return;

    // The amount is not sent: the server takes it from the order in the database
    sendRequest("POST", paymentUrl, {
        csrf: csrfToken,
        orderId: paymentOrder.value,
        method: paymentMethod.value,
        mobileNumber: mobilePaymentNumber.value.trim()
    }, function (status, result) {
        if (status === 201) {
            paymentForm.reset();
            clearPaymentErrors();
            showSuccess(paymentResult, result.message);
            loadPaymentOrders();
        } else if (result.errors) {
            showServerErrors(result.errors, {
                orderId: paymentOrder,
                method: paymentMethod,
                mobileNumber: mobilePaymentNumber
            });
        } else {
            showFailure(paymentResult, result.error);
        }
    });
});

paymentForm.addEventListener("reset", function () {
    paymentResult.hidden = true;
    window.setTimeout(updateOrderDetails, 0);
});

submitPayment.disabled = true;
loadPaymentOrders();
})();
