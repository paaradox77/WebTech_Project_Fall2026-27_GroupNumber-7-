<?php
// GET  : is a client logged in? Also returns the email saved by the "remember" cookie
// POST : action=login  -> check email + password, start the session
//        action=logout -> destroy the session
require_once __DIR__ . "/common.php";

$method = onlyMethods(["GET", "POST"]);

if($method == "GET")
    {
        $db = new Database();
        $client = null;
        if(isset($_SESSION["client_id"]))
            {
                $client = $db->findClient($_SESSION["client_id"]);
            }

        $answer = ["ok" => true, "loggedIn" => false, "rememberedEmail" => $_COOKIE["remember_email"] ?? ""];
        if($client)
            {
                $answer["loggedIn"] = true;
                $answer["name"] = $client["name"];
                $answer["csrf"] = getCsrfToken();
            }
        sendHtml(200, $answer);
    }

$action = postText("action");

if($action == "logout")
    {
        checkCsrf();
        session_unset();
        session_destroy();
        sendHtml(200, ["ok" => true, "message" => "You are logged out."]);
    }

if($action != "login")
    {
        sendHtml(400, ["ok" => false, "error" => "Unknown action."]);
    }

$Email = strtolower(trim(postText("email")));
$Password = postText("password");
$Remember = (postText("remember")) == "1";

$errors = [];
$error = validateEmail($Email);
if($error != "") { $errors["email"] = $error; }
if($Password == "") { $errors["password"] = "Enter your password."; }

if(count($errors) > 0)
    {
        sendHtml(400, ["ok" => false, "errors" => $errors]);
    }

$db = new Database();
$client = $db->loginClient($Email, $Password);

// One message for a wrong email and for a wrong password
if(!$client)
    {
        sendHtml(401, ["ok" => false, "error" => "Wrong email or password."]);
    }

session_regenerate_id(true);
$_SESSION["client_id"] = (int) $client["id"];
unset($_SESSION["csrf"]);

// Remember only the email (never the password) for 7 days
if($Remember)
    {
        setcookie("remember_email", $Email, ["expires" => time() + 86400 * 7, "path" => "/", "httponly" => true, "samesite" => "Lax"]);
    }
else
    {
        setcookie("remember_email", "", ["expires" => time() - 3600, "path" => "/", "httponly" => true, "samesite" => "Lax"]);
    }

sendHtml(200, ["ok" => true, "name" => $client["name"], "csrf" => getCsrfToken()]);
?>
