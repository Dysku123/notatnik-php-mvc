<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notatnik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-5">
        <h3>Edycja notatki</h3>
        <form action="" method="post">
             <div class="mb-3">
                <label class="form-label">Tytuł notatki</label>
                <input name="tytul" class="form-control" value="<?php echo $note['title']?>">
            </div>
            
            <div class="mb-3">
                <label class="form-label">Treść notatki</label> <textarea name="tresc" class="form-control" rows="5"><?php echo $note['content']?></textarea>
            </div>

            <button type="submit" class="btn btn-warning">Zapisz zmiany</button>
            <a href="/" class="btn btn-secondary">Anuluj</a>
        </form>
    </div>
</body>
</html>

