<?php
include("conecte.php");

try {
    $idrecorrido = $_POST['idrecorrido'];
    $idchofer = $_POST['idchofer'];
    $idvehiculo = $_POST['idvehiculo'];
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];
    $idparada = $_POST['idparada'];

    $sql = "INSERT INTO recorrido(idrecorrido, idchofer, idvehiculo, fecha, hora, idparada) VALUES ('" . $idrecorrido . "','" . $idchofer . "','" . $idvehiculo . "','" . $fecha . "','" . $hora . "','" . $idparada . "')";
    mysqli_query($conexion, $sql);

    echo "<script src='scripts.js'></script>";
    echo "<script>mostrarExito('Recorrido agregado exitosamente', 'index.php');</script>";
} catch (mysqli_sql_exception $e) {
    $error = addslashes($e->getMessage());
    echo "<script src='scripts.js'></script>";
    echo "<script>mostrarError('Error al agregar recorrido:\\n\\n" . $error . "', 'adicion_recorrido.php');</script>";
}
