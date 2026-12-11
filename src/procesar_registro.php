<?php
require_once "seguridad.php";
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    verificar_post_csrf("registro.php");
    $identificacion = trim($_POST["identificacion"]);
    $contrasena = trim($_POST["contrasena"]);
    $nombre = trim($_POST["nombre"]);
    $primer_apellido = trim($_POST["primer_apellido"]);
    $segundo_apellido = trim($_POST["segundo_apellido"]);
    $correo = trim($_POST["correo"]);
    $telefono = trim($_POST["telefono"]);

    if (
        empty($identificacion) || empty($contrasena) || empty($nombre) ||
        empty($primer_apellido) || empty($segundo_apellido) ||
        empty($correo) || empty($telefono)
    ) {
        header("Location: registro.php?error=Todos los campos son obligatorios");
        exit();
    }

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        header("Location: registro.php?error=El correo electrónico no es válido");
        exit();
    }

    $consulta = $conexion->prepare("SELECT identificacion, correo FROM usuarios WHERE identificacion = ? OR correo = ?");
    $consulta->bind_param("ss", $identificacion, $correo);
    $consulta->execute();
    $resultado = $consulta->get_result();

    if ($resultado->num_rows > 0) {
        header("Location: registro.php?error=La identificación o el correo ya están registrados");
        exit();
    }

    $contrasena_segura = password_hash($contrasena, PASSWORD_DEFAULT);

    $insertar = $conexion->prepare("INSERT INTO usuarios (identificacion, contrasena, nombre, primer_apellido, segundo_apellido, correo, telefono) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $insertar->bind_param(
        "sssssss",
        $identificacion,
        $contrasena_segura,
        $nombre,
        $primer_apellido,
        $segundo_apellido,
        $correo,
        $telefono
    );

    if ($insertar->execute()) {
        header("Location: registro.php?success=Usuario registrado correctamente");
        exit();
    } else {
        header("Location: registro.php?error=Ocurrió un error al registrar el usuario");
        exit();
    }
} else {
    header("Location: registro.php");
    exit();
}
?>