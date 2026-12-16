<?php
session_start();
if(!isset($_SESSION['zalogowany'])){
    $_SESSION['error'] = "Brak dostępu";
    header('location: zaloguj.php');
    exit();
}
?>

<h1>Witaj, <?= $_SESSION['zalogowany'] ?></h1>
<p><a href="wyloguj.php">Wyloguj</a></p>