<?php
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id = $_GET['id'] ?? "";
    $zgoda = $_POST['usunBtn'] ?? "";

    if($zgoda === 'ANULUJ' || empty($zgoda)){
        header('Location: index.php');
        exit();
    }else{
        require_once 'config.php';

        $conn = mysqli_connect(SERVER, DBUSER, DBPWD, DBNAME);

        if(!$conn){
            die("Błąd połącznia z bazą danych: ".mysqli_connect_error());
        }

        $usun_sql = "DELETE FROM dokumenty WHERE id=$id";

        if(mysqli_query($conn, $usun_sql)){
            mysqli_close($conn);
            header('Location: index.php?success=usunieto');
            exit();
        }
        else{
            mysqli_close($conn);
            header('Location: index.php?error=blad-zapytania');
            exit();
        }
    }
}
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

    $dokument = mysqli_fetch_assoc($rezultat);
    mysqli_close($conn);
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Usuwanie dokumentu</title>
</head>
<body>
<main class="mt-4 container">
    <h2><?= $dokument['document_number'] ?></h2>
    <p>Opis dokumentu: <?= $dokument['info'] ?></p>
    <h4>Kwota dokumentu: <?= $dokument['amount'] ?> zł</h4>

    <form action="usun-dokument.php?id=<?= $dokument['id'] ?>" method="POST">
        <div class="form-group mt-3">
            <button type="submit" name="usunBtn" value="TAK" class="btn btn-primary">Usuń dokument</button>
            <button type="submit" name="usunBtn" value="ANULUJ" class="btn btn-secondary">Anuluj</button>
        </div>
    </form>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>