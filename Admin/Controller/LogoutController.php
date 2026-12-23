<?php
session_start();

unset($_SESSION["loged_in"]);
unset($_SESSION["username"]);
unset($_SESSION["role"]);
unset($_SESSION["user_id"]);
setcookie("remember_admin", "", time() - 86400 * 3, "/");

header("Location: ../View/Pages/AdminLogin.php");
exit();
?>
