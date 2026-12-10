<?php
if($_SERVER['REQUEST_METHOD'] === 'GET'){
    $id = $_GET['id'] ?? "";

    if(empty($id)){
        header('Location: index.php?error=empty-document-number');
        exit();
    }
    if(!is_numeric($id)){
        header('Location: index.php?error=empty-document-number');
        exit();
    }

    require_once 'config.php';

    $conn = mysqli_connect(SERVER, DBUSER, DBPWD, DBNAME);

    if(!$conn){
        die("Błąd połączenia z bazą danych");
    }

    $select_sql = "SELECT * FROM dokumenty WHERE id=$id LIMIT 1";

    $rezultat = mysqli_query($conn, $select_sql);

    if(mysqli_num_rows($rezultat) != 1){
        mysqli_close($conn);
        header('Location: index.php?error=empty-document-number');
        exit();
    }
}