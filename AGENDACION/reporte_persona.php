<?php
include("conecte.php");
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reporte de Personas</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <center>
        <h2>REPORTE DE PERSONAS</h2>
        <table border="2" cellpadding="5">
            <tr>
                <td><strong>ID</strong></td>
                <td><strong>NOMBRE</strong></td>
                <td><strong>PATERNO</strong></td>
                <td><strong>MATERNO</strong></td>
                <td><strong>FECHA NACIMIENTO</strong></td>
            </tr>
            <?php
            $ls = "select *from persona";
            $ls = mysqli_query($conexion, $ls);
            while ($r = mysqli_fetch_array($ls)) {
                // Convertir fecha de YYYY-MM-DD a DD-MM-YYYY
                $fecha = date("d-m-Y", strtotime($r[4]));
            ?>
                <tr>
                    <td><?php echo $r[0]; ?></td>
                    <td><?php echo $r[1]; ?></td>
                    <td><?php echo $r[2]; ?></td>
                    <td><?php echo $r[3]; ?></td>
                    <td><?php echo $fecha; ?></td>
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