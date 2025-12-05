<?php
include("conecte.php");

try {
    $idrecorrido = $_POST['idrecorrido'];

    $sql = "DELETE FROM recorrido WHERE idrecorrido='" . $idrecorrido . "'";
    mysqli_query($conexion, $sql);

    echo "<script src='scripts.js'></script>";
    if (mysqli_affected_rows($conexion) > 0) {
        echo "<script>mostrarExito('Recorrido eliminado exitosamente', 'index.php');</script>";
    } else {
        echo "<script>mostrarAdvertencia('No se encontró ningún recorrido con ese ID', 'eliminacion_recorrido.php');</script>";
    }
} catch (mysqli_sql_exception $e) {
    $error = addslashes($e->getMessage());
    echo "<script src='scripts.js'></script>";
    echo "<script>mostrarError('Error al eliminar recorrido:\\n\\n" . $error . "', 'eliminacion_recorrido.php');</script>";
}
