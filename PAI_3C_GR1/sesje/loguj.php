<?php
session_start();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $login = $_POST['login'] ?? "";
    $haslo = $_POST['haslo'] ?? "";

    if($login === 'admin' && $haslo === 'admin1'){
        $_SESSION['zalogowany'] = 'admin';
        header('location: pulpit.php');
        exit(); 
    }

    $_SESSION['error'] = "Błędne dane logowania";
    header('location: zaloguj.php');
    exit();
}