<?php
include("conecte.php");

try {
    $idvehiculo = $_POST['idvehiculo'];
    $placa = $_POST['placa'];
    $color = $_POST['color'];
    $modelo = $_POST['modelo'];
    $tipo = $_POST['tipo'];

    $sql = "INSERT INTO vehiculo(idvehiculo, placa, color, modelo, tipo) VALUES ('" . $idvehiculo . "','" . $placa . "','" . $color . "','" . $modelo . "','" . $tipo . "')";
    mysqli_query($conexion, $sql);

    echo "<

script src='scripts.js'></script>";
    echo "<script>mostrarExito('Vehículo agregado exitosamente', 'index.php');</script>";
} catch (mysqli_sql_exception $e) {
    $error = addslashes($e->getMessage());
    echo "<script src='scripts.js'></script>";
    echo "<script>mostrarError('Error al agregar vehículo:\\n\\n" . $error . "', 'adicion_vehiculo.php');</script>";
}
