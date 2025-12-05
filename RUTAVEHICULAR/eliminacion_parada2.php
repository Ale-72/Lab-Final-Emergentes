<?php
include("conecte.php");

try {
    $idparada = $_POST['idparada'];

    $sql = "DELETE FROM parada WHERE idparada='" . $idparada . "'";
    mysqli_query($conexion, $sql);

    echo "<script src='scripts.js'></script>";
    if (mysqli_affected_rows($conexion) > 0) {
        echo "<script>mostrarExito('Parada eliminada exitosamente', 'index.php');</script>";
    } else {
        echo "<script>mostrarAdvertencia('No se encontró ninguna parada con ese ID', 'eliminacion_parada.php');</script>";
    }
} catch (mysqli_sql_exception $e) {
    $error = addslashes($e->getMessage());
    echo "<script src='scripts.js'></script>";
    echo "<script>mostrarError('Error al eliminar parada:\\n\\n" . $error . "', 'eliminacion_parada.php');</script>";
}
