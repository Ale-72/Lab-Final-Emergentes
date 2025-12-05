<?php
include("conecte.php");
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modificar Recorrido</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <center>
        <form action="modificacion_recorrido2.php" method="POST">
            <h2>MODIFICAR RECORRIDO</h2><br>
            ID RECORRIDO:<input type="number" name="idrecorrido" required><br>

            CHOFER:<select name="idchofer" required>
                <?php
                $sql = "SELECT idchofer, nombrecompleto FROM chofer ORDER BY nombrecompleto";
                $result = mysqli_query($conexion, $sql);
                while ($row = mysqli_fetch_array($result)) {
                    echo "<option value='" . $row[0] . "'>" . $row[1] . "</option>";
                }
                ?>
            </select><br>

            VEHÍCULO:<select name="idvehiculo" required>
                <?php
                $sql = "SELECT idvehiculo, placa, tipo FROM vehiculo ORDER BY placa";
                $result = mysqli_query($conexion, $sql);
                while ($row = mysqli_fetch_array($result)) {
                    echo "<option value='" . $row[0] . "'>" . $row[1] . " (" . $row[2] . ")</option>";
                }
                ?>
            </select><br>

            FECHA:<input type="date" name="fecha" required><br>
            HORA:<input type="time" name="hora" required><br>

            PARADA:<select name="idparada" required>
                <?php
                $sql = "SELECT idparada, puntoparada FROM parada ORDER BY puntoparada";
                $result = mysqli_query($conexion, $sql);
                while ($row = mysqli_fetch_array($result)) {
                    echo "<option value='" . $row[0] . "'>" . $row[1] . "</option>";
                }
                ?>
            </select><br>

            <input type="submit" value="Modificar">
            <br><br>
            <a href="index.php">Volver al Menú</a>
        </form>
    </center>
</body>

</html>