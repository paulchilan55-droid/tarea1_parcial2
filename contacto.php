<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Formulario de contacto</h1>
    <p>Ingrese la información requerida</p>
    <form action="recibir_post.php" method="post">
        <label >Nombre:</label><br>
        <input type="text" name="nombre"><br><br>

        <label >Correo:</label><br>
        <input type="email" name="correo"><br><br>

        <button type="submit">Enviar</button>
    </form>
    <br><br>

 <a href="index.php">Regresar</a>


</body>
</html>