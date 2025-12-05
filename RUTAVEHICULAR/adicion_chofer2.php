<?php
include("conecte.php");

try {
    $idchofer = $_POST['idchofer'];
    $nombrecompleto = $_POST['nombrecompleto'];

    $sql = "INSERT INTO chofer(idchofer, nombrecompleto) VALUES ('" . $idchofer . "','" . $nombrecompleto . "')";

    mysqli_query($conexion, $sql);

    echo "<script src='scripts.js'></script>";
    echo "<script>mostrarExito('Chofer agregado exitosamente', 'index.php');</script>";
} catch (mysqli_sql_exception $e) {
    $error = addslashes($e->getMessage());
    echo "<script src='scripts.js'></script>";
    echo "<script>mostrarError('Error al agregar chofer:\\n\\n" . $error . "', 'adicion_chofer.php');</script>";
}
