<?php
$usuario = $_GET["usuario"]??"NO DEFINIDO";
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio</title>
</head>
<body>
    <h1>Datos recibidos con get</h1>
    <p>usuario recibido:   <strong><?= $usuario ?></strong> </p>
    <a href="index.php">Regresar</a>



</body>
</html>