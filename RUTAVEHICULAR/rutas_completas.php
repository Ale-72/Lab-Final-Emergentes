<?php
include("conecte.php");
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rutas Completas</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <center>
        <h1>RUTAS COMPLETAS</h1>
        <h3>Seguimiento de Rutas Vehiculares</h3>

        <table border="2" cellpadding="5">
            <tr>
                <td><strong>ID</strong></td>
                <td><strong>CHOFER</strong></td>
                <td><strong>VEHÍCULO</strong></td>
                <td><strong>TIPO</strong></td>
                <td><strong>FECHA</strong></td>
                <td><strong>HORA</strong></td>
                <td><strong>PARADA</strong></td>
            </tr>
            <?php
            $sql = "SELECT r.idrecorrido, c.nombrecompleto, v.placa, v.tipo, r.fecha, r.hora, p.puntoparada 
                    FROM recorrido r
                    INNER JOIN chofer c ON r.idchofer = c.idchofer
                    INNER JOIN vehiculo v ON r.idvehiculo = v.idvehiculo
                    INNER JOIN parada p ON r.idparada = p.idparada
                    ORDER BY r.fecha DESC, r.hora DESC";
            $result = mysqli_query($conexion, $sql);
            while ($row = mysqli_fetch_array($result)) {
                $fecha = date("d-m-Y", strtotime($row[4]));
                $hora = date("H:i", strtotime($row[5]));
            ?>
                <tr>
                    <td><?php echo $row[0]; ?></td>
                    <td><?php echo $row[1]; ?></td>
                    <td><?php echo $row[2]; ?></td>
                    <td><?php echo $row[3]; ?></td>
                    <td><?php echo $fecha; ?></td>
                    <td><?php echo $hora; ?></td>
                    <td><?php echo $row[6]; ?></td>
                </tr>
            <?php
            }
            ?>
        </table>

        <br>
        <h3>Estadísticas del Sistema</h3>
        <table border="2" cellpadding="5">
            <tr>
                <td><strong>Total de Choferes:</strong></td>
                <td>
                    <?php
                    $sql = "SELECT COUNT(*) as total FROM chofer";
                    $result = mysqli_query($conexion, $sql);
                    $row = mysqli_fetch_array($result);
                    echo $row['total'];
                    ?>
                </td>
            </tr>
            <tr>
                <td><strong>Total de Vehículos:</strong></td>
                <td>
                    <?php
                    $sql = "SELECT COUNT(*) as total FROM vehiculo";
                    $result = mysqli_query($conexion, $sql);
                    $row = mysqli_fetch_array($result);
                    echo $row['total'];
                    ?>
                </td>
            </tr>
            <tr>
                <td><strong>Total de Paradas:</strong></td>
                <td>
                    <?php
                    $sql = "SELECT COUNT(*) as total FROM parada";
                    $result = mysqli_query($conexion, $sql);
                    $row = mysqli_fetch_array($result);
                    echo $row['total'];
                    ?>
                </td>
            </tr>
            <tr>
                <td><strong>Total de Recorridos:</strong></td>
                <td>
                    <?php
                    $sql = "SELECT COUNT(*) as total FROM recorrido";
                    $result = mysqli_query($conexion, $sql);
                    $row = mysqli_fetch_array($result);
                    echo $row['total'];
                    ?>
                </td>
            </tr>
        </table>

        <br>
        <a href="index.php"><strong>Volver al Menú Principal</strong></a>
    </center>
</body>

</html>