<?php
include("conecte.php");

try {
    $ida = $_POST['ida'];

    $el = "DELETE FROM agendacion WHERE idagendacion='" . $ida . "'";

    mysqli_query($conexion, $el);

    echo "<script src='scripts.js'></script>";
    if (mysqli_affected_rows($conexion) > 0) {
        echo "<script>mostrarExito('Agendación eliminada exitosamente', 'index.php');</script>";
    } else {
        echo "<script>mostrarAdvertencia('No se encontró ninguna agendación con ese ID', 'eliminacion_agendacion.php');</script>";
    }
} catch (mysqli_sql_exception $e) {
    $error = addslashes($e->getMessage());
    echo "<script src='scripts.js'></script>";
    echo "<script>mostrarError('Error al eliminar agendación:\\n\\n" . $error . "', 'eliminacion_agendacion.php');</script>";
}
