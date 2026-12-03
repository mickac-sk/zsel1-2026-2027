<?php
if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add-document'])){
    require_once 'dbconfig.php';
    // nr dokumentu
    $document_no = $_POST['document_no'] ?? "";
    if(empty($document_no)){
        header("location: index.php?error=no-document-number");
        exit();
    }

    // document_desc -> może być pusty
    $document_desc = $_POST['document_desc'] ?? "";

    $issue_date = $_POST['issue_date'] ?? "";
    $recive_date = $_POST['recive_date'] ?? "";
    $due_date = $_POST['due_date'] ?? "";

    if(empty($issue_date) || empty($recive_date) || empty($due_date)){
        header('Location: index.php?error=empty-date');
        exit();
    }

    $counterparty = $_POST['counterparty'] ?? "";

    $amount = $_POST['amount'] ?? 0;

    $insert_sql_query = "INSERT INTO documents (document_number, document_info, issue_date, receive_date, due_date, counterparty, amount) VALUES ('$document_no', '$document_desc', '$issue_date', '$recive_date', '$due_date', '$counterparty', $amount)";

    $conn = mysqli_connect(SERVER, DBUSER, DBPWD, DBNAME);

    if(!$conn){
        die("Błąd połączenia z bazą danych: ".mysqli_connect_error());
    }

    if(mysqli_query($conn, $insert_sql_query)){
        header('location: index.php?success='.$document_no);
        exit();
    }else{
        header('location: index.php?error=db-insert-error');
        exit();
    }
}

header('location: index.php');
exit();