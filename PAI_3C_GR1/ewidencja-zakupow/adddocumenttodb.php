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

    $insert_sql_query = "INSERT INTO"
}

echo "TODO: przekierowanie na stronę główną"; 
// Walidcja
// Dodanie do DB

// ZAMKNIĘCIE POŁĄCZENIA