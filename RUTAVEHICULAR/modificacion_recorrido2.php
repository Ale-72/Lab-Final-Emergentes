<?php
include("conecte.php");

try {
    $idrecorrido = $_POST['idrecorrido'];
    $idchofer = $_POST['idchofer'];
    $idvehiculo = $_POST['idvehiculo'];
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];
    $idparada = $_POST['idparada'];

    $sql = "UPDATE recorrido SET idchofer='" . $idchofer . "', idvehiculo='" . $idvehiculo . "', fecha='" . $fecha . "', hora='" . $hora . "', idparada='" . $idparada . "' WHERE idrecorrido='" . $idrecorrido . "'";
    mysqli_query($conexion, $sql);

    echo "<script src='scripts.js'></script>";
    if (mysqli_affected_rows($conexion) > 0) {
        echo "<script>mostrarExito('Recorrido modificado exitosamente', 'index.php');</script>";
    } else {
        echo "<script>mostrarAdvertencia('No se encontró ningún recorrido con ese ID', 'modificacion_recorrido.php');</script>";
    }
} catch (mysqli_sql_exception $e) {
    $error = addslashes($e->getMessage());
    echo "<script src='scripts.js'></script>";
    echo "<script>mostrarError('Error al modificar recorrido:\\n\\n" . $error . "', 'modificacion_recorrido.php');</script>";
}
