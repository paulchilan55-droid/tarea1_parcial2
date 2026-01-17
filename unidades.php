<?php
$unidades=$_GET["unidades"]??"NO DEFINIDAS";


?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=3, initial-scale=1.0">
    <title>Unidades</title>
</head>
<body>
    <h1>Unidades Recibidas con get</h1>
    <p>Unidades recibidas: <strong><?= $unidades ?></strong></p>

    <a href="index.php">Regresar</a>
</body>
</html>