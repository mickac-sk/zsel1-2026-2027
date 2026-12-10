<?php
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $nazwa_zadania = $_POST['nazwa-zadania'] ?? "";

        if(empty($nazwa_zadania)){
            header('Location: index.php?error=pusta-nazwa-zadania');
            exit();
        }

        if(strlen($nazwa_zadania) < 3 || strlen($nazwa_zadania) > 30){
            header('Location: index.php?error=bledna-dlugosc-zadania');
            exit();
        }

        require_once 'dbconfig.php';

        $insert_sql = "INSERT INTO zadania (nazwa_zadania) VALUES ('$nazwa_zadania')";

        if(mysqli_query($conn, $insert_sql)){
            mysqli_close($conn);
            header('Location: index.php?success=ok');
            exit();
        }else{
            mysqli_close($conn);
            header('Location: index.php?error=blad-zapytania');
            echo mysqli_error($conn);
            // exit();
        }
    }

    if($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['zmien-status'])){
        $id = $_GET['zmien-status'] ?? "";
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
        // czy, jest takie id w bazie
        require_once 'dbconfig.php';
        $sql = "SELECT * FROM zadania WHERE id=$id LIMIT 1";

        $rezultat = mysqli_query($conn, $sql);
        if(mysqli_num_rows($rezultat) != 1){
            header('Location: index.php?error=brak-zadania');
            exit();
        }

        // jeżeli istnieje to zmieniamy status
        $zmienStatus_sql = "UPDATE zadania SET wykonane = !wykonane WHERE id=$id";

        if(mysqli_query($conn, $zmienStatus_sql)){
            mysqli_close($conn);
            header('Location: index.php?success=zmieniono-status');
            exit();
        }else{
            mysqli_close($conn);
            header('Location: index.php?error=blad-zapytania');
            exit();
        }
    }
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>todo APP</title>
</head>
<body>
    <div class="container mt-4">
        <form action="index.php" method="post" class="row g-3 align-items-center">
            <div class="col-auto">
                <label for="nazwa-zadania" class="col-form-label">Nazwa zadania:</label>
            </div>
            <div class="col-auto">
                <input type="text" name="nazwa-zadania" id="nazwa-zadania" class="form-control">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Dodaj zadanie</button>
            </div>
        </form>
        <?php 
            require_once 'dbconfig.php';
            $select_sql = "SELECT * FROM zadania";

            $rezultat = mysqli_query($conn, $select_sql);
            if(mysqli_num_rows($rezultat) < 1){
                echo "Brak danych";
            }
        ?>
        <table class="table">
            <?php
                if(mysqli_num_rows($rezultat) > 0){
                    echo "<thead>";
                    echo "<tr>";
                    echo "<th>";
                        echo "Id";
                    echo "</th>";
                    echo "<th>";
                        echo "Nazwa zadnia";
                    echo "</th>";
                    echo "<th>";
                        echo "Czy wykonane";
                    echo "</th>";
                    echo "<th></th>";
                    echo "</tr>";
                    echo "</thead>";

                    echo "<tbody>";
                    while($wiersz = mysqli_fetch_assoc($rezultat)){
                        echo "<tr>";
                        echo "<td>".$wiersz['id']."</td>";
                        echo "<td>".$wiersz['nazwa_zadania']."</td>";
                        if($wiersz['wykonane']){
                            echo "<td>TAK</td>";
                        }else{
                            echo "<td>NIE</td>";
                        }
                        echo "<td><a href='index.php?zmien-status=".$wiersz['id']."'>Zmień status</a></td>";
                        echo "<td><a href='edytuj.php?id=".$wiersz['id']."'>Edytuj</a></td>";
                        echo "</tr>";
                    }
                    echo "</tbody>";
                }
            ?>
        </table>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>