<?php 
require_once __DIR__."/../Model/db.php";
session_start();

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
$AdminId = "";
$Password = "";
$CaptchaAnswer = "";
$AdminIdError = "";
$PasswordError = "";
$CaptchaError = "";
$Message = "";
$MessageClass = "";
$Remember = false;

if(isset($_GET["registered"]))
    {
        $Message = "Admin registration successful. Please log in.";
        $MessageClass = "success";
    }

if(isset($_COOKIE["remember_admin"]))
    {
        $AdminId = $_COOKIE["remember_admin"];
        $Remember = true;
    }

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $AdminId = trim($_POST["adminId"] ?? "");
        $Password = $_POST["adminPassword"] ?? "";
        $CaptchaAnswer = trim($_POST["captchaAnswer"] ?? "");
        $Remember = isset($_POST["remember"]);

        $AdminIdError = validateAdminId($AdminId);
        $PasswordError = validatePassword($Password);
        $CaptchaError = validateCaptcha($CaptchaAnswer);

        if($AdminIdError == "" && $PasswordError == "" && $CaptchaError == "")
            {
                $db = new Database();
                $User = $db->loginUser($AdminId, $Password);
                if($User)
                    {
                        session_regenerate_id(true);
                        $_SESSION["loged_in"] = true;
                        $_SESSION["username"] = $User["username"];
                        $_SESSION["role"] = $User["role"];
                        $_SESSION["user_id"] = (int) $User["id"];
                        $db->updateAdminLogin((int) $User["id"]);

                        if($Remember)
                            {
                                setcookie("remember_admin", $AdminId, time() + 86400 * 3, "/");
                            }
                        else
                            {
                                setcookie("remember_admin", "", time() - 86400 * 3, "/");
                            }

                        header("Location: AddStaff.php");
                        exit();
                    }
                else
                    {
                        $Message = "Wrong Admin ID or Password";
                        $MessageClass = "failed";
                    }
            }
        else
            {
                $Message = "Login failed, please check the red messages below";
                $MessageClass = "failed";
            }

        makeAdminCaptcha();
        $CaptchaQuestion = $_SESSION["admin_captcha_question"];
    }
?>
