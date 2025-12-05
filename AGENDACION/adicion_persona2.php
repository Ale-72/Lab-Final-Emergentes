<?php
include("conecte.php");

try {
    $idpers = $_POST['idpers'];
    $nom = $_POST['nom'];
    $pat = $_POST['pat'];
    $mat = $_POST['mat'];
    $fechanac = $_POST['fechanac'];

    $re = "INSERT INTO persona(idpersona, nombre, paterno, materno, fechanacimiento) VALUES ('" . $idpers . "','" . $nom . "','" . $pat . "','" . $mat . "','" . $fechanac . "')";

    mysqli_query($conexion, $re);

    echo "<script src='scripts.js'></script>";
    echo "<script>mostrarExito('Persona agregada exitosamente', 'index.php');</script>";
} catch (mysqli_sql_exception $e) {
    // Capturar excepción SQL
    $error = addslashes($e->getMessage());
    echo "<script src='scripts.js'></script>";
    echo "<script>mostrarError('Error al agregar persona:\\n\\n" . $error . "', 'adicion_persona.php');</script>";
}
