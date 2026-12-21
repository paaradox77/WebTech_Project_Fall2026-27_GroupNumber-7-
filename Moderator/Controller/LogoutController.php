<?php
session_start();

unset($_SESSION["loged_in"]);
unset($_SESSION["username"]);

header("Location: ../View/Pages/ModeratorLogin.php");
exit();
?>