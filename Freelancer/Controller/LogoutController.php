<?php
session_start();
$_SESSION = [];
session_destroy();
header("Location: ../View/Pages/FreelancerLogin.php");
exit;
