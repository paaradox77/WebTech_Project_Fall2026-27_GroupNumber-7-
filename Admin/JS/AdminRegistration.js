console.log("AdminRegistration.js Connected");

adminResultId = "registrationResult";



function validateFullName()
{
    return validateName("fullName", "fullNameError");
}

function validateAdminEmail()
{
    return validateEmail("email", "emailError");
}

function validateAdminID()
{
    return validatePattern("adminId", "adminIdError", "Admin ID", /^ADM-[0-9]{4}$/, "ADM-1234");
}

function validateAdminRole()
{
    return validateSelect("adminRole", "adminRoleError", "admin role");
}

function validatePermissions()
{
    return validateCheckbox("permissions", "permissionsError", "permission", 1);
}

function validateRegistrationPassword()
{
    return validatePassword("password", "passwordError");
}

function validateConfirm()
{
    return validateConfirmPassword("password", "confirmPassword", "confirmPasswordError");
}

function validateTerms()
{
    let terms = document.getElementById("terms");

    if (!terms.checked)
    {
        showError("termsError", "Please confirm the classroom demo notice");
        return false;
    }

    clearError("termsError");
    return true;
}

// Called by  onsubmit="return validateAdminForm()">
// Every function is called first (so ALL error messages show at once),
// Combined with &&

function validateAdminForm()
{
    let validName = validateFullName();
    let validEmail = validateAdminEmail();
    let validAdminID = validateAdminID();
    let validRole = validateAdminRole();
    let validPermission = validatePermissions();
    let validPassword = validateRegistrationPassword();
    let validConfirm = validateConfirm();
    let validTerms = validateTerms();
    let validCaptcha = validateCaptcha();

    let isValid = validName && validEmail && validAdminID && validRole &&
                  validPermission && validPassword && validConfirm && validTerms &&
                  validCaptcha;

    if (isValid)
    {
        let name = safeText(document.getElementById("fullName").value.trim());
        showResult(true, "Admin " + name + " passed all validation checks!");
    }
    else
    {
        showResult(false);
    }

    return false;   // validation-only project: no server yet
}

function toggleAdminPasswords()
{
    let password = document.getElementById("password");
    let confirm = document.getElementById("confirmPassword");
    let type = document.getElementById("showPasswords").checked ? "text" : "password";

    password.type = type;
    confirm.type = type;
}

// Called by onreset: clear errors and give a fresh captcha
function resetAdminForm()
{
    clearAllErrors();
    makeCaptcha();
    document.getElementById("password").type = "password";
    document.getElementById("confirmPassword").type = "password";
    document.getElementById("showPasswords").checked = false;
}
