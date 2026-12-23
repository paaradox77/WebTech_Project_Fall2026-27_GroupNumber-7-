<?php
session_start();
require_once __DIR__ . "/../Model/db.php";

function validateFullName(string $fullName): string
{
    if ($fullName === "" || strlen($fullName) < 3) {
        return "Full name must be at least 3 characters.";
    }
    return "";
}

function validateEmail(string $email): string
{
    if ($email === "") {
        return "Email is required.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Invalid email format.";
    }
    return "";
}

function validatePhone(string $phone): string
{
    if ($phone === "") {
        return "Phone number is required.";
    }
    if (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        return "Enter a valid Bangladesh phone number (e.g., 01712345678).";
    }
    return "";
}

function validateDob(string $dob): string
{
    if ($dob === "") {
        return "Date of birth is required.";
    }
    $birthDate = DateTime::createFromFormat("Y-m-d", $dob);
    $today = new DateTime();
    if (!$birthDate || $birthDate > $today) {
        return "Enter a valid date of birth.";
    }
    if ($today->diff($birthDate)->y < 18) {
        return "Freelancer must be at least 18 years old.";
    }
    return "";
}

function validateRegPassword(string $password): string
{
    if ($password === "") {
        return "Password is required.";
    }
    if (strlen($password) < 6 || !preg_match("/[A-Za-z]/", $password) || !preg_match("/[0-9]/", $password)) {
        return "Password must be 6+ characters with at least one letter and one number.";
    }
    return "";
}

function validateConfirmPassword(string $password, string $confirm): string
{
    if ($confirm === "") {
        return "Please confirm your password.";
    }
    if ($password !== $confirm) {
        return "Passwords do not match.";
    }
    return "";
}

if (isset($_POST["checkEmail"])) {
    header("Content-Type: text/html; charset=utf-8");
    $checkEmail = trim($_POST["email"] ?? "");
    $err = validateEmail($checkEmail);

    if ($err !== "") {
        echo '<span class="ajax-msg err">' . htmlspecialchars($err) . "</span>";
        exit;
    }

    $db = new Database();
    if ($db->emailExists($checkEmail)) {
        echo '<span class="ajax-msg err">Email is already registered.</span>';
    } else {
        echo '<span class="ajax-msg ok">Email is available.</span>';
    }
    exit;
}

$fullName = "";
$email = "";
$phone = "";
$dob = "";
$terms = false;

$nameErr = "";
$emailErr = "";
$phoneErr = "";
$dobErr = "";
$passErr = "";
$confErr = "";
$termsErr = "";
$successMsg = "";

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    $fullName = trim($_POST["fullName"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $dob = trim($_POST["dob"] ?? "");
    $regPass = $_POST["regPass"] ?? "";
    $confirmPass = $_POST["confirmPass"] ?? "";
    $terms = isset($_POST["terms"]);

    $nameErr = validateFullName($fullName);
    $emailErr = validateEmail($email);
    $phoneErr = validatePhone($phone);
    $dobErr = validateDob($dob);
    $passErr = validateRegPassword($regPass);
    $confErr = validateConfirmPassword($regPass, $confirmPass);
    $termsErr = $terms ? "" : "You must agree to the terms and conditions.";

    if ($nameErr === "" && $emailErr === "" && $phoneErr === "" && $dobErr === "" && $passErr === "" && $confErr === "" && $termsErr === "") {
        $db = new Database();
        if ($db->emailExists($email)) {
            $emailErr = "This email is already registered.";
        } else {
            $code = $db->registerFreelancer($fullName, $email, $phone, $dob, $regPass);
            if ($code !== null) {
                $successMsg = "Registration successful! Your Freelancer ID is {$code}. You can now log in.";
                $fullName = $email = $phone = $dob = "";
                $terms = false;
            } else {
                $nameErr = "Registration failed. Please try again.";
            }
        }
    }
}
