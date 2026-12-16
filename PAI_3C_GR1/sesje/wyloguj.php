<?php
session_start();
$_SESSION = [];
session_destroy();

$_SESSION['error'] = "Wylogowano użytkownika";
header('location: zaloguj.php');
exit();