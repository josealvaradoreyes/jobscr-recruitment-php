<?php
require_once "seguridad.php";
require_once "conexion.php";

if (!isset($_SESSION["identificacion"])) {
    header("Location: login.php?error=Debes iniciar sesión");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: reclutamiento.php");
    exit();
}

verificar_post_csrf("reclutamiento.php");

$identificacion_usuario = $_SESSION["identificacion"];

$nombre_completo = trim($_POST["nombre_completo"]);
$tipo_identificacion = trim($_POST["tipo_identificacion"]);
$numero_identificacion = trim($_POST["numero_identificacion"]);
$correo_electronico = trim($_POST["correo_electronico"]);
$telefono = trim($_POST["telefono"]);
$provincia = trim($_POST["provincia"]);
$direccion_exacta = trim($_POST["direccion_exacta"]);
$modalidad_trabajo = trim($_POST["modalidad_trabajo"]);
$disponibilidad_horaria = trim($_POST["disponibilidad_horaria"]);
$tipo_jornada = trim($_POST["tipo_jornada"]);
$nivel_academico = trim($_POST["nivel_academico"]);
$titulo_carrera = trim($_POST["titulo_carrera"]);
$anio_finalizacion = trim($_POST["anio_finalizacion"]);
$anios_experiencia = trim($_POST["anios_experiencia"]);
$ultimo_cargo = trim($_POST["ultimo_cargo"]);
$nombre_empresa = trim($_POST["nombre_empresa"]);
$telefono_empresa = trim($_POST["telefono_empresa"]);

if (
    empty($nombre_completo) || empty($tipo_identificacion) || empty($numero_identificacion) ||
    empty($correo_electronico) || empty($telefono) || empty($provincia) ||
    empty($modalidad_trabajo) || empty($disponibilidad_horaria) || empty($tipo_jornada) ||
    empty($nivel_academico) || empty($titulo_carrera) || empty($anio_finalizacion) ||
    $anios_experiencia === "" || empty($ultimo_cargo) || empty($nombre_empresa) || empty($telefono_empresa)
) {
    header("Location: reclutamiento.php?error=Debes completar todos los campos obligatorios");
    exit();
}

if (!filter_var($correo_electronico, FILTER_VALIDATE_EMAIL)) {
    header("Location: reclutamiento.php?error=El correo electrónico no es válido");
    exit();
}

$verificar = $conexion->prepare("SELECT id FROM reclutamiento WHERE identificacion_usuario = ?");
$verificar->bind_param("s", $identificacion_usuario);
$verificar->execute();
$resultado = $verificar->get_result();

if ($resultado->num_rows > 0) {
    $sql = $conexion->prepare("
        UPDATE reclutamiento
        SET nombre_completo = ?, tipo_identificacion = ?, numero_identificacion = ?, correo_electronico = ?,
            telefono = ?, provincia = ?, direccion_exacta = ?, modalidad_trabajo = ?, disponibilidad_horaria = ?,
            tipo_jornada = ?, nivel_academico = ?, titulo_carrera = ?, anio_finalizacion = ?, anios_experiencia = ?,
            ultimo_cargo = ?, nombre_empresa = ?, telefono_empresa = ?
        WHERE identificacion_usuario = ?
    ");

    $sql->bind_param(
        "sssssssssssssissss",
        $nombre_completo,
        $tipo_identificacion,
        $numero_identificacion,
        $correo_electronico,
        $telefono,
        $provincia,
        $direccion_exacta,
        $modalidad_trabajo,
        $disponibilidad_horaria,
        $tipo_jornada,
        $nivel_academico,
        $titulo_carrera,
        $anio_finalizacion,
        $anios_experiencia,
        $ultimo_cargo,
        $nombre_empresa,
        $telefono_empresa,
        $identificacion_usuario
    );

    if ($sql->execute()) {
        header("Location: reclutamiento.php?success=Información actualizada correctamente");
        exit();
    }
} else {
    $sql = $conexion->prepare("
        INSERT INTO reclutamiento (
            identificacion_usuario, nombre_completo, tipo_identificacion, numero_identificacion,
            correo_electronico, telefono, provincia, direccion_exacta, modalidad_trabajo,
            disponibilidad_horaria, tipo_jornada, nivel_academico, titulo_carrera,
            anio_finalizacion, anios_experiencia, ultimo_cargo, nombre_empresa, telefono_empresa
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $sql->bind_param(
        "sssssssssssssissss",
        $identificacion_usuario,
        $nombre_completo,
        $tipo_identificacion,
        $numero_identificacion,
        $correo_electronico,
        $telefono,
        $provincia,
        $direccion_exacta,
        $modalidad_trabajo,
        $disponibilidad_horaria,
        $tipo_jornada,
        $nivel_academico,
        $titulo_carrera,
        $anio_finalizacion,
        $anios_experiencia,
        $ultimo_cargo,
        $nombre_empresa,
        $telefono_empresa
    );

    if ($sql->execute()) {
        header("Location: reclutamiento.php?success=Información guardada correctamente");
        exit();
    }
}

header("Location: reclutamiento.php?error=Ocurrió un error al guardar la información");
exit();
?>