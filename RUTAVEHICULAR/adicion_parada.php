<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Adicionar Parada</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <center>
        <form action="adicion_parada2.php" method="post">
            <h2>ADICIONAR PARADA</h2><br>
            ID PARADA:<input type="number" name="idparada" required><br>
            PUNTO DE PARADA:<input type="text" name="puntoparada" size="50" required><br>
            DESCRIPCIÓN:<br><textarea name="descripcion" rows="4" cols="50"></textarea><br>
            <input type="submit" value="Adicionar">
            <br><br>
            <a href="index.php">Volver al Menú</a>
        </form>
    </center>
</body>

</html>