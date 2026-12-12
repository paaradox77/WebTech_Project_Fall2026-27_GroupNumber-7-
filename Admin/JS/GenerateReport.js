console.log("GenerateReport.js Connected");

adminResultId = "reportResult";

function validateReportType()
{
    return validateSelect("reportType", "reportTypeError", "report type");
}

function validateUserType()
{
    return validateSelect("userType", "userTypeError", "user type");
}

function validateFromDate()
{
    return validateDateWindow("fromDate", "fromDateError", "From date", -1825, 0);
}

function validateToDate()
{
    return validateDateWindow("toDate", "toDateError", "To date", -1825, 0);
}

function validateSections()
{
    return validateCheckbox("sections", "sectionsError", "report section", 2);
}

// Page-only rule: the CSV format cannot contain the "Charts" section
function validateFormat()
{
    if (!validateRadio("format", "formatError", "file format"))
    {
        return false;
    }

    let format = getRadioValue("format");
    let chartsBox = document.querySelector('input[name="sections"][value="Charts"]');

    if (format === "CSV" && chartsBox && chartsBox.checked)
    {
        showError("formatError", "CSV cannot include charts. Choose PDF / Excel or untick Charts");
        return false;
    }

    clearError("formatError");
    return true;
}

function validateSendTo()
{
    return validateEmail("sendTo", "sendToError");
}

// Called by <form onsubmit="return validateReportForm()">
function validateReportForm()
{
    let validType = validateReportType();
    let validUser = validateUserType();

    // Both dates: within the last 5 years (1825 days) and not in the future
    let validFrom = validateFromDate();
    let validTo = validateToDate();

    // Compare the two dates only when both are valid on their own
    let validRange = false;
    if (validFrom && validTo)
    {
        validRange = validateDateRange("fromDate", "toDate", "toDateError", 366);
    }

    let validSections = validateSections();
    let validFormat = validateFormat();
    let validEmail = validateSendTo();

    let isValid = validType && validUser && validFrom && validTo && validRange &&
                  validSections && validFormat && validEmail;

    if (isValid)
    {
        let type = document.getElementById("reportType").value;
        let from = document.getElementById("fromDate").value;
        let to = document.getElementById("toDate").value;
        let days = daysBetween(from, to) + 1;

        showResult(true, type + " report (" + from + " to " + to + ", " + days + " days, " +
                         getRadioValue("format") + ") is ready to generate!");
    }
    else
    {
        showResult(false);
    }

    return false;   // validation-only project: no server yet
}

// Called by onreset: clear all errors
function resetReportForm()
{
    clearAllErrors();
}
