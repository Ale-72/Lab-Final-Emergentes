<?php
include("conecte.php");

try {
    $idvehiculo = $_POST['idvehiculo'];
    $placa = $_POST['placa'];
    $color = $_POST['color'];
    $modelo = $_POST['modelo'];
    $tipo = $_POST['tipo'];

    $sql = "UPDATE vehiculo SET placa='" . $placa . "', color='" . $color . "', modelo='" . $modelo . "', tipo='" . $tipo . "' WHERE idvehiculo='" . $idvehiculo . "'";
    mysqli_query($conexion, $sql);

    echo "<script src='scripts.js'></script>";
    if (mysqli_affected_rows($conexion) > 0) {
        echo "<script>mostrarExito('Vehículo modificado exitosamente', 'index.php');</script>";
    } else {
        echo "<script>mostrarAdvertencia('No se encontró ningún vehículo con ese ID', 'modificacion_vehiculo.php');</script>";
    }
} catch (mysqli_sql_exception $e) {
    $error = addslashes($e->getMessage());
    echo "<script src='scripts.js'></script>";
    echo "<script>mostrarError('Error al modificar vehículo:\\n\\n" . $error . "', 'modificacion_vehiculo.php');</script>";
}
