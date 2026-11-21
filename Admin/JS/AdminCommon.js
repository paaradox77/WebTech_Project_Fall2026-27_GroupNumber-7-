console.log("AdminCommon.js Connected");

// Shared validation helpers for the Admin pages.
// This is a validation-only classroom project. Nothing is saved or submitted.

let captchaAnswer = 0;
let adminResultId = "resultBox";

// ---------- simple math captcha ----------
function makeCaptcha()
{
    let first = Math.floor(Math.random() * 9) + 1;
    let second = Math.floor(Math.random() * 9) + 1;
    captchaAnswer = first + second;

    document.getElementById("captchaQuestion").innerHTML = "What is " + first + " + " + second + " ?";
    document.getElementById("captchaAnswer").value = "";
    clearError("captchaError");
}

function validateCaptcha()
{
    let value = document.getElementById("captchaAnswer").value.trim();

    if (value === "")
    {
        showError("captchaError", "Please answer the security question");
        return false;
    }
    if (Number(value) !== captchaAnswer)
    {
        showError("captchaError", "Wrong answer. A new question has been given, please try again");
        makeCaptcha();
        return false;
    }
    clearError("captchaError");
    return true;
}

// ---------- error and result helpers ----------
function showError(errorId, message)
{
    let error = document.getElementById(errorId);

    if (!error)
    {
        return false;
    }

    error.innerHTML = message;
    error.hidden = false;

    let field = error.parentNode;
    if (field)
    {
        let input = field.querySelector("input, select, textarea");
        if (input)
        {
            input.classList.remove("input-valid");
            input.classList.add("input-invalid");
            input.setAttribute("aria-invalid", "true");
        }
    }

    return false;
}

function clearError(errorId)
{
    let error = document.getElementById(errorId);

    if (!error)
    {
        return true;
    }

    error.innerHTML = "";
    error.hidden = true;

    let field = error.parentNode;
    if (field)
    {
        let input = field.querySelector("input, select, textarea");
        if (input)
        {
            input.classList.remove("input-invalid");
            input.classList.add("input-valid");
            input.setAttribute("aria-invalid", "false");
        }
    }

    return true;
}

function clearAllErrors()
{
    let errors = document.querySelectorAll(".field-error");
    let i;

    for (i = 0; i < errors.length; i++)
    {
        errors[i].innerHTML = "";
        errors[i].hidden = true;
    }

    let result = document.getElementById(adminResultId);
    if (result)
    {
        result.hidden = true;
        result.innerHTML = "";
    }
}

function showResult(success, message)
{
    let result = document.getElementById(adminResultId);

    if (!result)
    {
        return;
    }

    if (success)
    {
        result.className = "result-box success";
        result.innerHTML = message;
    }
    else
    {
        result.className = "result-box error";
        result.innerHTML = "Please fix the errors above and try again.";
    }

    result.hidden = false;
}

function safeText(value)
{
    return String(value == null ? "" : value)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#39;");
}

function getCheckedValues(name)
{
    let values = [];
    let inputs = document.getElementsByName(name);
    let i;

    for (i = 0; i < inputs.length; i++)
    {
        if (inputs[i].checked)
        {
            values.push(inputs[i].value);
        }
    }

    return values;
}

// ---------- field validators ----------
function validatePattern(inputId, errorId, label, regex, example)
{
    let value = document.getElementById(inputId).value.trim();

    if (value === "")
    {
        showError(errorId, "Please enter the " + label);
        return false;
    }
    if (!regex.test(value))
    {
        showError(errorId, "Use the format " + example);
        return false;
    }

    clearError(errorId);
    return true;
}

function validateName(inputId, errorId)
{
    let value = document.getElementById(inputId).value.trim();

    if (value === "")
    {
        showError(errorId, "Please enter the name");
        return false;
    }
    if (!/^[A-Za-z][A-Za-z .'-]{1,49}$/.test(value))
    {
        showError(errorId, "Use 2 - 50 letters, spaces, apostrophes or hyphens");
        return false;
    }

    clearError(errorId);
    return true;
}

function validateEmail(inputId, errorId)
{
    let value = document.getElementById(inputId).value.trim();

    if (value === "")
    {
        showError(errorId, "Please enter the email");
        return false;
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value))
    {
        showError(errorId, "Enter a valid email address");
        return false;
    }

    clearError(errorId);
    return true;
}

function validatePhone(inputId, errorId)
{
    let value = document.getElementById(inputId).value.trim();

    if (value === "")
    {
        showError(errorId, "Please enter the mobile number");
        return false;
    }
    if (!/^(?:\+?88)?01[3-9]\d{8}$/.test(value))
    {
        showError(errorId, "Enter a valid Bangladesh mobile number");
        return false;
    }

    clearError(errorId);
    return true;
}

function validatePassword(inputId, errorId)
{
    let value = document.getElementById(inputId).value;

    if (value === "")
    {
        showError(errorId, "Please enter the password");
        return false;
    }
    if (!/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/.test(value))
    {
        showError(errorId, "Use 8+ characters with uppercase, lowercase and a number");
        return false;
    }

    clearError(errorId);
    return true;
}

function validateConfirmPassword(passwordId, confirmId, errorId)
{
    let password = document.getElementById(passwordId).value;
    let confirm = document.getElementById(confirmId).value;

    if (confirm === "")
    {
        showError(errorId, "Please confirm the password");
        return false;
    }
    if (password !== confirm)
    {
        showError(errorId, "Passwords do not match");
        return false;
    }

    clearError(errorId);
    return true;
}

function validateRadio(name, errorId, label)
{
    if (getRadioValue(name) === "")
    {
        showError(errorId, "Please select the " + label);
        return false;
    }

    clearError(errorId);
    return true;
}

function validateSelect(inputId, errorId, label)
{
    let value = document.getElementById(inputId).value;

    if (value === "")
    {
        showError(errorId, "Please select the " + label);
        return false;
    }

    clearError(errorId);
    return true;
}

function validateCheckbox(name, errorId, label, min)
{
    let checked = getCheckedValues(name).length;

    if (checked < min)
    {
        showError(errorId, "Please select at least " + min + " " + label + (min > 1 ? "s" : ""));
        return false;
    }

    clearError(errorId);
    return true;
}

function validateTextLength(inputId, errorId, label, min, max)
{
    let value = document.getElementById(inputId).value.trim();

    if (value === "")
    {
        showError(errorId, "Please enter the " + label);
        return false;
    }
    if (value.length < min || value.length > max)
    {
        showError(errorId, label + " must be " + min + " - " + max + " characters");
        return false;
    }

    clearError(errorId);
    return true;
}

function validateNumber(inputId, errorId, label, min, max)
{
    let value = document.getElementById(inputId).value.trim();
    let number = Number(value);

    if (value === "")
    {
        showError(errorId, "Please enter the " + label);
        return false;
    }
    if (!Number.isFinite(number) || !Number.isInteger(number) || number < min || number > max)
    {
        showError(errorId, label + " must be a whole number between " + min + " and " + max);
        return false;
    }

    clearError(errorId);
    return true;
}

function validateDateWindow(inputId, errorId, label, minDays, maxDays)
{
    let value = document.getElementById(inputId).value;

    if (!validateDate(value))
    {
        showError(errorId, "Enter a valid " + label);
        return false;
    }

    let days = daysBetween(getToday(), value);
    if (days < minDays || days > maxDays)
    {
        let minText = minDays < 0 ? Math.abs(minDays) + " days ago" : "today";
        let maxText = maxDays > 0 ? maxDays + " days ahead" : "today";
        showError(errorId, label + " must be between " + minText + " and " + maxText);
        return false;
    }

    clearError(errorId);
    return true;
}

function validateDateRange(fromId, toId, errorId, maxDays)
{
    let from = document.getElementById(fromId).value;
    let to = document.getElementById(toId).value;

    if (to < from)
    {
        showError(errorId, "To date must be on or after the From date");
        return false;
    }
    if (daysBetween(from, to) + 1 > maxDays)
    {
        showError(errorId, "The date range cannot exceed " + maxDays + " days");
        return false;
    }

    clearError(errorId);
    return true;
}
