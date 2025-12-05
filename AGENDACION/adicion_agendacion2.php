<?php
include("conecte.php");

try {
    $idag = $_POST['idag'];
    $fech = $_POST['fech'];
    $hor = $_POST['hor'];
    $activ = $_POST['activ'];
    $compl = isset($_POST['compl']) ? 1 : 0;

    // Preparar consulta
    $re = "INSERT INTO agendacion(idagendacion, fecha, hora, actividad, completado) VALUES ('" . $idag . "','" . $fech . "','" . $hor . "','" . $activ . "','" . $compl . "')";

    // Ejecutar consulta
    mysqli_query($conexion, $re);

    // Si llegamos aquí, fue exitoso
    echo "<script src='scripts.js'></script>";
    echo "<script>mostrarExito('Agendación agregada exitosamente', 'index.php');</script>";
} catch (mysqli_sql_exception $e) {
    // Capturar excepción SQL
    $error = addslashes($e->getMessage());
    echo "<script src='scripts.js'></script>";
    echo "<script>mostrarError('Error al agregar agendación:\\n\\n" . $error . "', 'adicion_agendacion.php');</script>";
}
