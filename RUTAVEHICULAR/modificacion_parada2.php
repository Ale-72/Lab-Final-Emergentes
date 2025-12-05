<?php
include("conecte.php");

try {
    $idparada = $_POST['idparada'];
    $puntoparada = $_POST['puntoparada'];
    $descripcion = $_POST['descripcion'];

    $sql = "UPDATE parada SET puntoparada='" . $puntoparada . "', descripcion='" . $descripcion . "' WHERE idparada='" . $idparada . "'";
    mysqli_query($conexion, $sql);

    echo "<script src='scripts.js'></script>";
    if (mysqli_affected_rows($conexion) > 0) {
        echo "<script>mostrarExito('Parada modificada exitosamente', 'index.php');</script>";
    } else {
        echo "<script>mostrarAdvertencia('No se encontró ninguna parada con ese ID', 'modificacion_parada.php');</script>";
    }
} catch (mysqli_sql_exception $e) {
    $error = addslashes($e->getMessage());
    echo "<script src='scripts.js'></script>";
    echo "<script>mostrarError('Error al modificar parada:\\n\\n" . $error . "', 'modificacion_parada.php');</script>";
}
