<?php
require_once "seguridad.php";
require_once "conexion.php";

if (!isset($_SESSION["identificacion"]) || ($_SESSION["tipo_usuario"] ?? "") !== "admin") {
    header("Location: admin_login.php?error=Debes iniciar sesión como administrador");
    exit();
}

// Solo por POST y con token CSRF: un enlace o una imagen no pueden borrar usuarios.
verificar_post_csrf("admin_usuarios.php");

$id = trim($_POST["id"] ?? "");

if ($id === "") {
    header("Location: admin_usuarios.php?error=Usuario no encontrado");
    exit();
}

if ($id === $_SESSION["identificacion"]) {
    header("Location: admin_usuarios.php?error=No puedes eliminar tu propio usuario administrador");
    exit();
}

$sql = $conexion->prepare("DELETE FROM usuarios WHERE identificacion = ?");
$sql->bind_param("s", $id);

if ($sql->execute() && $sql->affected_rows === 1) {
    header("Location: admin_usuarios.php?success=Usuario eliminado correctamente");
} else {
    header("Location: admin_usuarios.php?error=No se pudo eliminar el usuario");
}
exit();
