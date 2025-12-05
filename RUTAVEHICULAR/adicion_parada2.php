<?php
include("conecte.php");

try {
    $idparada = $_POST['idparada'];
    $puntoparada = $_POST['puntoparada'];
    $descripcion = $_POST['descripcion'];

    $sql = "INSERT INTO parada(idparada, puntoparada, descripcion) VALUES ('" . $idparada . "','" . $puntoparada . "','" . $descripcion . "')";
    mysqli_query($conexion, $sql);

    echo "<script src='scripts.js'></script>";
    echo "<script>mostrarExito('Parada agregada exitosamente', 'index.php');</script>";
} catch (mysqli_sql_exception $e) {
    $error = addslashes($e->getMessage());
    echo "<script src='scripts.js'></script>";
    echo "<script>mostrarError('Error al agregar parada:\\n\\n" . $error . "', 'adicion_parada.php');</script>";
}
