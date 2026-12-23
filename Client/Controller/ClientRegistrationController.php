<?php
// POST: create a new client account
require_once __DIR__ . "/common.php";

onlyMethods(["POST"]);

// Live check while the client types the email
if(postText("action") == "checkEmail")
    {
        $Email = strtolower(trim(postText("email")));
        if(validateEmail($Email) != "")
            {
                sendHtml(400, ["ok" => false, "error" => "Enter a valid email address."]);
            }
        $db = new Database();
        sendHtml(200, ["ok" => true, "available" => !$db->emailExist($Email)]);
    }

$FullName = trim(postText("fullName"));
$Email = strtolower(trim(postText("email")));
$Phone = trim(postText("phone"));
$Company = trim(postText("companyName"));
$Password = postText("password");
$ConfirmPassword = postText("confirmPassword");

// One entry per wrong field: field name => message
$errors = [];

$error = validateName($FullName);
if($error != "") { $errors["fullName"] = $error; }

$error = validateEmail($Email);
if($error != "") { $errors["email"] = $error; }

$error = validatePhone($Phone);
if($error != "") { $errors["phone"] = $error; }

if($Company != "" && textLength($Company) > 100)
    {
        $errors["companyName"] = "Company name cannot exceed 100 characters.";
    }

$error = validatePassword($Password);
if($error != "") { $errors["password"] = $error; }

if($ConfirmPassword == "")
    {
        $errors["confirmPassword"] = "Please confirm your password.";
    }
else if($ConfirmPassword !== $Password)
    {
        $errors["confirmPassword"] = "Passwords do not match.";
    }

if(count($errors) > 0)
    {
        sendHtml(400, ["ok" => false, "errors" => $errors]);
    }

$db = new Database();

if($db->emailExist($Email))
    {
        sendHtml(400, ["ok" => false, "errors" => ["email" => "This email is already registered."]]);
    }

if($db->phoneExist($Phone))
    {
        sendHtml(400, ["ok" => false, "errors" => ["phone" => "This mobile number is already registered."]]);
    }

$companyValue = $Company == "" ? null : $Company;

if($db->createClient($FullName, $Email, $Phone, $companyValue, $Password))
    {
        sendHtml(201, ["ok" => true, "message" => "Account created successfully. You can login now."]);
    }

sendHtml(400, ["ok" => false, "error" => $db->lastError != "" ? "Registration failed: " . $db->lastError : "Registration failed. Please try again."]);
?>
