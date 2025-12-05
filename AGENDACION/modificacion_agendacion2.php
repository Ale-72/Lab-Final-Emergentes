<?PHP
include("conecte.php");

try {
    $ida = $_POST['ida'];
    $fech = $_POST['fech'];
    $hor = $_POST['hor'];
    $activ = $_POST['activ'];
    $compl = isset($_POST['compl']) ? 1 : 0;

    $m = "UPDATE agendacion SET fecha ='" . $fech . "',hora='" . $hor . "',actividad='" . $activ . "',completado='" . $compl . "' WHERE idagendacion ='" . $ida . "'";

    mysqli_query($conexion, $m);

    echo "<script src='scripts.js'></script>";
    if (mysqli_affected_rows($conexion) > 0) {
        echo "<script>mostrarExito('Agendación modificada exitosamente', 'index.php');</script>";
    } else {
        echo "<script>mostrarAdvertencia('No se encontró ninguna agendación con ese ID', 'modificacion_agendacion.php');</script>";
    }
} catch (mysqli_sql_exception $e) {
    $error = addslashes($e->getMessage());
    echo "<script src='scripts.js'></script>";
    echo "<script>mostrarError('Error al modificar agendación:\\n\\n" . $error . "', 'modificacion_agendacion.php');</script>";
}
