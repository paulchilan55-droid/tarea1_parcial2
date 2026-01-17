<?php

$nombre = $_POST["nombre"]??"NO DEFINIDO";
$correo = $_POST["correo"]??"NO DEFINIDO";


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Datos recibidos con POST</h1>

    <p><strong>Nombre:</strong><?= $nombre ?></p>
    <p><strong>Correo:</strong><?= $correo ?></p>
    
    <a href="index.php">Regresar</a>
</body>
</html>