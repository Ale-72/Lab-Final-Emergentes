<?php
include("conecte.php");

try {
    $idp = $_POST['idp'];
    $el = "DELETE FROM persona WHERE idpersona='" . $idp . "'";
    mysqli_query($conexion, $el);
    echo "<script src='scripts.js'></script>";
    if (mysqli_affected_rows($conexion) > 0) {
        echo "<script>mostrarExito('Persona eliminada exitosamente', 'index.php');</script>";
    } else {
        echo "<script>mostrarAdvertencia('No se encontró ninguna persona con ese ID', 'eliminacion_persona.php');</script>";
    }
} catch (mysqli_sql_exception $e) {
    $error = addslashes($e->getMessage());
    echo "<script src='scripts.js'></script>";
    echo "<script>mostrarError('Error al eliminar persona:\\n\\n" . $error . "', 'eliminacion_persona.php');</script>";
}
