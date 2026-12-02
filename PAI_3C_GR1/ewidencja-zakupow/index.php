<?php
require_once 'createdb.php';

?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ewidencja dokumentów</title>
</head>
<body>
    <form action="./adddocumenttodb.php" method="post">
        <div>
            <label for="document_no">Nr dokumentu</label>
            <input type="text" id="document_no" name="document_no">
        </div>
        <div>
            <label for="document_desc">Opis dokumentu</label>
            <textarea name="document_desc" id="document_desc"></textarea>
        </div>
        <div>
            <label for="isse_date">Data wystawienia</label>
            <input type="date" name="isse_date" id="isse_date">
        </div>
        <div>
            <label for="recive_date">Data otrzymania</label>
            <input type="date" name="recive_date" id="recive_date">
        </div>
        <div>
            <label for="due_date">Termin płatności</label>
            <input type="date" name="due_date" id="due_date">
        </div>
        <div>
            <label for="counterparty">Kontrahent</label>
            <input type="text" name="counterparty" id="counterparty">
        </div>
        <div>
            <label for="amount">Kwota</label>
            <input type="number" step="0.01" name="amount" id="amount">
        </div>

        <button type="submit" name="add-document">Dodaj</button>
    </form>
</body>
</html>