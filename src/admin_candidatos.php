<?php
require_once "seguridad.php";
require_once "conexion.php";

if (!isset($_SESSION["identificacion"]) || !isset($_SESSION["tipo_usuario"]) || $_SESSION["tipo_usuario"] !== "admin") {
    header("Location: admin_login.php?error=Debes iniciar sesión como administrador");
    exit();
}

$sql = "
    SELECT 
        u.identificacion,
        u.nombre,
        u.primer_apellido,
        u.segundo_apellido,
        u.correo,
        u.telefono,
        u.estado_candidato,
        u.siguiente_ronda,
        r.provincia,
        r.nivel_academico,
        r.ultimo_cargo
    FROM usuarios u
    LEFT JOIN reclutamiento r ON u.identificacion = r.identificacion_usuario
    WHERE u.tipo_usuario = 'candidato'
    ORDER BY u.nombre ASC
";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Candidatos | JobsCR</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy: #0d1b2a;
            --navy2: #1b2d42;
            --teal: #00b894;
            --teal2: #00cba7;
            --gold: #f4a623;
            --white: #ffffff;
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
        .contenedor {
            max-width: 1250px;
            margin: 35px auto;
            padding: 0 20px 40px;
        }
        .titulo {
            font-family: 'Syne', sans-serif;
            font-size: 2rem;
            margin-bottom: 0.6rem;
        }
        .subtitulo {
            color: var(--gray2);
            margin-bottom: 1.5rem;
            line-height: 1.7;
        }
        .mensaje {
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 1rem;
            font-size: 0.95rem;
        }
        .success {
            background: rgba(0, 184, 148, 0.18);
            border: 1px solid rgba(0, 184, 148, 0.35);
            color: #cffff1;
        }
        .error {
            background: rgba(231, 76, 60, 0.18);
            border: 1px solid rgba(231, 76, 60, 0.35);
            color: #ffd2cc;
        }
        .tabla-wrap {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: var(--radius);
            overflow: hidden;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            font-size: 0.92rem;
        }
        th {
            background: rgba(255,255,255,0.08);
            color: var(--gray2);
        }
        tr:hover {
            background: rgba(255,255,255,0.04);
        }
        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 700;
        }
        .pendiente { background: rgba(244,166,35,0.2); color: var(--gold); }
        .aceptado { background: rgba(0,184,148,0.2); color: var(--teal2); }
        .descartado { background: rgba(231,76,60,0.2); color: #ffb3aa; }
        .acciones {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        .btn {
            display: inline-block;
            padding: 0.55rem 0.9rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.85rem;
        }
        .btn-ver { background: rgba(52,152,219,0.2); color: #8fd1ff; }
        .btn-ok { background: rgba(0,184,148,0.2); color: var(--teal2); }
        .btn-no { background: rgba(231,76,60,0.2); color: #ffb3aa; }
        .btn-secundario {
            margin-top: 1rem;
            display: inline-block;
            padding: 0.85rem 1.2rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
            border: 1px solid rgba(255,255,255,0.18);
            color: var(--white);
        }
        @media (max-width: 900px) {
            .tabla-wrap { overflow-x: auto; }
            table { min-width: 1150px; }
        }
        .form-inline { display: inline-flex; gap: 0.5rem; margin: 0; }
        button.btn { border: none; cursor: pointer; font: inherit; }
    </style>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>
<body>
    <nav>
        <a href="admin_dashboard.php" class="nav-logo">Jobs<span>CR</span></a>
        <div>Catálogo de candidatos</div>
    </nav>

    <div class="contenedor">
        <h1 class="titulo">Catálogo de Candidatos</h1>
        <p class="subtitulo">
            Desde esta sección el administrador puede consultar el detalle de los candidatos
            y definir si son aceptados o descartados dentro del proceso.
        </p>

        <?php if (isset($_GET['success'])): ?>
            <div class="mensaje success"><?php echo htmlspecialchars($_GET['success']); ?></div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="mensaje error"><?php echo htmlspecialchars($_GET['error']); ?></div>
        <?php endif; ?>

        <div class="tabla-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Identificación</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Provincia</th>
                        <th>Nivel académico</th>
                        <th>Último cargo</th>
                        <th>Estado</th>
                        <th>Siguiente ronda</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($fila = $resultado->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($fila["identificacion"]); ?></td>
                            <td><?php echo htmlspecialchars($fila["nombre"] . " " . $fila["primer_apellido"] . " " . $fila["segundo_apellido"]); ?></td>
                            <td><?php echo htmlspecialchars($fila["correo"]); ?></td>
                            <td><?php echo htmlspecialchars($fila["provincia"] ?? "Sin registrar"); ?></td>
                            <td><?php echo htmlspecialchars($fila["nivel_academico"] ?? "Sin registrar"); ?></td>
                            <td><?php echo htmlspecialchars($fila["ultimo_cargo"] ?? "Sin registrar"); ?></td>
                            <td>
                                <?php
                                $estado = strtolower($fila["estado_candidato"] ?? "pendiente");
                                ?>
                                <span class="badge <?php echo $estado; ?>">
                                    <?php echo htmlspecialchars($fila["estado_candidato"] ?? "Pendiente"); ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($fila["siguiente_ronda"] ?? "No"); ?></td>
                            <td>
                                <div class="acciones">
                                    <a href="ver_candidato.php?id=<?php echo urlencode($fila["identificacion"]); ?>" class="btn btn-ver">Ver detalle</a>
                                    <form action="cambiar_estado_candidato.php" method="POST" class="form-inline">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($fila["identificacion"]); ?>">
                                        <button type="submit" name="estado" value="Aceptado" class="btn btn-ok">Aceptar</button>
                                        <button type="submit" name="estado" value="Descartado" class="btn btn-no">Descartar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <a href="admin_dashboard.php" class="btn-secundario">Volver al dashboard</a>
    </div>
</body>
</html>