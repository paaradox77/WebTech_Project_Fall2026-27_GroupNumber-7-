<?php
session_start();
require_once __DIR__ . "/../Model/db.php";

function validateLoginId($LoginId)
{
    if($LoginId == "")
        {
            return "Enter The Moderator ID";
        }
    if(!preg_match("/^MOD-[0-9]{4}$/", $LoginId))
        {
            return "Moderator ID must look like MOD-1234";
        }
    return "";
}

function validateLoginPassword($LoginPassword)
{
    if($LoginPassword == "")
        {
            return "Enter The Password";
        }
    if(strlen($LoginPassword) < 6)
        {
            return "Password Must Be atleast 6 Char";
        }
    return "";
}

$LoginId = "";
$LoginPassword = "";

$LoginIdError = "";
$LoginPasswordError = "";
$LoginMessage = "";
$Remember = false;

if(isset($_COOKIE["remember_user"]))
    {
        $LoginId = $_COOKIE["remember_user"];
        $Remember = true;
    }

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $LoginId = trim($_POST["LoginId"] ?? "");
        $LoginPassword = $_POST["LoginPassword"] ?? "";
        $Remember = isset($_POST["Remember"]);

        $LoginIdError = validateLoginId($LoginId);
        $LoginPasswordError = validateLoginPassword($LoginPassword);

        if($LoginIdError == "" && $LoginPasswordError == "")
            {
                $db = new Database();
                $user = $db->loginUser($LoginId, $LoginPassword);
                if($user == null)
                    {
                        $LoginPasswordError = "Wrong Moderator ID or Password, please register first";
                    }
            }

        if($LoginIdError == "" && $LoginPasswordError == "")
            {
                $_SESSION["loged_in"] = true;
                $_SESSION["username"] = $LoginId;
                $_SESSION["moderator_id"] = (int) $user["id"];

                if($Remember)
                    {
                        setcookie("remember_user", $LoginId, time() + 86400 * 3, "/");
                    }
                else
                    {
                        setcookie("remember_user", "", time() - 86400 * 3, "/");
                    }

                header("Location: ReviewReports.php");
                exit();
            }
        else
            {
                $LoginMessage = "Login failed, please check the red messages below";
            }
    }

?>
