<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logowanie</title>
</head>
<body>
<?php
    if(isset($_SESSION['error'])){
        echo $_SESSION['error'];
        unset($_SESSION['error']);
    }
?>
<form action="loguj.php" method="post">
    <div>
        <label for="login">Login:</label>
        <input type="text" name="login" id="login">
    </div>
    <div>
        <label for="haslo">Hasło:</label>
        <input type="password" name="haslo" id="haslo">
    </div>
    <br>
    <div>
        <button type="submit">Zaloguj</button>
    </div>
</form>
    
</body>
</html>