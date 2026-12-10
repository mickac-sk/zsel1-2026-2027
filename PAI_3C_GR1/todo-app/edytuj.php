<?php
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id = $_GET['id'];
    $nazwa_zadania = $_POST['nazwa-zadania'] ?? "";

    require_once 'dbconfig.php';
    $sql = "UPDATE zadania SET nazwa_zadania='$nazwa_zadania' WHERE id=$id";

    if(mysqli_query($conn, $sql)){
        mysqli_close($conn);
        header('Location: index.php?success=edycja');
        exit();
    }else{
        mysqli_close($conn);
        header('Location: index.php?error=blad-zapytania');
        exit();
    }
}
if($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])){
    $id = $_GET['id'] ?? "";
        // czy id nie jest puste
        if(empty($id)){
            header('Location: index.php?error=brak-zadania');
            exit();
        }
        // sprawdzamy, czy id jest liczbą is_numeric() => is_int()
        if(!is_numeric($id) || !is_int(intval($id))){
            header('Location: index.php?error=blad-id');
            exit();
        }
        require_once 'dbconfig.php';
        $select_sql = "SELECT * FROM zadania WHERE id=$id LIMIT 1";

        $rezultat = mysqli_query($conn, $select_sql);

        if(mysqli_num_rows($rezultat) != 1){
            mysqli_close($conn);
            header('Location: index.php?error=brak-zadania');
            exit();
        }

        $zadanie = mysqli_fetch_assoc($rezultat);
        mysqli_close($conn);
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Edytuj zadanie</title>
</head>
<body>
<main class="container mt-4">
    <form action="edytuj.php?id=<?= $id ?>" method="post">
        <div class="form-group mb-3">
            <label for="nazwa-zadania">Nazwa zadania:</label>
            <input type="text" name="nazwa-zadania" id="nazwa-zadania" class="form-control" value="<?= $zadanie['nazwa_zadania'] ?>">
        </div>
        <button type="submit" class="btn btn-primary">Zapisz</button>
    </form>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>