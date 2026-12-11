<?php
require_once "seguridad.php";
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: admin_login.php");
    exit();
}

verificar_post_csrf("admin_login.php");

$identificacion = trim($_POST["identificacion"]);
$contrasena = trim($_POST["contrasena"]);

if (empty($identificacion) || empty($contrasena)) {
    header("Location: admin_login.php?error=Debes completar todos los campos");
    exit();
}

$sql = $conexion->prepare("SELECT identificacion, contrasena, nombre, primer_apellido, tipo_usuario FROM usuarios WHERE identificacion = ?");
$sql->bind_param("s", $identificacion);
$sql->execute();
$resultado = $sql->get_result();

if ($resultado->num_rows === 1) {
    $usuario = $resultado->fetch_assoc();

    if ($usuario["tipo_usuario"] !== "admin") {
        header("Location: admin_login.php?error=Este acceso es solo para administradores");
        exit();
    }

    if (password_verify($contrasena, $usuario["contrasena"])) {
        iniciar_sesion_usuario($usuario);

        header("Location: admin_dashboard.php");
        exit();
    } else {
        header("Location: admin_login.php?error=Contraseña incorrecta");
        exit();
    }
}

header("Location: admin_login.php?error=La identificación no existe");
exit();
?>