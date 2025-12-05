<?php
// codigo para la conexion a la base de datos
$host = "localhost"; // Nombre del host
$usuario = "root";  // Usuario de la base de datos
$contraseña = "";  // Contraseña de la base de datos
$basedatos = "bdrutavehicular"; // Nombre de la base de datos

// Intentar conexión con manejo de errores
$conexion = mysqli_connect($host, $usuario, $contraseña, $basedatos);

// Verificar si hubo error en la conexión
if (!$conexion) {
    echo "<script>
        alert('Error de Conexión a la Base de Datos: " . addslashes(mysqli_connect_error()) . "');
        window.location.href = 'index.php';
    </script>";
    exit;
}

// Configurar charset
mysqli_set_charset($conexion, "utf8");
//fin del codigo
