<?php
if($_SERVER['REQUEST_METHOD'] === 'GET'){
    $id = $_GET['id'] ?? "";

    if(empty($id)){
        echo "ID nie może być puste.";
        exit();
    }
    if(!is_numeric($id)){
        echo "ID musi być liczbą.";
        exit();
    }

    require_once 'config.php';

    $conn = mysqli_connect(SERVER, DBUSER, DBPWD, DBNAME);

    if(!$conn){
        die("Błąd połączenia z bazą danych");
    }

    $select_sql = "SELECT * FROM dokumenty WHERE id=$id LIMIT 1";
}