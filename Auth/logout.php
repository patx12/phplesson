<?php
$session_start = session_start();

$_SESSION = [];

session_destroy();

setcookie("PHPSESSID", "", time() - 3600, "/");

header("Location: login.php");
exit();
?>