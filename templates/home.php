<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notatnik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <h1 class="text-center mt-4">Notatki</h1>
        <div class="row mt-5">
            <div class="col-md-4">
                <form action="" method="post">
                    <div class="mb-3">
                        <label class="form-label">Tytuł notatki</label>
                        <input name="tytul" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Treść notatki</label>.
                        <textarea name = "tresc" class="form-control" rows="5"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Wyslij</button>
                </form>
            </div>
            <div class="col-md-8">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tytuł</th>
                            <th>Treść</th>
                            <th>Akcje</th> 
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($notatki as $id =>$notatka): ?>
                        <tr>
                            <td><?PHP echo $id+1; ?> </td>
                            <td><?PHP echo $notatka['title']; ?></td>
                            <td><?php echo $notatka['content'] ?> </td>
                            <td><a href="/?action=delete&id=<?php echo $notatka['id']; ?> " class="btn btn-outline-danger btn-sm">Usuń</a>
                            <a href="/?action=edit&id=<?php echo $notatka['id']; ?>" class="btn btn-outline-warning btn-sm">Edytuj</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
     
        
</div>
</body>
</html>