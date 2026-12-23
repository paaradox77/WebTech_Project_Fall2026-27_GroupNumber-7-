<?php
session_start();
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/../Model/activity.php";

if (isset($_POST["checkEmail"])) {
    header("Content-Type: application/json; charset=utf-8");
    $checkEmail = trim($_POST["email"] ?? "");

    if ($checkEmail === "" || !filter_var($checkEmail, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["available" => false, "message" => "Enter a valid email address."]);
        exit;
    }

    $db = new Database();
    if ($db->emailExists($checkEmail)) {
        echo json_encode(["available" => false, "message" => "Email is already registered."]);
    } else {
        echo json_encode(["available" => true, "message" => "Email is available."]);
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

    if ($fullName === "" || strlen($fullName) < 3) {
        $nameErr = "Full name must be at least 3 characters.";
    }

    if ($email === "") {
        $emailErr = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format.";
    }

    if ($phone === "") {
        $phoneErr = "Phone number is required.";
    } elseif (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        $phoneErr = "Enter a valid Bangladesh phone number (e.g., 01712345678).";
    }

    if ($dob === "") {
        $dobErr = "Date of birth is required.";
    } else {
        $birthDate = DateTime::createFromFormat("Y-m-d", $dob);
        $today = new DateTime();
        if (!$birthDate || $birthDate > $today) {
            $dobErr = "Enter a valid date of birth.";
        } elseif ($today->diff($birthDate)->y < 18) {
            $dobErr = "Freelancer must be at least 18 years old.";
        }
    }

    if ($regPass === "") {
        $passErr = "Password is required.";
    } elseif (strlen($regPass) < 6 || !preg_match("/[A-Za-z]/", $regPass) || !preg_match("/[0-9]/", $regPass)) {
        $passErr = "Password must be 6+ characters with at least one letter and one number.";
    }

    if ($confirmPass === "") {
        $confErr = "Please confirm your password.";
    } elseif ($regPass !== $confirmPass) {
        $confErr = "Passwords do not match.";
    }

    if (!$terms) {
        $termsErr = "You must agree to the terms and conditions.";
    }

    if ($nameErr === "" && $emailErr === "" && $phoneErr === "" && $dobErr === "" && $passErr === "" && $confErr === "" && $termsErr === "") {
        $db = new Database();
        if ($db->emailExists($email)) {
            $emailErr = "This email is already registered.";
        } else {
            $code = $db->registerFreelancer($fullName, $email, $phone, $dob, $regPass);
            if ($code !== null) {
                appendFreelancerActivity([
                    "event" => "freelancer_registered",
                    "freelancer_code" => $code,
                    "email" => $email,
                    "timestamp" => date(DATE_ATOM),
                ]);
                $successMsg = "Registration successful! Your Freelancer ID is {$code}. You can now log in.";
                $fullName = $email = $phone = $dob = "";
                $terms = false;
            } else {
                $nameErr = "Registration failed. Please try again.";
            }
        }
    }
}
