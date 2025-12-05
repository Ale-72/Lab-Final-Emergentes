<?php
include("conecte.php");

try {
    $idvehiculo = $_POST['idvehiculo'];

    $sql = "DELETE FROM vehiculo WHERE idvehiculo='" . $idvehiculo . "'";
    mysqli_query($conexion, $sql);

    echo "<script src='scripts.js'></script>";
    if (mysqli_affected_rows($conexion) > 0) {
        echo "<script>mostrarExito('Vehículo eliminado exitosamente', 'index.php');</script>";
    } else {
        echo "<script>mostrarAdvertencia('No se encontró ningún vehículo con ese ID', 'eliminacion_vehiculo.php');</script>";
    }
} catch (mysqli_sql_exception $e) {
    $error = addslashes($e->getMessage());
    echo "<script src='scripts.js'></script>";
    echo "<script>mostrarError('Error al eliminar vehículo:\\n\\n" . $error . "', 'eliminacion_vehiculo.php');</script>";
}
