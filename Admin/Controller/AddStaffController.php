<?php
require_once __DIR__."/../Model/db.php";
session_start();

if(!isset($_SESSION["loged_in"]) || !isset($_SESSION["role"]) || $_SESSION["role"] != "admin" || !isset($_SESSION["user_id"]))
    {
        header("Location: AdminLogin.php");
        exit();
    }

function validateStaffRole($StaffRole)
{
    $AllowedRoles = ["Platform Support Specialist", "Trust & Safety Moderator", "Operations Coordinator", "Finance Assistant"];
    if($StaffRole == "")
        {
            return "Please select the team role";
        }
    if(!in_array($StaffRole, $AllowedRoles))
        {
            return "Select a valid team role";
        }
    return "";
}

function validateName($Name)
{
    $pattern = "/^[A-Za-z][A-Za-z .'-]{1,49}$/";
    if($Name == "")
        {
            return "Please enter the name";
        }
    if(!preg_match($pattern, $Name))
        {
            return "Use 2 - 50 letters, spaces, apostrophes or hyphens";
        }
    return "";
}

function validateEmail($Email)
{
    if($Email == "")
        {
            return "Please enter the email";
        }
    if(!filter_var($Email, FILTER_VALIDATE_EMAIL))
        {
            return "Enter a valid email address";
        }
    return "";
}

function validatePhone($Phone)
{
    $pattern = '/^(?:\+?88)?01[3-9]\d{8}$/';
    if($Phone == "")
        {
            return "Please enter the mobile number";
        }
    if(!preg_match($pattern, $Phone))
        {
            return "Enter a valid Bangladesh mobile number";
        }
    return "";
}

function getStaffRoleTeam($StaffRole)
{
    if($StaffRole == "Platform Support Specialist")
        {
            return "Client Support";
        }
    if($StaffRole == "Trust & Safety Moderator")
        {
            return "Trust & Safety";
        }
    if($StaffRole == "Operations Coordinator")
        {
            return "Platform Operations";
        }
    if($StaffRole == "Finance Assistant")
        {
            return "Finance";
        }
    return "";
}

function validateDepartment($Department, $StaffRole)
{
    $AllowedDepartments = ["Client Support", "Trust & Safety", "Platform Operations", "Finance"];
    if($Department == "")
        {
            return "Please select the platform team";
        }
    if(!in_array($Department, $AllowedDepartments))
        {
            return "Select a valid platform team";
        }
    $ExpectedTeam = getStaffRoleTeam($StaffRole);
    if($StaffRole != "" && $ExpectedTeam != "" && $Department != $ExpectedTeam)
        {
            return $StaffRole . " must be assigned to " . $ExpectedTeam;
        }
    return "";
}

function validateEmploymentType($EmploymentType)
{
    $AllowedTypes = ["Full-time", "Part-time", "Contract"];
    if($EmploymentType == "")
        {
            return "Please select the employment type";
        }
    if(!in_array($EmploymentType, $AllowedTypes))
        {
            return "Select a valid employment type";
        }
    return "";
}

function validateStartDate($StartDate)
{
    $pattern = '/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/';
    if($StartDate == "")
        {
            return "Please enter the start date";
        }
    if(!preg_match($pattern, $StartDate))
        {
            return "Enter a valid start date";
        }
    $Timestamp = strtotime($StartDate);
    if($Timestamp === false || date("Y-m-d", $Timestamp) != $StartDate)
        {
            return "Enter a valid start date";
        }
    $Days = (int) round(($Timestamp - strtotime(date("Y-m-d"))) / 86400);
    if($Days < -3650 || $Days > 30)
        {
            return "Start date must be within 10 years past or 30 days ahead";
        }
    return "";
}

function validateSalary($Salary, $EmploymentType)
{
    $pattern = '/^[0-9]+$/';
    if($Salary == "")
        {
            return "Please enter the monthly salary";
        }
    if(!preg_match($pattern, $Salary))
        {
            return "Monthly salary must be a whole number";
        }
    $Value = (int) $Salary;
    if($Value < 10000 || $Value > 500000)
        {
            return "Monthly salary must be a whole number between 10000 and 500000";
        }
    if($EmploymentType == "Part-time" && $Value > 100000)
        {
            return "Part-time monthly salary cannot exceed 100000 BDT";
        }
    return "";
}

$StaffRole = "";
$StaffName = "";
$StaffEmail = "";
$StaffPhone = "";
$Department = "";
$EmploymentType = "";
$StartDate = "";
$Salary = "";

$StaffRoleError = "";
$StaffNameError = "";
$StaffEmailError = "";
$StaffPhoneError = "";
$DepartmentError = "";
$EmploymentTypeError = "";
$StartDateError = "";
$SalaryError = "";
$ResultMessage = "";
$ResultClass = "";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $StaffRole = $_POST["staffRole"] ?? "";
        $StaffName = trim($_POST["staffName"] ?? "");
        $StaffEmail = trim($_POST["staffEmail"] ?? "");
        $StaffPhone = trim($_POST["staffPhone"] ?? "");
        $Department = $_POST["department"] ?? "";
        $EmploymentType = $_POST["employmentType"] ?? "";
        $StartDate = $_POST["startDate"] ?? "";
        $Salary = trim($_POST["salary"] ?? "");

        $StaffRoleError = validateStaffRole($StaffRole);
        $StaffNameError = validateName($StaffName);
        $StaffEmailError = validateEmail($StaffEmail);
        $StaffPhoneError = validatePhone($StaffPhone);
        $DepartmentError = validateDepartment($Department, $StaffRole);
        $EmploymentTypeError = validateEmploymentType($EmploymentType);
        $StartDateError = validateStartDate($StartDate);
        $SalaryError = validateSalary($Salary, $EmploymentType);

        if($StaffRoleError == "" && $StaffNameError == "" && $StaffEmailError == "" && $StaffPhoneError == "" && $DepartmentError == "" && $EmploymentTypeError == "" && $StartDateError == "" && $SalaryError == "")
            {
                $db = new Database();
                if($db->staffEmailExists($StaffEmail))
                    {
                        $StaffEmailError = "Staff Email Already Exist";
                        $ResultMessage = "Please fix the errors and try again.";
                        $ResultClass = "failed";
                    }
                else
                    {
                        $DepartmentId = $db->getDepartmentId($Department);
                        if($DepartmentId == 0)
                            {
                                $DepartmentError = "Selected platform team was not found";
                                $ResultMessage = "Please fix the errors and try again.";
                                $ResultClass = "failed";
                            }
                        else
                            {
                                $EmploymentValue = strtolower($EmploymentType);
                                $CreatedBy = (int) $_SESSION["user_id"];
                                if($db->addStaff($StaffName, $StaffEmail, $StaffPhone, $StaffRole, $DepartmentId, $EmploymentValue, $StartDate, (float) $Salary, $CreatedBy))
                                    {
                                        $ResultMessage = "Staff member added successfully.";
                                        $ResultClass = "success";
                                        $StaffRole = "";
                                        $StaffName = "";
                                        $StaffEmail = "";
                                        $StaffPhone = "";
                                        $Department = "";
                                        $EmploymentType = "";
                                        $StartDate = "";
                                        $Salary = "";
                                    }
                                else
                                    {
                                        $ResultMessage = "Staff member could not be added.";
                                        $ResultClass = "failed";
                                    }
                            }
                    }
            }
        else
            {
                $ResultMessage = "Please fix the errors and try again.";
                $ResultClass = "failed";
            }
    }
?>
