<?php
// Shared by every controller: session, security headers, HTML answer,
// login guard, CSRF check and the validation functions.

// Warnings must never be printed in front of the answer (they go to the PHP error log)
ini_set("display_errors", "0");
date_default_timezone_set("Asia/Dhaka");

// Session cookie: HttpOnly (JavaScript cannot read it) and SameSite=Lax
session_set_cookie_params(["path" => "/", "httponly" => true, "samesite" => "Lax"]);
session_start();

// Security headers on every response
header("Content-Type: text/html; charset=UTF-8");
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: DENY");
header("Content-Security-Policy: default-src 'none'; frame-ancestors 'none'");

require_once __DIR__ . "/../Model/db.php";

// Turns a value into HTML: a list becomes <ol>, a named array becomes <dl>,
// everything else becomes escaped text (true = "1", false and null = "")
function toHtml($value)
{
    if(!is_array($value))
        {
            return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
        }
    $html = "";
    if($value === [] || array_keys($value) === range(0, count($value) - 1))
        {
            foreach($value as $item)
                {
                    $html .= "<li>" . toHtml($item) . "</li>";
                }
            return "<ol>" . $html . "</ol>";
        }
    foreach($value as $key => $item)
        {
            $html .= "<dt>" . toHtml($key) . "</dt><dd>" . toHtml($item) . "</dd>";
        }
    return "<dl>" . $html . "</dl>";
}

// Sends the HTML answer with a status code and stops the script
function sendHtml($status, $data)
{
    http_response_code($status);
    echo '<div id="response">' . toHtml($data) . '</div>';
    exit();
}

// Any unexpected error: short message for the user, details stay in the log
set_exception_handler(function ($e) {
    error_log($e->getMessage());
    sendHtml(500, ["ok" => false, "error" => "Server error. Please try again."]);
});

// ---------------------------------------------------------------- guard

// Every protected controller calls this first. Returns the logged in client.
function requireClient($db)
{
    $client = null;
    if(isset($_SESSION["client_id"]))
        {
            $client = $db->findClient($_SESSION["client_id"]);
        }
    if(!$client)
        {
            sendHtml(401, ["ok" => false, "error" => "Please login as a client first."]);
        }
    return $client;
}

function onlyMethods($allowed)
{
    $method = $_SERVER["REQUEST_METHOD"] ?? "";
    if(!in_array($method, $allowed))
        {
            sendHtml(405, ["ok" => false, "error" => "Method not allowed."]);
        }
    return $method;
}

// A POST value as text. A missing value, or an array sent by hand, becomes "".
function postText($name)
{
    $value = $_POST[$name] ?? "";
    return is_string($value) ? $value : "";
}

// Number of characters, not bytes, so that Bangla text is counted correctly
function textLength($text)
{
    return (int) preg_match_all("/./us", $text);
}

// ----------------------------------------------------------------- CSRF

// A secret token kept in the session. The page gets it with the data
// and sends it back with every POST that changes something.
function getCsrfToken()
{
    if(!isset($_SESSION["csrf"]))
        {
            $_SESSION["csrf"] = bin2hex(random_bytes(32));
        }
    return $_SESSION["csrf"];
}

function checkCsrf()
{
    $sent = postText("csrf");
    if(!isset($_SESSION["csrf"]) || !hash_equals($_SESSION["csrf"], $sent))
        {
            sendHtml(403, ["ok" => false, "error" => "Invalid security token. Reload the page."]);
        }
}

// ----------------------------------------------------------- validation
// Every validate function returns "" when the value is fine, or the error message.

function validateName($Name)
{
    if($Name == "")
        {
            return "Please enter your full name.";
        }
    if(!preg_match("/^[a-zA-Z. '-]{2,80}$/", $Name))
        {
            return "Name must be 2 to 80 letters (space, dot, hyphen and apostrophe are allowed).";
        }
    return "";
}

function validateEmail($Email)
{
    if($Email == "")
        {
            return "Please enter your email.";
        }
    if(strlen($Email) > 100 || !filter_var($Email, FILTER_VALIDATE_EMAIL))
        {
            return "Enter a valid email address.";
        }
    return "";
}

function validatePhone($Phone)
{
    $pattern = '/^(?:\+?88)?01[3-9]\d{8}$/';
    if($Phone == "")
        {
            return "Please enter your mobile number.";
        }
    if(!preg_match($pattern, $Phone))
        {
            return "Enter a valid Bangladesh mobile number.";
        }
    return "";
}

function validatePassword($Password)
{
    if($Password == "")
        {
            return "Please enter a password.";
        }
    if(strlen($Password) < 8)
        {
            return "Password must be at least 8 characters.";
        }
    if(!preg_match("/[A-Za-z]/", $Password) || !preg_match("/[0-9]/", $Password))
        {
            return "Password must contain at least one letter and one digit.";
        }
    return "";
}

// A whole number of at least 1 (budget, price). Returns "" or the message.
function validateMoney($Value, $FieldName)
{
    if($Value == "")
        {
            return $FieldName . " is required.";
        }
    if(filter_var($Value, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 100000000]]) === false)
        {
            return $FieldName . " must be a positive whole BDT amount.";
        }
    return "";
}

// A real date written as YYYY-MM-DD. $mustBeAfterToday: true = tomorrow or later.
function validateFutureDate($Value, $mustBeAfterToday)
{
    if($Value == "")
        {
            return "Please choose a date.";
        }
    $date = DateTime::createFromFormat("Y-m-d", $Value);
    if(!$date || $date->format("Y-m-d") !== $Value)
        {
            return "Choose a valid date.";
        }
    $today = date("Y-m-d");
    if($mustBeAfterToday && $Value <= $today)
        {
            return "The date must be in the future.";
        }
    if(!$mustBeAfterToday && $Value < $today)
        {
            return "The date cannot be in the past.";
        }
    return "";
}
?>
