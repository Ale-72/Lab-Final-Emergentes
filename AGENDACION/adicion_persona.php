<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Adicionar Persona</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <center>
        <form action="adicion_persona2.php" method="post">
            <h2>ADICIONAR PERSONA</h2><br>
            ID PERSONA:<input type="number" name="idpers" required><br>
            NOMBRE:<input type="text" name="nom" required><br>
            APELLIDO PATERNO:<input type="text" name="pat" required><br>
            APELLIDO MATERNO:<input type="text" name="mat" required><br>
            FECHA DE NACIMIENTO:<input type="date" name="fechanac" required><br>
            <input type="submit" value="Adicionar">
            <br><br>
            <a href="index.php">Volver al Menú</a>
        </form>
    </center>
</body>

</html>