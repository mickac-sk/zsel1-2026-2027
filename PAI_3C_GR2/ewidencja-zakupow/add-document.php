<?php
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    // walidacja
    $document_no = $_POST['document_no'] ?? "";
    if(empty($document_no)){
        header("location: index.php?error=empty-document-number");
        exit();
    }

    echo $document_no;
}
echo "TODO: przekierowywanie do index.php", "<br>";