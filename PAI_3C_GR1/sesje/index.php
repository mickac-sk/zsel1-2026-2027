<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formularz</title>
</head>
<body>
    <?php
        if(isset($_SESSION['error'])){
            echo $_SESSION['error'];
            unset($_SESSION['error']);
        }
    ?>
    <form action="walidacja.php" method="post">
        <div>
            <label for="imie">Imię:</label>
            <input type="text" name="imie" id="imie">
        </div>
        <br>
        <div>
            <button type="submit" name="btn" value="send">Wyślij</button>
            <button type="submit" name="btn" value="clear">Wyczyść</button>
        </div>
    </form>

    <h1>Imię: <?= $_SESSION['imie'] ?? "brak imienia" ?></h1>
</body>
</html>