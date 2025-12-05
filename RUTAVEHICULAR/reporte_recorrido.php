<?php
include("conecte.php");
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reporte de Recorridos</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <center>
        <h2>REPORTE DE RECORRIDOS</h2>
        <table border="2" cellpadding="5">
            <tr>
                <td><strong>ID</strong></td>
                <td><strong>CHOFER</strong></td>
                <td><strong>VEHÍCULO</strong></td>
                <td><strong>FECHA</strong></td>
                <td><strong>HORA</strong></td>
                <td><strong>PARADA</strong></td>
            </tr>
            <?php
            $sql = "SELECT r.idrecorrido, c.nombrecompleto, v.placa, r.fecha, r.hora, p.puntoparada 
                    FROM recorrido r
                    INNER JOIN chofer c ON r.idchofer = c.idchofer
                    INNER JOIN vehiculo v ON r.idvehiculo = v.idvehiculo
                    INNER JOIN parada p ON r.idparada = p.idparada
                    ORDER BY r.fecha DESC, r.hora DESC";
            $result = mysqli_query($conexion, $sql);
            while ($row = mysqli_fetch_array($result)) {
                // Convertir fecha a DD-MM-YYYY
                $fecha = date("d-m-Y", strtotime($row[3]));
                // Convertir hora a HH:MM
                $hora = date("H:i", strtotime($row[4]));
            ?>
                <tr>
                    <td><?php echo $row[0]; ?></td>
                    <td><?php echo $row[1]; ?></td>
                    <td><?php echo $row[2]; ?></td>
                    <td><?php echo $fecha; ?></td>
                    <td><?php echo $hora; ?></td>
                    <td><?php echo $row[5]; ?></td>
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