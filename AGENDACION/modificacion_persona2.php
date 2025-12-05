<?PHP
include("conecte.php");

try {
    $idp = $_POST['idp'];
    $nom = $_POST['nom'];
    $pat = $_POST['pat'];
    $mat = $_POST['mat'];
    $fechanac = $_POST['fechanac'];

    $m = "UPDATE persona SET nombre ='" . $nom . "',paterno='" . $pat . "',materno='" . $mat . "',fechanacimiento='" . $fechanac . "' WHERE idpersona ='" . $idp . "'";

    mysqli_query($conexion, $m);

    echo "<script src='scripts.js'></script>";
    if (mysqli_affected_rows($conexion) > 0) {
        echo "<script>mostrarExito('Persona modificada exitosamente', 'index.php');</script>";
    } else {
        echo "<script>mostrarAdvertencia('No se encontró ninguna persona con ese ID', 'modificacion_persona.php');</script>";
    }
} catch (mysqli_sql_exception $e) {
    $error = addslashes($e->getMessage());
    echo "<script src='scripts.js'></script>";
    echo "<script>mostrarError('Error al modificar persona:\\n\\n" . $error . "', 'modificacion_persona.php');</script>";
}
