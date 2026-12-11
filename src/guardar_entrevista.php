<?php
require_once "seguridad.php";
require_once "conexion.php";

if (!isset($_SESSION["identificacion"]) || !isset($_SESSION["tipo_usuario"]) || $_SESSION["tipo_usuario"] !== "admin") {
    header("Location: admin_login.php?error=Debes iniciar sesión como administrador");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: admin_entrevistas.php");
    exit();
}

verificar_post_csrf("admin_entrevistas.php");

$identificacion_usuario = trim($_POST["identificacion_usuario"]);
$fecha_entrevista = trim($_POST["fecha_entrevista"]);
$hora_entrevista = trim($_POST["hora_entrevista"]);
$modalidad = trim($_POST["modalidad"]);
$observaciones = trim($_POST["observaciones"]);

if (empty($identificacion_usuario) || empty($fecha_entrevista) || empty($hora_entrevista) || empty($modalidad)) {
    header("Location: admin_entrevistas.php?error=Debes completar los campos obligatorios de la entrevista");
    exit();
}

$verificar = $conexion->prepare("SELECT estado_candidato FROM usuarios WHERE identificacion = ? AND tipo_usuario = 'candidato'");
$verificar->bind_param("s", $identificacion_usuario);
$verificar->execute();
$resVerificar = $verificar->get_result();

if ($resVerificar->num_rows !== 1) {
    header("Location: admin_entrevistas.php?error=El candidato no existe");
    exit();
}

$fila = $resVerificar->fetch_assoc();

if ($fila["estado_candidato"] !== "Aceptado") {
    header("Location: admin_entrevistas.php?error=Solo se pueden generar entrevistas para candidatos aceptados");
    exit();
}

$sql = $conexion->prepare("
    INSERT INTO entrevistas (
        identificacion_usuario,
        fecha_entrevista,
        hora_entrevista,
        modalidad,
        observaciones
    ) VALUES (?, ?, ?, ?, ?)
");
$sql->bind_param(
    "sssss",
    $identificacion_usuario,
    $fecha_entrevista,
    $hora_entrevista,
    $modalidad,
    $observaciones
);

if ($sql->execute()) {
    $mensaje = "Has pasado a la siguiente ronda de selección. Pronto serás contactado(a) por tus contratantes.";
    $siguiente = "Si";

    $actualizar = $conexion->prepare("
        UPDATE usuarios
        SET siguiente_ronda = ?, mensaje_candidato = ?
        WHERE identificacion = ?
    ");
    $actualizar->bind_param("sss", $siguiente, $mensaje, $identificacion_usuario);
    $actualizar->execute();

    header("Location: admin_entrevistas.php?success=Entrevista programada correctamente");
    exit();
} else {
    header("Location: admin_entrevistas.php?error=No se pudo guardar la entrevista");
    exit();
}
?>