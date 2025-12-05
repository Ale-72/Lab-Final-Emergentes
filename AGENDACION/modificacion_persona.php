<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modificar Persona</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <center>
        <form action="modificacion_persona2.php" method="POST">
            <h2>MODIFICAR REGISTRO DE PERSONA</h2><br>
            ID PERSONA:<input type="number" name="idp" required><br>
            NOMBRE:<input type="text" name="nom" required><br>
            PATERNO:<input type="text" name="pat" required><br>
            MATERNO:<input type="text" name="mat" required><br>
            FECHA DE NACIMIENTO:<input type="date" name="fechanac" required><br>
            <input type="submit" value="Modificar">
            <br><br>
            <a href="index.php">Volver al Menú</a>
        </form>
    </center>
</body>

</html>