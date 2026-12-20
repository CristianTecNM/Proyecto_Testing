<?php
// Configuración de la base de datos
$host = "localhost";
$usuario = "root";       // Cambiar si tu usuario es diferente
$contrasena = "";        // Cambiar si tiene contraseña
$base_de_datos = "barberia";

// Crear conexión
$conexion = new mysqli($host, $usuario, $contrasena, $base_de_datos);

// Verificar conexión
if ($conexion->connect_error) {
    die(json_encode([
        "status" => "error",
        "mensaje" => "Conexión fallida: " . $conexion->connect_error
    ]));
}

// Configurar charset a utf8 para evitar problemas de caracteres
$conexion->set_charset("utf8");
?>
