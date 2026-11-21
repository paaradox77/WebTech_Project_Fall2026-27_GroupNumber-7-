console.log("ManageDepartment.js Connected");

adminResultId = "categoryResult";

function validateDeptCode()
{
    return validatePattern("deptCode", "deptCodeError", "Category code", /^[A-Z]{3}-[0-9]{2}$/, "WEB-01");
}

// Category name: letters, numbers and basic punctuation, 3 - 40 characters
function validateDeptName()
{
    let name = document.getElementById("deptName").value.trim();

    if (name === "")
    {
        showError("deptNameError", "Please enter the category name");
        return false;
    }
    if (!/^[A-Za-z0-9 &/.-]{3,40}$/.test(name))
    {
        showError("deptNameError", "Use 3 - 40 letters, numbers, spaces or basic punctuation");
        return false;
    }

    clearError("deptNameError");
    return true;
}

function validateDeptLead()
{
    return validateName("deptLead", "deptLeadError");
}

function validateMinBudget()
{
    return validateNumber("minBudget", "minBudgetError", "minimum budget", 500, 5000000);
}

// Page-only rule: the maximum budget cannot be lower than the minimum
function validateMaxBudget()
{
    if (!validateNumber("maxBudget", "maxBudgetError", "maximum budget", 500, 5000000))
    {
        return false;
    }

    let minimum = Number(document.getElementById("minBudget").value);
    let maximum = Number(document.getElementById("maxBudget").value);

    if (maximum < minimum)
    {
        showError("maxBudgetError", "Maximum budget must be greater than or equal to the minimum budget");
        return false;
    }

    clearError("maxBudgetError");
    return true;
}

function validateCategoryStatus()
{
    return validateRadio("categoryStatus", "categoryStatusError", "category status");
}

function validateCategorySkills()
{
    return validateCheckbox("categorySkills", "categorySkillsError", "related skill", 1);
}

function validateDescription()
{
    return validateTextLength("description", "descriptionError", "Description", 20, 200);
}

// Called by <form onsubmit="return validateDepartmentForm()">
function validateDepartmentForm()
{
    let validCode = validateDeptCode();
    let validName = validateDeptName();
    let validLead = validateDeptLead();
    let validMin = validateMinBudget();
    let validMax = validateMaxBudget();
    let validStatus = validateCategoryStatus();
    let validSkills = validateCategorySkills();
    let validDescription = validateDescription();

    let isValid = validCode && validName && validLead && validMin && validMax &&
                  validStatus && validSkills && validDescription;

    if (isValid)
    {
        let name = safeText(document.getElementById("deptName").value.trim());
        let code = document.getElementById("deptCode").value.trim().toUpperCase();
        showResult(true, "Category " + name + " (" + code + ") passed all validation checks!");
    }
    else
    {
        showResult(false);
    }

    return false;   // validation-only project: no server yet
}

// Called by oninput on the description box
function updateDescCount()
{
    let text = document.getElementById("description").value;
    let counter = document.getElementById("descCount");

    counter.innerHTML = text.length + " / 200 characters (minimum 20)";

    if (text.length > 200)
    {
        counter.className = "hint char-count-over";
    }
    else if (text.length >= 20)
    {
        counter.className = "hint char-count-met";
    }
    else
    {
        counter.className = "hint";
    }
}

// Called by onreset: clear errors and set the character counter back to 0
function resetDepartmentForm()
{
    clearAllErrors();
    updateDescCount();
}
