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

mysqli_select_db($conn, DBNAME);

$table_sql_query = "CREATE TABLE IF NOT EXISTS documents(id INT PRIMARY KEY AUTO_INCREMENT, document_number VARCHAR(32) NOT NULL, document_info VARCHAR(255), issue_date DATE NOT NULL DEFAULT NOW(), receive_date DATE NOT NULL DEFAULT NOW(), due_date DATE NOT NULL DEFAULT NOW(), counterparty VARCHAR(255) NOT NULL, amount DECIMAL(6,2) NOT NULL DEFAULT 0)";

if(mysqli_query($conn, $table_sql_query)){
    fwrite($fileanc, add_log("Pomyślnie utworzono tabele o nazwie documents"));
}else{
    fwrite($fileanc, add_log("Błąd poczas tworzenia tabeli o nazwie documents", false));
}


fclose($fileanc);
mysqli_close($conn);