<?php
include("conecte.php");
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reporte de Agendaciones</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <center>
        <h2>REPORTE DE AGENDACIONES</h2>
        <table border="2" cellpadding="5">
            <tr>
                <td><strong>ID</strong></td>
                <td><strong>FECHA</strong></td>
                <td><strong>HORA</strong></td>
                <td><strong>ACTIVIDAD</strong></td>
                <td><strong>COMPLETADO</strong></td>
            </tr>
            <?php
            $ls = "select *from agendacion ORDER BY fecha, hora";
            $ls = mysqli_query($conexion, $ls);
            while ($r = mysqli_fetch_array($ls)) {
                // Convertir fecha de YYYY-MM-DD a DD-MM-YYYY
                $fecha = date("d-m-Y", strtotime($r[1]));
                // Convertir hora de HH:MM:SS a HH:MM
                $hora = date("H:i", strtotime($r[2]));
            ?>
                <tr>
                    <td><?php echo $r[0]; ?></td>
                    <td><?php echo $fecha; ?></td>
                    <td><?php echo $hora; ?></td>
                    <td><?php echo $r[3]; ?></td>
                    <td><?php echo $r[4] == 1 ? "SÍ" : "NO"; ?></td>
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