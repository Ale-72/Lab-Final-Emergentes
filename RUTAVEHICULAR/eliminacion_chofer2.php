<?php
include("conecte.php");

try {
    $idchofer = $_POST['idchofer'];

    $sql = "DELETE FROM chofer WHERE idchofer='" . $idchofer . "'";
    mysqli_query($conexion, $sql);

    echo "<script src='scripts.js'></script>";
    if (mysqli_affected_rows($conexion) > 0) {
        echo "<script>mostrarExito('Chofer eliminado exitosamente', 'index.php');</script>";
    } else {
        echo "<script>mostrarAdvertencia('No se encontró ningún chofer con ese ID', 'eliminacion_chofer.php');</script>";
    }
} catch (mysqli_sql_exception $e) {
    $error = addslashes($e->getMessage());
    echo "<script src='scripts.js'></script>";
    echo "<script>mostrarError('Error al eliminar chofer:\\n\\n" . $error . "', 'eliminacion_chofer.php');</script>";
}
