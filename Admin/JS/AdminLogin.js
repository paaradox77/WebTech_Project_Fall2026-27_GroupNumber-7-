console.log("AdminLogin.js Connected");



adminResultId = "loginResult";

function validateAdminID()
{
    return validatePattern("adminId", "adminIdError", "Admin ID", /^ADM-[0-9]{4}$/, "ADM-1234");
}



function validateLoginPassword()
{
    return validatePassword("adminPassword", "adminPasswordError");
}


// for form onsubmit="return validateAdminLogin() validation on login
function validateAdminLogin()
{
    let validAdminID = validateAdminID();
    let validPassword = validateLoginPassword();
    let validCaptcha = validateCaptcha();

    let isValid = validAdminID && validPassword && validCaptcha;

    if (isValid)
    {
        let adminID = document.getElementById("adminId").value.trim().toUpperCase();
        let message = "Login details for " + adminID + " are valid!";

        if (document.getElementById("rememberMe").checked)
        {
            message = message + " (Remember me is ON)";
        }

        showResult(true, message);
    }
    else
    {
        showResult(false);
    }

    return false;   //Need Server setup
}

function toggleAdminPassword()
{
    let password = document.getElementById("adminPassword");

    password.type = document.getElementById("showPassword").checked ? "text" : "password";
}

// Called by onreset: clear errors and give a fresh captcha
function resetAdminLogin()
{
    clearAllErrors();
    makeCaptcha();
    document.getElementById("adminPassword").type = "password";
    document.getElementById("showPassword").checked = false;
}
