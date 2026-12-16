<?php
// imie.php
session_start();
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Imię</title>
</head>
<body>
    <?php
        if(isset($_SESSION['error'])){
            echo $_SESSION['error'];
            unset($_SESSION['error']);
        }
    ?>
    <form action="zapisz-imie.php" method="post">
        <div>
            <label for="imie">Imię:</label>
            <input type="text" name="imie" id="imie">
        </div>
        <br>
        <button type="submit" name="zapisz">Zapisz</button>
        <button type="submit" name="wyczysc">Wyczyść</button>
    </form>

    <h1>Imię: <?= $_SESSION['imie'] ?? "brak imienia"?></h1>
</body>
</html>