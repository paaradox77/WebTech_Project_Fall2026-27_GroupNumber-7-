console.log("AddStaff.js Connected");

adminResultId = "staffResult";

// Page-only rule: each role belongs to one platform team
function getRoleTeam(role)
{
    if (role === "Platform Support Specialist")
    {
        return "Client Support";
    }
    if (role === "Trust & Safety Moderator")
    {
        return "Trust & Safety";
    }
    if (role === "Operations Coordinator")
    {
        return "Platform Operations";
    }
    if (role === "Finance Assistant")
    {
        return "Finance";
    }
    return "";
}

function validateStaffRole()
{
    return validateRadio("staffRole", "staffRoleError", "team role");
}

function validateStaffName()
{
    return validateName("staffName", "staffNameError");
}

function validateStaffEmail()
{
    return validateEmail("staffEmail", "staffEmailError");
}

function validateStaffPhone()
{
    return validatePhone("staffPhone", "staffPhoneError");
}

function validateDepartment()
{
    if (!validateSelect("department", "departmentError", "platform team"))
    {
        return false;
    }

    let role = getRadioValue("staffRole");
    let expectedTeam = getRoleTeam(role);

    if (role !== "" && expectedTeam !== "" && document.getElementById("department").value !== expectedTeam)
    {
        showError("departmentError", role + " must be assigned to " + expectedTeam);
        return false;
    }

    clearError("departmentError");
    return true;
}

function validateEmploymentType()
{
    return validateSelect("employmentType", "employmentTypeError", "employment type");
}

function validateStartDate()
{
    return validateDateWindow("startDate", "startDateError", "Start date", -3650, 30);
}

// Page-only rule: part-time staff cannot earn more than 100000 BDT
function validateSalary()
{
    if (!validateNumber("salary", "salaryError", "monthly salary", 10000, 500000))
    {
        return false;
    }

    let employmentType = document.getElementById("employmentType").value;
    let salary = Number(document.getElementById("salary").value);

    if (employmentType === "Part-time" && salary > 100000)
    {
        showError("salaryError", "Part-time monthly salary cannot exceed 100000 BDT");
        return false;
    }

    clearError("salaryError");
    return true;
}

// Called by <form onsubmit="return validateAddStaffForm()">
function validateAddStaffForm()
{
    let validRole = validateStaffRole();
    let validName = validateStaffName();
    let validEmail = validateStaffEmail();
    let validPhone = validateStaffPhone();
    let validDepartment = validateDepartment();
    let validEmployment = validateEmploymentType();
    let validDate = validateStartDate();
    let validSalary = validateSalary();

    let isValid = validRole && validName && validEmail && validPhone && validDepartment &&
                  validEmployment && validDate && validSalary;

    if (isValid)
    {
        let name = safeText(document.getElementById("staffName").value.trim());
        let role = getRadioValue("staffRole");
        showResult(true, role + " " + name + " passed all validation checks!");
    }
    else
    {
        showResult(false);
    }

    return false;   // validation-only project: no server yet
}

// Called by onreset: clear all errors
function resetAddStaffForm()
{
    clearAllErrors();
}
