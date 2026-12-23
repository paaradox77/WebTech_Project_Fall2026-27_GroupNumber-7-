<?php
session_start();
require_once __DIR__ . "/../Model/db.php";

function validateRegName($RegName)
{
    if($RegName == "")
        {
            return "Enter The Name";
        }
    if(strlen($RegName) < 3)
        {
            return "Name Must Be atleast 3 Char";
        }
    return "";
}

function validateRegEmail($RegEmail)
{
    if($RegEmail == "")
        {
            return "Please Enter The Email";
        }
    if(!filter_var($RegEmail, FILTER_VALIDATE_EMAIL))
        {
            return "Please Enter The Email Again";
        }
    if(!preg_match("/@sbd\.com$/", $RegEmail))
        {
            return "Use your official email ending with @sbd.com";
        }
    return "";
}

function validateRegId($RegId)
{
    if($RegId == "")
        {
            return "Enter The Moderator ID";
        }
    if(!preg_match("/^MOD-[0-9]{4}$/", $RegId))
        {
            return "Moderator ID must look like MOD-1234";
        }
    return "";
}

function validateRegPassword($RegPassword)
{
    if($RegPassword == "")
        {
            return "Enter The Password";
        }
    if(strlen($RegPassword) < 6)
        {
            return "Password Must Be atleast 6 Char";
        }
    return "";
}

function validateRegConfirm($RegPassword, $RegConfirm)
{
    if($RegConfirm == "")
        {
            return "Enter the Password again";
        }
    if($RegConfirm != $RegPassword)
        {
            return "The two passwords do not match";
        }
    return "";
}

if(isset($_POST["checkUser"]))
    {
        $CheckId = trim($_POST["username"] ?? "");
        if($CheckId != "")
            {
                $db = new Database();
                if($db->userExist($CheckId, ""))
                    {
                        echo "<span style='color:red'>This Moderator ID is already registered</span>";
                    }
                else
                    {
                        echo "<span style='color:green'>This Moderator ID is available</span>";
                    }
            }
        exit();
    }

$RegName = "";
$RegEmail = "";
$RegId = "";
$RegPassword = "";
$RegConfirm = "";

$RegNameError = "";
$RegEmailError = "";
$RegIdError = "";
$RegPasswordError = "";
$RegConfirmError = "";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $RegName = trim($_POST["RegName"] ?? "");
        $RegEmail = trim($_POST["RegEmail"] ?? "");
        $RegId = trim($_POST["RegId"] ?? "");
        $RegPassword = $_POST["RegPassword"] ?? "";
        $RegConfirm = $_POST["RegConfirm"] ?? "";

        $RegNameError = validateRegName($RegName);
        $RegEmailError = validateRegEmail($RegEmail);
        $RegIdError = validateRegId($RegId);
        $RegPasswordError = validateRegPassword($RegPassword);
        $RegConfirmError = validateRegConfirm($RegPassword, $RegConfirm);

        if($RegNameError == "" && $RegEmailError == "" && $RegIdError == "" && $RegPasswordError == "" && $RegConfirmError == "")
            {
                $db = new Database();
                if($db->userExist($RegId, $RegEmail))
                    {
                        $RegIdError = "This Moderator ID or Email is already registered";
                    }
                else
                    {
                        $db->createUser($RegName, $RegEmail, $RegId, $RegPassword);
                        header("Location: ModeratorLogin.php");
                        exit();
                    }
            }
    }

?>
