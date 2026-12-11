<?php
require_once "seguridad.php";
require_once "conexion.php";

if (!isset($_SESSION["identificacion"]) || ($_SESSION["tipo_usuario"] ?? "") !== "admin") {
    header("Location: admin_login.php?error=Debes iniciar sesión como administrador");
    exit();
}

verificar_post_csrf("admin_candidatos.php");

$id = trim($_POST["id"] ?? "");
$estado = $_POST["estado"] ?? "";

$mensajes = [
    "Aceptado"   => "Felicidades, tu perfil fue aceptado para continuar en el proceso de selección.",
    "Descartado" => "Tu perfil fue revisado, pero en esta ocasión no continúas en el proceso de selección.",
];

if ($id === "" || !isset($mensajes[$estado])) {
    header("Location: admin_candidatos.php?error=Datos no válidos");
    exit();
}

$sql = $conexion->prepare("UPDATE usuarios SET estado_candidato = ?, mensaje_candidato = ? WHERE identificacion = ? AND tipo_usuario = 'candidato'");
$sql->bind_param("sss", $estado, $mensajes[$estado], $id);

if ($sql->execute()) {
    header("Location: admin_candidatos.php?success=Estado del candidato actualizado correctamente");
} else {
    header("Location: admin_candidatos.php?error=No se pudo actualizar el estado");
}
exit();
