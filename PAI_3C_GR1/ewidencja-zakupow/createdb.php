<?php
require_once 'dbconfig.php';

$sql_query = "CREATE DATABASE IF NOT EXISTS ".DBNAME;

$conn = mysqli_connect(SERVER, DBUSER, DBPWD);
if(!$conn){
    die("Błąd połączenia ".mysqli_connect_error());
}

$fileanc = fopen(LOG_DIR."logs.txt", "a");

if(mysqli_query($conn, $sql_query)){
    fwrite($fileanc, add_log("Pomyślnie utworzono bazę danych o nazwie ".DBNAME));
}else{
    fwrite($fileanc, add_log("Błąd poczas tworzenia bazy danych o nazwie ".DBNAME, false));
}

fclose($fileanc);
mysqli_close($conn);