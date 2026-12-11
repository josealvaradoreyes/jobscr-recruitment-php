<?php
require_once "seguridad.php";
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    verificar_post_csrf("login.php");
    $identificacion = trim($_POST["identificacion"]);
    $contrasena = trim($_POST["contrasena"]);

    if (empty($identificacion) || empty($contrasena)) {
        header("Location: login.php?error=Debes completar todos los campos");
        exit();
    }

    $consulta = $conexion->prepare("SELECT identificacion, contrasena, nombre, primer_apellido, tipo_usuario FROM usuarios WHERE identificacion = ?");
    $consulta->bind_param("s", $identificacion);
    $consulta->execute();
    $resultado = $consulta->get_result();

    if ($resultado->num_rows === 1) {
        $usuario = $resultado->fetch_assoc();

        if (password_verify($contrasena, $usuario["contrasena"])) {
            iniciar_sesion_usuario($usuario);

            header("Location: reclutamiento.php");
            exit();
        } else {
            header("Location: login.php?error=Contraseña incorrecta");
            exit();
        }
    } else {
        header("Location: login.php?error=La identificación no está registrada");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?>