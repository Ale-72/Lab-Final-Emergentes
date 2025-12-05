<?php
include("conecte.php");
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reporte de Paradas</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <center>
        <h2>REPORTE DE PARADAS</h2>
        <table border="2" cellpadding="5">
            <tr>
                <td><strong>ID</strong></td>
                <td><strong>PUNTO DE PARADA</strong></td>
                <td><strong>DESCRIPCIÓN</strong></td>
            </tr>
            <?php
            $sql = "SELECT * FROM parada ORDER BY idparada";
            $result = mysqli_query($conexion, $sql);
            while ($row = mysqli_fetch_array($result)) {
            ?>
                <tr>
                    <td><?php echo $row[0]; ?></td>
                    <td><?php echo $row[1]; ?></td>
                    <td><?php echo $row[2]; ?></td>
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