<?php
require_once "seguridad.php";

if (!isset($_SESSION["identificacion"]) || !isset($_SESSION["tipo_usuario"]) || $_SESSION["tipo_usuario"] !== "admin") {
    header("Location: admin_login.php?error=Debes iniciar sesión como administrador");
    exit();
}

$nombreAdmin = $_SESSION["nombre"] . " " . $_SESSION["primer_apellido"];

require_once "conexion.php";

/** Ejecuta una consulta de solo lectura y devuelve todas las filas. */
function filas(mysqli $cx, string $sql): array
{
    $res = $cx->query($sql);
    return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
}

// ---- Indicadores del proceso de reclutamiento ----
$embudo = filas($conexion, "
    SELECT
        COUNT(*)                                                    AS registrados,
        SUM(r.id IS NOT NULL)                                       AS postulados,
        SUM(u.estado_candidato = 'Aceptado')                        AS aceptados,
        SUM(u.estado_candidato = 'Descartado')                      AS descartados,
        SUM(EXISTS (SELECT 1 FROM entrevistas e WHERE e.identificacion_usuario = u.identificacion)) AS entrevistados
    FROM usuarios u
    LEFT JOIN reclutamiento r ON r.identificacion_usuario = u.identificacion
    WHERE u.tipo_usuario = 'candidato'
")[0] ?? [];
$embudo = array_map("intval", $embudo);

$proximas = (int) (filas($conexion, "SELECT COUNT(*) AS n FROM entrevistas WHERE fecha_entrevista >= CURDATE()")[0]["n"] ?? 0);

$porProvincia = filas($conexion, "
    SELECT provincia AS etiqueta, COUNT(*) AS total
    FROM reclutamiento GROUP BY provincia ORDER BY total DESC, provincia
");
$porModalidad = filas($conexion, "
    SELECT modalidad_trabajo AS etiqueta, COUNT(*) AS total
    FROM reclutamiento GROUP BY modalidad_trabajo ORDER BY total DESC
");
$porNivel = filas($conexion, "
    SELECT nivel_academico AS etiqueta, COUNT(*) AS total, ROUND(AVG(anios_experiencia), 1) AS experiencia
    FROM reclutamiento GROUP BY nivel_academico ORDER BY total DESC
");

/** Porcentaje seguro para las barras. */
function pct(int $parte, int $total): int
{
    return $total > 0 ? (int) round(100 * $parte / $total) : 0;
}

/** Dibuja una lista de barras horizontales a partir de filas etiqueta/total. */
function barras(array $datos): void
{
    $max = max(array_map(fn($d) => (int) $d["total"], $datos ?: [["total" => 1]]));
    foreach ($datos as $d) {
        $ancho = pct((int) $d["total"], $max);
        echo '<div class="barra-fila"><span class="barra-etiqueta">' . htmlspecialchars($d["etiqueta"]) . '</span>'
           . '<div class="barra"><div class="barra-relleno" style="width:' . $ancho . '%"></div></div>'
           . '<span class="barra-valor">' . (int) $d["total"] . '</span></div>';
    }
    if (!$datos) {
        echo '<p class="vacio">Sin datos todavía.</p>';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | JobsCR</title>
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
        nav {
            background: var(--navy);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
            height: 68px;
        }
        .nav-logo {
            font-family: 'Syne', sans-serif;
            font-size: 1.55rem;
            font-weight: 800;
            color: var(--white);
            text-decoration: none;
        }
        .nav-logo span { color: var(--teal); }
        .usuario { color: var(--gray2); }
        .usuario strong { color: var(--teal2); }

        .contenedor {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px 40px;
        }
        .titulo {
            font-family: 'Syne', sans-serif;
            font-size: 2.2rem;
            margin-bottom: 0.6rem;
        }
        .subtitulo {
            color: var(--gray2);
            line-height: 1.7;
            margin-bottom: 2rem;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.2rem;
        }
        .card {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: var(--radius);
            padding: 1.5rem;
        }
        .card h2 {
            font-family: 'Syne', sans-serif;
            font-size: 1.2rem;
            margin-bottom: 0.8rem;
        }
        .card p {
            color: var(--gray2);
            line-height: 1.6;
            margin-bottom: 1rem;
        }
        .btn {
            display: inline-block;
            padding: 0.8rem 1.2rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
        }
        .btn-principal {
            background: var(--teal);
            color: var(--navy);
        }
        .btn-secundario {
            border: 1px solid rgba(255,255,255,0.18);
            color: var(--white);
        }
        .acciones {
            margin-top: 2rem;
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        @media (max-width: 900px) {
            .grid { grid-template-columns: 1fr; }
            nav {
                flex-direction: column;
                justify-content: center;
                gap: 6px;
                height: auto;
                padding-top: 12px;
                padding-bottom: 12px;
            }
        }

        /* ---- Métricas ---- */
        .kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 14px; margin: 0 0 22px; }
        .kpi { background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.08); border-radius: var(--radius); padding: 16px 18px; }
        .kpi .valor { font-family: 'Syne', sans-serif; font-size: 2rem; font-weight: 700; color: var(--white); line-height: 1.1; }
        .kpi .nombre { color: var(--gray2); font-size: 0.85rem; margin-top: 4px; }
        .kpi .detalle { color: var(--teal2); font-size: 0.8rem; margin-top: 2px; }
        .paneles { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 16px; margin-bottom: 30px; }
        .panel { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); border-radius: var(--radius); padding: 18px 20px; }
        .panel h3 { font-family: 'Syne', sans-serif; font-size: 1rem; margin-bottom: 12px; }
        .barra-fila { display: grid; grid-template-columns: 120px 1fr 32px; align-items: center; gap: 10px; margin: 8px 0; font-size: 0.9rem; }
        .barra-etiqueta { color: var(--gray2); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .barra { background: rgba(255,255,255,0.08); border-radius: 6px; height: 10px; overflow: hidden; }
        .barra-relleno { background: linear-gradient(90deg, var(--teal), var(--teal2)); height: 100%; border-radius: 6px; }
        .barra-valor { text-align: right; font-weight: 700; }
        .tabla-mini { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
        .tabla-mini th, .tabla-mini td { padding: 6px 4px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.08); }
        .tabla-mini th { color: var(--gray); font-weight: 500; }
        .vacio { color: var(--gray); font-size: 0.9rem; }
        .seccion { font-family: 'Syne', sans-serif; font-size: 1.15rem; margin: 6px 0 14px; color: var(--gray2); }
    </style>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>
<body>
    <nav>
        <a href="index.php" class="nav-logo">Jobs<span>CR</span></a>
        <div class="usuario">Administrador: <strong><?php echo htmlspecialchars($nombreAdmin); ?></strong></div>
    </nav>

    <div class="contenedor">
        <h1 class="titulo">Panel Administrativo</h1>
        <p class="subtitulo">
            Desde este dashboard se administra la información de usuarios, candidatos y entrevistas del sistema.
        </p>

        <h2 class="seccion">Indicadores del proceso</h2>
        <div class="kpis">
            <div class="kpi"><div class="valor"><?php echo $embudo["registrados"] ?? 0; ?></div><div class="nombre">Candidatos registrados</div></div>
            <div class="kpi"><div class="valor"><?php echo $embudo["postulados"] ?? 0; ?></div><div class="nombre">Postulaciones completas</div>
                <div class="detalle"><?php echo pct($embudo["postulados"] ?? 0, $embudo["registrados"] ?? 0); ?>% de los registrados</div></div>
            <div class="kpi"><div class="valor"><?php echo $embudo["aceptados"] ?? 0; ?></div><div class="nombre">Aceptados</div>
                <div class="detalle"><?php echo pct($embudo["aceptados"] ?? 0, $embudo["postulados"] ?? 0); ?>% de las postulaciones</div></div>
            <div class="kpi"><div class="valor"><?php echo $embudo["descartados"] ?? 0; ?></div><div class="nombre">Descartados</div></div>
            <div class="kpi"><div class="valor"><?php echo $embudo["entrevistados"] ?? 0; ?></div><div class="nombre">Con entrevista</div>
                <div class="detalle"><?php echo $proximas; ?> entrevista(s) próximas</div></div>
        </div>

        <div class="paneles">
            <div class="panel"><h3>Postulaciones por provincia</h3><?php barras($porProvincia); ?></div>
            <div class="panel"><h3>Modalidad de trabajo preferida</h3><?php barras($porModalidad); ?></div>
            <div class="panel">
                <h3>Nivel académico y experiencia</h3>
                <?php if ($porNivel): ?>
                <table class="tabla-mini">
                    <thead><tr><th>Nivel</th><th>Candidatos</th><th>Exp. promedio</th></tr></thead>
                    <tbody>
                    <?php foreach ($porNivel as $n): ?>
                        <tr><td><?php echo htmlspecialchars($n["etiqueta"]); ?></td><td><?php echo (int) $n["total"]; ?></td><td><?php echo htmlspecialchars($n["experiencia"]); ?> años</td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?><p class="vacio">Sin datos todavía.</p><?php endif; ?>
            </div>
        </div>

        <h2 class="seccion">Administración</h2>
        <div class="grid">
            <div class="card">
                <h2>Catálogo de usuarios</h2>
                <p>Permite administrar los datos de login de los usuarios registrados en el sistema.</p>
                <a href="admin_usuarios.php" class="btn btn-principal">Ir a usuarios</a>
            </div>

            <div class="card">
                <h2>Catálogo de candidatos</h2>
                <p>Permite visualizar candidatos y marcar su estado como aceptado o descartado.</p>
                <a href="admin_candidatos.php" class="btn btn-principal">Ir a candidatos</a>
            </div>

            <div class="card">
                <h2>Generar entrevistas</h2>
                <p>Permite programar entrevistas para candidatos que hayan sido aceptados.</p>
                <a href="admin_entrevistas.php" class="btn btn-principal">Ir a entrevistas</a>
            </div>
        </div>

        <div class="acciones">
            <a href="index.php" class="btn btn-secundario">Volver al sitio</a>
            <a href="logout.php" class="btn btn-principal">Cerrar sesión</a>
        </div>
    </div>
</body>
</html>