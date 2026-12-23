<?php
session_start();
require_once __DIR__ . "/../Model/db.php";

$identifier = "";
$identifierError = "";
$passwordError = "";
$lockoutMsg = "";
$successMsg = "";
$remember = false;

if (isset($_COOKIE["remember_freelancer"])) {
    $identifier = $_COOKIE["remember_freelancer"];
    $remember = true;
}

if (isset($_SESSION["freelancer_id"])) {
    header("Location: BrowseProjects.php");
    exit;
}

$lockoutUntil = $_SESSION["lockout_until"] ?? 0;
if ($lockoutUntil > time()) {
    $remaining = $lockoutUntil - time();
    $lockoutMsg = "Too many failed login attempts. Please wait {$remaining} seconds.";
}

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST" && $lockoutMsg === "") {
    $identifier = trim($_POST["identifier"] ?? "");
    $password = $_POST["password"] ?? "";
    $remember = isset($_POST["remember"]);

    if ($identifier === "") {
        $identifierError = "Email or Freelancer ID is required.";
    } elseif (!filter_var($identifier, FILTER_VALIDATE_EMAIL) && !preg_match("/^FRE-[0-9]{4}$/", $identifier)) {
        $identifierError = "Enter a valid email or Freelancer ID (e.g., FRE-1001).";
    }

    if ($password === "") {
        $passwordError = "Password is required.";
    } elseif (strlen($password) < 6) {
        $passwordError = "Password must be at least 6 characters.";
    }

    if ($identifierError === "" && $passwordError === "") {
        $db = new Database();
        $user = $db->loginFreelancer($identifier, $password);

        if ($user !== null) {
            session_regenerate_id(true);
            $_SESSION["freelancer_id"] = (int) $user["id"];
            $_SESSION["freelancer_code"] = $user["freelancer_code"];
            $_SESSION["freelancer_name"] = $user["full_name"];
            unset($_SESSION["login_attempts"], $_SESSION["lockout_until"]);

            if ($remember) {
                setcookie("remember_freelancer", $identifier, time() + (86400 * 30), "/", "", false, true);
            } else {
                setcookie("remember_freelancer", "", time() - 3600, "/", "", false, true);
            }

            header("Location: BrowseProjects.php");
            exit;
        } else {
            $attempts = ($_SESSION["login_attempts"] ?? 0) + 1;
            $_SESSION["login_attempts"] = $attempts;

            if ($attempts >= 3) {
                $_SESSION["lockout_until"] = time() + 30;
                $_SESSION["login_attempts"] = 0;
                $lockoutMsg = "Too many failed login attempts. Locked for 30 seconds.";
            } else {
                $passwordError = "Invalid Email/Freelancer ID or Password. Attempt {$attempts} of 3.";
            }
        }
    }
}
