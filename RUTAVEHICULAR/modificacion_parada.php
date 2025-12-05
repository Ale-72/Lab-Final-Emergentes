<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modificar Parada</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <center>
        <form action="modificacion_parada2.php" method="POST">
            <h2>MODIFICAR PARADA</h2><br>
            ID PARADA:<input type="number" name="idparada" required><br>
            PUNTO DE PARADA:<input type="text" name="puntoparada" size="50" required><br>
            DESCRIPCIÓN:<br><textarea name="descripcion" rows="4" cols="50"></textarea><br>
            <input type="submit" value="Modificar">
            <br><br>
            <a href="index.php">Volver al Menú</a>
        </form>
    </center>
</body>

</html>