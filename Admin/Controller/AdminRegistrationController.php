<?php
require_once __DIR__."/../Model/db.php";
session_start();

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

function validateAdminId($AdminId)
{
    $pattern = '/^ADM-[0-9]{4}$/';
    if($AdminId == "")
        {
            return "Please enter the Admin ID";
        }
    if(!preg_match($pattern, $AdminId))
        {
            return "Use the format ADM-1234";
        }
    return "";
}

function validateAdminRole($AdminRole)
{
    $AllowedRoles = ["Platform Admin", "Operations Admin", "Trust and Safety Admin"];
    if($AdminRole == "")
        {
            return "Please select the admin role";
        }
    if(!in_array($AdminRole, $AllowedRoles))
        {
            return "Select a valid admin role";
        }
    return "";
}

function validatePermissions($Permissions)
{
    $AllowedPermissions = ["Freelancers", "Clients", "Projects", "Payments", "Disputes", "Reports"];
    if(count($Permissions) < 1)
        {
            return "Please select at least 1 permission";
        }
    foreach($Permissions as $Permission)
        {
            if(!in_array($Permission, $AllowedPermissions))
                {
                    return "Select a valid permission";
                }
        }
    return "";
}

function validatePassword($Password)
{
    if($Password == "")
        {
            return "Please enter the password";
        }
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/", $Password))
        {
            return "Use 8+ characters with uppercase, lowercase and a number";
        }
    return "";
}

function validateConfirmPassword($Password, $ConfirmPassword)
{
    if($ConfirmPassword == "")
        {
            return "Please confirm the password";
        }
    if($Password != $ConfirmPassword)
        {
            return "Passwords do not match";
        }
    return "";
}

function validateTerms($Terms)
{
    if(!$Terms)
        {
            return "Please confirm the classroom demo notice";
        }
    return "";
}

function makeAdminCaptcha()
{
    $First = rand(1, 9);
    $Second = rand(1, 9);
    $_SESSION["admin_captcha_answer"] = $First + $Second;
    $_SESSION["admin_captcha_question"] = "What is " . $First . " + " . $Second . " ?";
}

function validateCaptcha($CaptchaAnswer)
{
    $pattern = '/^[0-9]+$/';
    if($CaptchaAnswer == "")
        {
            return "Please answer the security question";
        }
    if(!preg_match($pattern, $CaptchaAnswer))
        {
            return "Enter a valid CAPTCHA answer";
        }
    if(!isset($_SESSION["admin_captcha_answer"]) || (int) $CaptchaAnswer != (int) $_SESSION["admin_captcha_answer"])
        {
            return "Wrong answer. A new question has been given, please try again";
        }
    return "";
}

function getAdminRoleTeam($AdminRole)
{
    if($AdminRole == "Platform Admin")
        {
            return "Platform Operations";
        }
    if($AdminRole == "Operations Admin")
        {
            return "Platform Operations";
        }
    if($AdminRole == "Trust and Safety Admin")
        {
            return "Trust & Safety";
        }
    return "";
}

function appendActivity($activity)
{
    $activityFile = __DIR__ . "/../../storage/activity.json";
    $contents = file_get_contents($activityFile);
    $activities = $contents === false ? null : json_decode($contents, true);
    if (!is_array($activities)) {
        return false;
    }

    $activities[] = $activity;
    $json = json_encode($activities, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    return $json !== false && file_put_contents($activityFile, $json, LOCK_EX) !== false;
}

if(isset($_POST["newCaptcha"]))
    {
        makeAdminCaptcha();
        echo $_SESSION["admin_captcha_question"];
        exit();
    }

if(!isset($_SESSION["admin_captcha_answer"]))
    {
        makeAdminCaptcha();
    }

$CaptchaQuestion = $_SESSION["admin_captcha_question"];
$FullName = "";
$Email = "";
$AdminId = "";
$AdminRole = "";
$Permissions = [];
$Password = "";
$ConfirmPassword = "";
$Terms = false;
$CaptchaAnswer = "";

$FullNameError = "";
$EmailError = "";
$AdminIdError = "";
$AdminRoleError = "";
$PermissionsError = "";
$PasswordError = "";
$ConfirmPasswordError = "";
$TermsError = "";
$CaptchaError = "";
$RegistrationError = "";

if(isset($_POST["checkUser"]))
    {
        $AdminId = trim($_POST["username"] ?? "");
        $AdminIdError = validateAdminId($AdminId);
        if($AdminIdError == "")
            {
                $db = new Database();
                if($db->userExist($AdminId, ""))
                    {
                        $AdminIdError = "Admin ID Already Exist";
                    }
            }
        echo $AdminIdError == "" ? "<span class='success'> Admin ID Available </span>" : $AdminIdError;
        exit();
    }

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $FullName = trim($_POST["fullName"] ?? "");
        $Email = trim($_POST["email"] ?? "");
        $AdminId = trim($_POST["adminId"] ?? "");
        $AdminRole = $_POST["adminRole"] ?? "";
        $Permissions = $_POST["permissions"] ?? [];
        if(!is_array($Permissions))
            {
                $Permissions = [];
            }
        $Password = $_POST["password"] ?? "";
        $ConfirmPassword = $_POST["confirmPassword"] ?? "";
        $Terms = isset($_POST["terms"]);
        $CaptchaAnswer = trim($_POST["captchaAnswer"] ?? "");

        $FullNameError = validateName($FullName);
        $EmailError = validateEmail($Email);
        $AdminIdError = validateAdminId($AdminId);
        $AdminRoleError = validateAdminRole($AdminRole);
        $PermissionsError = validatePermissions($Permissions);
        $PasswordError = validatePassword($Password);
        $ConfirmPasswordError = validateConfirmPassword($Password, $ConfirmPassword);
        $TermsError = validateTerms($Terms);
        $CaptchaError = validateCaptcha($CaptchaAnswer);

        if($FullNameError == "" && $EmailError == "" && $AdminIdError == "" && $AdminRoleError == "" && $PermissionsError == "" && $PasswordError == "" && $ConfirmPasswordError == "" && $TermsError == "" && $CaptchaError == "")
            {
                $db = new Database();
                if($db->userExist($AdminId, ""))
                    {
                        $AdminIdError = "Admin ID Already Exist";
                    }
                else if($db->userExist("", $Email))
                    {
                        $EmailError = "Email Already Exist";
                    }
                else
                    {
                        $TeamName = getAdminRoleTeam($AdminRole);
                        $DepartmentId = $db->getDepartmentId($TeamName);
                        if($DepartmentId == 0)
                            {
                                $AdminRoleError = "Selected admin role has no valid department";
                            }
                        else if($db->createUser($FullName, "", $Email, $AdminId, $Password))
                            {
                                $UserId = $db->getUserId($AdminId);
                                $StaffSaved = false;
                                if($UserId > 0)
                                    {
                                        $StaffSaved = $db->createAdminStaff($UserId, $FullName, $Email, $AdminRole, $DepartmentId, null);
                                    }

                                $PermissionsSaved = true;
                                if($StaffSaved)
                                    {
                                        foreach($Permissions as $Permission)
                                            {
                                                if(!$db->addPermission($UserId, $Permission))
                                                    {
                                                        $PermissionsSaved = false;
                                                    }
                                            }
                                    }

                                if($UserId > 0 && $StaffSaved && $PermissionsSaved)
                                    {
                                        $activitySaved = appendActivity([
                                            "event" => "admin_registered",
                                            "username" => $AdminId,
                                            "timestamp" => date(DATE_ATOM)
                                        ]);

                                        if($activitySaved)
                                            {
                                                header("Location: AdminLogin.php?registered=1");
                                                exit();
                                            }
                                        $db->deleteUser($UserId);
                                        $RegistrationError = "Registration failed because the activity could not be recorded.";
                                    }
                                else
                                    {
                                        if($UserId > 0)
                                            {
                                                $db->deleteUser($UserId);
                                            }
                                        $RegistrationError = "Registration Failed";
                                    }
                            }
                        else
                            {
                                $RegistrationError = "Registration Failed";
                            }
                    }
            }

        makeAdminCaptcha();
        $CaptchaQuestion = $_SESSION["admin_captcha_question"];
    }
?>
