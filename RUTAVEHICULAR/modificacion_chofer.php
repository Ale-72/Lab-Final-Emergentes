<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modificar Chofer</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <center>
        <form action="modificacion_chofer2.php" method="POST">
            <h2>MODIFICAR CHOFER</h2><br>
            ID CHOFER:<input type="number" name="idchofer" required><br>
            NOMBRE COMPLETO:<input type="text" name="nombrecompleto" size="50" required><br>
            <input type="submit" value="Modificar">
            <br><br>
            <a href="index.php">Volver al Menú</a>
        </form>
    </center>
</body>

</html>