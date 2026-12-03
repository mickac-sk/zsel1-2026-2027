<?php
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    require_once('config.php');
    // walidacja
    $document_no = $_POST['document_no'] ?? "";
    if(empty($document_no)){
        header("location: index.php?error=empty-document-number");
        exit();
    }

    $document_info = $_POST['document_desc'] ?? "";

    $issue_date = $_POST['issue_date'] ?? "";
    $receive_date = $_POST['receive_date'] ?? "";
    $due_date = $_POST['due_date'] ?? "";

    if(empty($issue_date) || empty($receive_date) || empty($due_date)){
        header("location: index.php?error=empty-dates");
        exit();
    }

    $counterparty = $_POST['counterparty'] ?? "";
    if(empty($counterparty)){
        header("location: index.php?error=empty-counterparty");
        exit();
    }

    $amount = $_POST['amount'] ?? 0;

    // Połączenie z bazą danych
    $conn = mysqli_connect(SERVER, DBUSER, DBPWD, DBNAME);
    // Połączenie z plikiem logów
    $fileanc = fopen(LOG_FILE, "a");

    $sql_query = "INSERT INTO dokumenty (document_number, info, issue_date, receive_date, due_date, counterparty, amount) VALUES ('$document_no', '$document_info', '$issue_date', '$receive_date', '$due_date', '$counterparty', $amount)";

    if(!$conn){
        $error = "Błąd połączenia z bazą danych: ".mysqli_connect_error();
        fwrite($fileanc, getLogLine($error));
        die($error);
    }
    fwrite($fileanc, getLogLine("Poprawnie nawiązano połączenie z bazą danych.", false));

    if(mysqli_query($conn, $sql_query)){
        fwrite($fileanc, getLogLine("Poprawnie wykonano zapytanie: ".$sql_query, false));
        // Zamknięcie połączeń
        fclose($fileanc);
        mysqli_close($conn);
        header("location: index.php?success=".$document_no);
        exit();
    }
    else{
        fwrite($fileanc, getLogLine("Błąd podczas wykonywania zapytania: ".$sql_query.": ".mysqli_error($conn)));
        // Zamknięcie połączeń
        fclose($fileanc);
        mysqli_close($conn);
        header("location: index.php?error=insert-error");
        exit();
    }
}
echo "TODO: przekierowywanie do index.php", "<br>";