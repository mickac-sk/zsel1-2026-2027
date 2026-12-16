<?php
session_start();

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    $_SESSION['error'] = "Błędny sposób przesłania formularza";
    header('location: index.php');
    exit();
}

if(isset($_POST['btn']) && $_POST['btn'] === "clear"){
    unset($_SESSION['imie']);
    header('location: index.php');
    exit();
}

if(isset($_POST['btn']) && $_POST['btn'] === "send"){
    if(!isset($_POST['imie']) || empty($_POST['imie'])){
        $_SESSION['error'] = "Imię nie może byc puste.";
        header('location: index.php');
        exit();
    }

    if(strlen($_POST['imie']) < 2 || strlen($_POST['imie']) > 8){
        $_SESSION['error'] = "Imię musi miec co najmniej 3 znaki i najwięcej 7";
        header('location: index.php');
        exit();
    }

    $_SESSION['imie'] = $_POST['imie'];
    header('location: index.php');
    exit();
}