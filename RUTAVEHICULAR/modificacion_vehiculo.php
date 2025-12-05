<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modificar Vehículo</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <center>
        <form action="modificacion_vehiculo2.php" method="POST">
            <h2>MODIFICAR VEHÍCULO</h2><br>
            ID VEHÍCULO:<input type="number" name="idvehiculo" required><br>
            PLACA:<input type="text" name="placa" required><br>
            COLOR:<input type="text" name="color" required><br>
            MODELO:<input type="text" name="modelo" size="40" required><br>
            TIPO:<select name="tipo" required>
                <option value="">Seleccione...</option>
                <option value="Bus">Bus</option>
                <option value="Micro">Micro</option>
                <option value="Taxi">Taxi</option>
                <option value="Camioneta">Camioneta</option>
            </select><br>
            <input type="submit" value="Modificar">
            <br><br>
            <a href="index.php">Volver al Menú</a>
        </form>
    </center>
</body>

</html>