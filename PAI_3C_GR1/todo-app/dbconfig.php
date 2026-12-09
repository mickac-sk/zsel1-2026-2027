<?php
define('SERVER', 'localhost');
define('USER', 'root');
define('PASSWORD', '');
define('DATABASE', 'todo_app_gr1');

$conn = mysqli_connect(SERVER, USER, PASSWORD, DATABASE);

if(!$conn){
    die("Błąd połączenia: ".mysqli_connect_error());
}