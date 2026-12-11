<?php
// Configuración por variables de entorno, con valores por defecto para XAMPP/MAMP local.
$host       = getenv("DB_HOST") ?: "localhost";
$usuario    = getenv("DB_USER") ?: "root";
$contrasena = getenv("DB_PASS") ?: "";
$base_datos = getenv("DB_NAME") ?: "jobscr";

mysqli_report(MYSQLI_REPORT_OFF);
$conexion = new mysqli($host, $usuario, $contrasena, $base_datos);

if ($conexion->connect_error) {
    error_log("JobsCR - error de conexión: " . $conexion->connect_error);
    http_response_code(500);
    die("No fue posible conectar con la base de datos.");
}

$conexion->set_charset("utf8mb4");
