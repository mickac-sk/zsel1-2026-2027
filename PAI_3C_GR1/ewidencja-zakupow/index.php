<?php
require_once 'createdb.php';

function show_error() : void{
    if(isset($_GET['error'])){
        if($_GET['error'] === 'no-document-number'){
            echo "<p>Dokument musi mieć numer.</p>";
        }
        if($_GET['error'] === 'empty-date'){
            echo "<p>Dokument musi mieć daty.</p>";
        }
    }
}

$conn = mysqli_connect(SERVER, DBUSER, DBPWD, DBNAME);

if(!$conn){
    die("Błąd połączenia z bazą danych: ".mysqli_connect_error());
}

$sql_query = "SELECT * FROM documents";

?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ewidencja dokumentów</title>
</head>
<body>
    <?php show_error(); ?>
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
            <label for="issue_date">Data wystawienia</label>
            <input type="date" name="issue_date" id="issue_date">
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
    <br><hr><br>
    <table border="1">
        <tr>
            <th>Id</th>
            <th>Nr dokumentu</th>
            <th>Opis</th>
            <th>Data wystawienia</th>
            <th>Data otrzymania</th>
            <th>Tremin płatności</th>
            <th>Kontrahent</th>
            <th>Kwota</th>
        </tr>
        <?php
            $result = mysqli_query($conn, $sql_query);
            if(mysqli_num_rows($result) > 0){
                while($row = mysqli_fetch_assoc($result)){
                    echo "<tr>";
                        echo "<td>".$row['id']."</td>";
                        echo "<td>".$row['document_number']."</td>";
                        echo "<td>".$row['document_info']."</td>";
                        echo "<td>".$row['issue_date']."</td>";
                        echo "<td>".$row['receive_date']."</td>";
                        echo "<td>".$row['due_date']."</td>";
                        echo "<td>".$row['counterparty']."</td>";
                        echo "<td>".$row['amount']."</td>";
                    echo "</tr>";
                }
            }

            mysqli_close($conn);
        ?>
    </table>

    <?php
        $conn = mysqli_connect(SERVER, DBUSER, DBPWD, DBNAME);

        if(!$conn){
            die("Błąd połączenia z bazą danych: ".mysqli_connect_error());
        }

        $sql_query = "SELECT SUM(amount) AS suma FROM documents";

        $result = mysqli_query($conn, $sql_query);

        echo "<pre>";
            var_dump($result);
        echo "</pre>";

        $row = mysqli_fetch_assoc($result);
        echo "<pre>";
            var_dump($row["suma"]);
        echo "</pre>";

        mysqli_close($conn);
    ?>
</body>
</html>