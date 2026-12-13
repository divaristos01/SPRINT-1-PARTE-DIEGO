<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MODIFICACION</title>
</head>
<body>
    <form action="../index.php?controlador=CPersonajes&metodo=modificarPers" enctype="multipart/form-data" method="post">
        <input type="hidden" name="idPers" value="<?php echo $_GET['idPers']; ?>">
        <input type="text" name="nombre" placeholder="nombre">
        <input type="file" name="sprite" placeholder="sprite(acaba en .png)">
        <input type="submit">
    </form>
</body>
</html>
