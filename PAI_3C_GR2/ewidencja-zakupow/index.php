<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Document</title>
</head>
<body class="mt-3">
    <main class="container">
        <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Pomyślnie dodano nowy dokument numerze <?= $_GET['success'] ?>.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if(isset($_GET['error'])): ?>
            <?php if($_GET['error'] == 'empty-document-number'): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Numer dokumentu nie może byc pusty.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if($_GET['error'] == 'empty-dates'): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Daty nie mogą być puste.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if($_GET['error'] == 'empty-counterparty'): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Kontrahent nie może być pusty.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if($_GET['error'] == 'insert-error'): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Błąd podczas dodawania rekordu do bazy danych.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        <form action="add-document.php" method="post">
            <div class="mb-3">
                <label for="document_no" class="form-label">Numer dokumentu</label>
                <input type="text" name="document_no" id="document_no" class="form-control">
            </div>
            <div class="mb-3">
                <label for="document_desc" class="form-label">Opis dokumentu</label>
                <textarea name="document_desc" id="document_desc" class="form-control"></textarea>
            </div>
            <div class="row mb-3">
                <div class="col-4">
                    <label for="issue_date" class="form-label">Data wystawienia</label>
                    <input type="date" name="issue_date" id="issue_date" class="form-control">
                </div>
                <div class="col-4">
                    <label for="receive_date" class="form-label">Data otrzymania</label>
                    <input type="date" name="receive_date" id="receive_date" class="form-control">
                </div>
                <div class="col-4">
                    <label for="due_date" class="form-label">Termin płatności</label>
                    <input type="date" name="due_date" id="due_date" class="form-control">
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-8">
                    <label for="counterparty" class="form-label">Kontrahent</label>
                    <input type="text" name="counterparty" id="counterparty" class="form-control">
                </div>
                <div class="col-4">
                    <label for="amount" class="form-label">Kwota</label>
                    <input type="number" step="0.01" name="amount" id="amount" class="form-control">
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Dodaj dokument</button>
        </form>

        <?php
            require_once 'config.php';
            $conn = mysqli_connect(SERVER, DBUSER, DBPWD, DBNAME);
            if(!$conn){
                die("Błąd połączenia z bazą danych: ".mysqli_connect_error());
            }
            $select_sql = "SELECT * FROM dokumenty";
            $rezultat = mysqli_query($conn, $select_sql);
        ?>
        <?php if(mysqli_num_rows($rezultat) > 0): ?>
        <table class="table">
            <thead>
                <th>Numer dokumentu</th>
                <th>Opis dokumentu</th>
                <th>Data wystawienia</th>
                <th>Data otrzymania</th>
                <th>Termin płatności</th>
                <th>Kontrahent</th>
                <th>Kwota</th>
                <th></th>
            </thead>
            <tbody>
                <?php while($wiersz = mysqli_fetch_assoc($rezultat)): ?>
                    <tr>
                        <td><?= $wiersz['document_number'] ?></td>
                        <td><?= $wiersz['info'] ?></td>
                        <td><?= $wiersz['issue_date'] ?></td>
                        <td><?= $wiersz['receive_date'] ?></td>
                        <td><?= $wiersz['due_date'] ?></td>
                        <td><?= $wiersz['counterparty'] ?></td>
                        <td><?= $wiersz['amount'] ?></td>
                        <td>
                            <a href="usun-dokument.php?id=<?= $wiersz['id'] ?>">Usuń</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>