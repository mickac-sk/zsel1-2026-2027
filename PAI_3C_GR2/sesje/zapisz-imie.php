<?php
// zapisz-imie.php
session_start();

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    $_SESSION['error'] = "Bad request method";
    header('location: imie.php');
    exit();
}

if(isset($_POST['wyczysc'])){
    unset($_SESSION['imie']);
    header('location: imie.php');
    exit();
}

if(!isset($_POST['imie']) || empty($_POST['imie'])){
    $_SESSION['error'] = "Imię nie może być puste";
    header('location: imie.php');
    exit();
}

$_SESSION['imie'] = $_POST['imie'];
header('location: imie.php');
exit();