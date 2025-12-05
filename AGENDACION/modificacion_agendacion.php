<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modificar Agendación</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <center>
        <form action="modificacion_agendacion2.php" method="POST">
            <h2>MODIFICAR AGENDACIÓN</h2><br>
            ID AGENDACIÓN:<input type="number" name="ida" required><br>
            FECHA:<input type="date" name="fech" required><br>
            HORA:<input type="time" name="hor" required><br>
            ACTIVIDAD:<input type="text" name="activ" size="50" required><br>
            COMPLETADO:<input type="checkbox" name="compl" value="1"><br>
            <input type="submit" value="Modificar">
            <br><br>
            <a href="index.php">Volver al Menú</a>
        </form>
    </center>
</body>

</html>