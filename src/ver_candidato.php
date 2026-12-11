<?php
require_once "seguridad.php";
require_once "conexion.php";

if (!isset($_SESSION["identificacion"]) || !isset($_SESSION["tipo_usuario"]) || $_SESSION["tipo_usuario"] !== "admin") {
    header("Location: admin_login.php?error=Debes iniciar sesión como administrador");
    exit();
}

if (!isset($_GET["id"]) || empty($_GET["id"])) {
    header("Location: admin_candidatos.php?error=Candidato no encontrado");
    exit();
}

$id = $_GET["id"];

$sql = $conexion->prepare("
    SELECT 
        u.identificacion, u.nombre, u.primer_apellido, u.segundo_apellido, u.correo, u.telefono,
        u.estado_candidato, u.siguiente_ronda, u.mensaje_candidato,
        r.*
    FROM usuarios u
    LEFT JOIN reclutamiento r ON u.identificacion = r.identificacion_usuario
    WHERE u.identificacion = ? AND u.tipo_usuario = 'candidato'
");
$sql->bind_param("s", $id);
$sql->execute();
$resultado = $sql->get_result();

if ($resultado->num_rows !== 1) {
    header("Location: admin_candidatos.php?error=Candidato no encontrado");
    exit();
}

$candidato = $resultado->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del candidato | JobsCR</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy: #0d1b2a;
            --navy2: #1b2d42;
            --teal: #00b894;
            --teal2: #00cba7;
            --white: #ffffff;
            --gray: #8a9bb0;
            --gray2: #c8d6e3;
            --radius: 14px;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy2) 60%, #1e3a5f 100%);
            min-height: 100vh;
            color: var(--white);
        }
        .contenedor {
            max-width: 1000px;
            margin: 35px auto;
            padding: 0 20px 40px;
        }
        .card {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: var(--radius);
            padding: 1.8rem;
            margin-bottom: 1.2rem;
        }
        .titulo {
            font-family: 'Syne', sans-serif;
            font-size: 2rem;
            margin-bottom: 1.2rem;
        }
        .subtitulo {
            font-family: 'Syne', sans-serif;
            font-size: 1.2rem;
            color: var(--teal2);
            margin-bottom: 1rem;
        }
        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        .item {
            background: rgba(255,255,255,0.04);
            border-radius: 10px;
            padding: 1rem;
        }
        .item span {
            display: block;
            font-size: 0.8rem;
            color: var(--gray);
            margin-bottom: 0.35rem;
            text-transform: uppercase;
        }
        .item strong {
            color: var(--white);
        }
        .acciones {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-top: 1rem;
        }
        .btn {
            display: inline-block;
            padding: 0.85rem 1.2rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
        }
        .btn-ok { background: rgba(0,184,148,0.2); color: var(--teal2); }
        .btn-no { background: rgba(231,76,60,0.2); color: #ffb3aa; }
        .btn-back {
            border: 1px solid rgba(255,255,255,0.18);
            color: var(--white);
        }
        @media (max-width: 800px) {
            .grid { grid-template-columns: 1fr; }
        }
        .form-inline { display: inline-flex; gap: 0.5rem; margin: 0; }
        button.btn { border: none; cursor: pointer; font: inherit; }
    </style>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>
<body>
    <div class="contenedor">
        <h1 class="titulo">Detalle del candidato</h1>


        <div class="card">
            <div class="subtitulo">Datos personales</div>
            <div class="grid">
                <div class="item"><span>Nombre</span><strong><?php echo htmlspecialchars($candidato["nombre_completo"] ?? ($candidato["nombre"] . " " . $candidato["primer_apellido"])); ?></strong></div>
                <div class="item"><span>Identificación</span><strong><?php echo htmlspecialchars($candidato["numero_identificacion"] ?? $candidato["identificacion"]); ?></strong></div>
                <div class="item"><span>Tipo de identificación</span><strong><?php echo htmlspecialchars($candidato["tipo_identificacion"] ?? "Sin registrar"); ?></strong></div>
                <div class="item"><span>Correo</span><strong><?php echo htmlspecialchars($candidato["correo_electronico"] ?? $candidato["correo"]); ?></strong></div>
                <div class="item"><span>Teléfono</span><strong><?php echo htmlspecialchars($candidato["telefono"]); ?></strong></div>
                <div class="item"><span>Provincia</span><strong><?php echo htmlspecialchars($candidato["provincia"] ?? "Sin registrar"); ?></strong></div>
                <div class="item"><span>Dirección exacta</span><strong><?php echo htmlspecialchars($candidato["direccion_exacta"] ?? "Sin registrar"); ?></strong></div>
                <div class="item"><span>Modalidad</span><strong><?php echo htmlspecialchars($candidato["modalidad_trabajo"] ?? "Sin registrar"); ?></strong></div>
                <div class="item"><span>Disponibilidad horaria</span><strong><?php echo htmlspecialchars($candidato["disponibilidad_horaria"] ?? "Sin registrar"); ?></strong></div>
                <div class="item"><span>Tipo de jornada</span><strong><?php echo htmlspecialchars($candidato["tipo_jornada"] ?? "Sin registrar"); ?></strong></div>
            </div>
        </div>

        <div class="card">
            <div class="subtitulo">Información académica</div>
            <div class="grid">
                <div class="item"><span>Nivel académico</span><strong><?php echo htmlspecialchars($candidato["nivel_academico"] ?? "Sin registrar"); ?></strong></div>
                <div class="item"><span>Título o carrera</span><strong><?php echo htmlspecialchars($candidato["titulo_carrera"] ?? "Sin registrar"); ?></strong></div>
                <div class="item"><span>Año de finalización</span><strong><?php echo htmlspecialchars($candidato["anio_finalizacion"] ?? "Sin registrar"); ?></strong></div>
            </div>
        </div>

        <div class="card">
            <div class="subtitulo">Experiencia laboral</div>
            <div class="grid">
                <div class="item"><span>Años de experiencia</span><strong><?php echo htmlspecialchars($candidato["anios_experiencia"] ?? "Sin registrar"); ?></strong></div>
                <div class="item"><span>Último cargo</span><strong><?php echo htmlspecialchars($candidato["ultimo_cargo"] ?? "Sin registrar"); ?></strong></div>
                <div class="item"><span>Empresa</span><strong><?php echo htmlspecialchars($candidato["nombre_empresa"] ?? "Sin registrar"); ?></strong></div>
                <div class="item"><span>Teléfono empresa</span><strong><?php echo htmlspecialchars($candidato["telefono_empresa"] ?? "Sin registrar"); ?></strong></div>
            </div>
        </div>

        <div class="card">
            <div class="subtitulo">Estado del proceso</div>
            <div class="grid">
                <div class="item"><span>Estado candidato</span><strong><?php echo htmlspecialchars($candidato["estado_candidato"] ?? "Pendiente"); ?></strong></div>
                <div class="item"><span>Siguiente ronda</span><strong><?php echo htmlspecialchars($candidato["siguiente_ronda"] ?? "No"); ?></strong></div>
                <div class="item" style="grid-column: span 2;"><span>Mensaje para candidato</span><strong><?php echo htmlspecialchars($candidato["mensaje_candidato"] ?? "Sin mensaje"); ?></strong></div>
            </div>

            <div class="acciones">
                <form action="cambiar_estado_candidato.php" method="POST" class="form-inline">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($candidato["identificacion"]); ?>">
                    <button type="submit" name="estado" value="Aceptado" class="btn btn-ok">Aceptar candidato</button>
                    <button type="submit" name="estado" value="Descartado" class="btn btn-no">Descartar candidato</button>
                </form>
                <a href="admin_candidatos.php" class="btn btn-back">Volver</a>
            </div>
        </div>
    </div>
</body>
</html>