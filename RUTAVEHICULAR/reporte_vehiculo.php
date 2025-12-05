<?php
include("conecte.php");
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reporte de Vehículos</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <center>
        <h2>REPORTE DE VEHÍCULOS</h2>
        <table border="2" cellpadding="5">
            <tr>
                <td><strong>ID</strong></td>
                <td><strong>PLACA</strong></td>
                <td><strong>COLOR</strong></td>
                <td><strong>MODELO</strong></td>
                <td><strong>TIPO</strong></td>
            </tr>
            <?php
            $sql = "SELECT * FROM vehiculo ORDER BY idvehiculo";
            $result = mysqli_query($conexion, $sql);
            while ($row = mysqli_fetch_array($result)) {
            ?>
                <tr>
                    <td><?php echo $row[0]; ?></td>
                    <td><?php echo $row[1]; ?></td>
                    <td><?php echo $row[2]; ?></td>
                    <td><?php echo $row[3]; ?></td>
                    <td><?php echo $row[4]; ?></td>
                </tr>
            <?php
            }
            ?>
        </table>
        <br>
        <a href="index.php">Volver al Menú</a>
    </center>
</body>

</html>