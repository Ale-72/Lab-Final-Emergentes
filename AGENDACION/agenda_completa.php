<?php
include("conecte.php");
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Agenda Completa</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <center>
        <h1>AGENDA COMPLETA</h1>
        <h3>Agendaciones Ordenadas por Fecha y Hora</h3>
        <table border="2" cellpadding="5">
            <tr>
                <td><strong>ID</strong></td>
                <td><strong>FECHA</strong></td>
                <td><strong>HORA</strong></td>
                <td><strong>ACTIVIDAD</strong></td>
                <td><strong>ESTADO</strong></td>
            </tr>
            <?php
            $ls = "select *from agendacion ORDER BY fecha, hora";
            $ls = mysqli_query($conexion, $ls);
            while ($r = mysqli_fetch_array($ls)) {
                // Convertir fecha de YYYY-MM-DD a DD-MM-YYYY
                $fecha = date("d-m-Y", strtotime($r[1]));
                // Convertir hora de HH:MM:SS a HH:MM
                $hora = date("H:i", strtotime($r[2]));
                $clase = $r[4] == 1 ? "completado" : "pendiente";
                $estado = $r[4] == 1 ? "COMPLETADO" : "PENDIENTE";
            ?>
                <tr class="<?php echo $clase; ?>">
                    <td><?php echo $r[0]; ?></td>
                    <td><?php echo $fecha; ?></td>
                    <td><?php echo $hora; ?></td>
                    <td><?php echo $r[3]; ?></td>
                    <td><strong><?php echo $estado; ?></strong></td>
                </tr>
            <?php
            }
            ?>

        </table>
        <br>
        <h3>Resumen</h3>
        <table border="2" cellpadding="5">
            <tr>
                <td><strong>Total de Personas Registradas:</strong></td>
                <td>
                    <?php
                    $cp = "SELECT COUNT(*) as total FROM persona";
                    $cp = mysqli_query($conexion, $cp);
                    $rp = mysqli_fetch_array($cp);
                    echo $rp['total'];
                    ?>
                </td>
            </tr>
            <tr>
                <td><strong>Total de Agendaciones:</strong></td>
                <td>
                    <?php
                    $ca = "SELECT COUNT(*) as total FROM agendacion";
                    $ca = mysqli_query($conexion, $ca);
                    $ra = mysqli_fetch_array($ca);
                    echo $ra['total'];
                    ?>
                </td>
            </tr>
            <tr>
                <td><strong>Agendaciones Completadas:</strong></td>
                <td>
                    <?php
                    $cc = "SELECT COUNT(*) as total FROM agendacion WHERE completado=1";
                    $cc = mysqli_query($conexion, $cc);
                    $rc = mysqli_fetch_array($cc);
                    echo $rc['total'];
                    ?>
                </td>
            </tr>
            <tr>
                <td><strong>Agendaciones Pendientes:</strong></td>
                <td>
                    <?php
                    $cpe = "SELECT COUNT(*) as total FROM agendacion WHERE completado=0";
                    $cpe = mysqli_query($conexion, $cpe);
                    $rpe = mysqli_fetch_array($cpe);
                    echo $rpe['total'];
                    ?>
                </td>
            </tr>
        </table>
        <br>
        <a href="index.php"><strong>Volver al Menú Principal</strong></a>
    </center>
</body>

</html>