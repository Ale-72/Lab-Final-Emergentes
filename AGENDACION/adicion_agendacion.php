<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Adicionar Agendación</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <center>
        <form action="adicion_agendacion2.php" method="post">
            <h2>ADICIONAR AGENDACIÓN</h2><br>
            ID AGENDACIÓN:<input type="number" name="idag" required><br>
            FECHA:<input type="date" name="fech" required><br>
            HORA:<input type="time" name="hor" required><br>
            ACTIVIDAD:<input type="text" name="activ" size="50" required><br>
            COMPLETADO:<input type="checkbox" name="compl" value="1"><br>
            <input type="submit" value="Adicionar">
            <br><br>
            <a href="index.php">Volver al Menú</a>
        </form>
    </center>
</body>

</html>