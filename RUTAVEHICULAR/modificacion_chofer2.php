<?php
include("conecte.php");

try {
    $idchofer = $_POST['idchofer'];
    $nombrecompleto = $_POST['nombrecompleto'];

    $sql = "UPDATE chofer SET nombrecompleto='" . $nombrecompleto . "' WHERE idchofer='" . $idchofer . "'";
    mysqli_query($conexion, $sql);

    echo "<script src='scripts.js'></script>";
    if (mysqli_affected_rows($conexion) > 0) {
        echo "<script>mostrarExito('Chofer modificado exitosamente', 'index.php');</script>";
    } else {
        echo "<script>mostrarAdvertencia('No se encontró ningún chofer con ese ID', 'modificacion_chofer.php');</script>";
    }
} catch (mysqli_sql_exception $e) {
    $error = addslashes($e->getMessage());
    echo "<script src='scripts.js'></script>";
    echo "<script>mostrarError('Error al modificar chofer:\\n\\n" . $error . "', 'modificacion_chofer.php');</script>";
}
