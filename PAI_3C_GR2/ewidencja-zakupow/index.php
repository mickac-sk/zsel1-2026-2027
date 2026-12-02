<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>
    <?php if(isset($_GET['error'])): ?>
        <?php if($_GET['error'] == 'empty-document-number'): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                Numer dokumentu nie może byc pusty.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
    <?php endif; ?>
    <main class="container">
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
            <div class="mb-3">
                <label for="counterparty" class="form-label">Kontrahent</label>
                <input type="text" name="counterparty" id="counterparty" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">Dodaj dokument</button>
        </form>
    </main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>