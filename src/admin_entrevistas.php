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
        r.ultimo_cargo
    FROM usuarios u
    LEFT JOIN reclutamiento r ON u.identificacion = r.identificacion_usuario
    WHERE u.tipo_usuario = 'candidato'
      AND u.estado_candidato = 'Aceptado'
    ORDER BY u.nombre ASC
";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generar Entrevistas | JobsCR</title>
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
        .card {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: var(--radius);
            padding: 1.4rem;
            margin-bottom: 1.2rem;
        }
        .card h2 {
            font-family: 'Syne', sans-serif;
            font-size: 1.2rem;
            margin-bottom: 0.4rem;
        }
        .card p {
            color: var(--gray2);
            line-height: 1.6;
            margin-bottom: 0.35rem;
        }
        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 700;
            background: rgba(0,184,148,0.2);
            color: var(--teal2);
            margin-bottom: 1rem;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 1rem;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.45rem;
            color: var(--gray2);
            font-size: 0.9rem;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.85rem 1rem;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.16);
            background: rgba(255,255,255,0.06);
            color: var(--white);
            outline: none;
            font-family: 'DM Sans', sans-serif;
        }
        .form-group select option { color: #000; }
        .form-group textarea { min-height: 80px; resize: vertical; }
        .btn {
            display: inline-block;
            padding: 0.9rem 1.3rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
            border: none;
            cursor: pointer;
        }
        .btn-principal {
            background: var(--teal);
            color: var(--navy);
        }
        .btn-secundario {
            margin-top: 1rem;
            border: 1px solid rgba(255,255,255,0.18);
            color: var(--white);
            background: transparent;
        }
        @media (max-width: 900px) {
            .form-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <nav>
        <a href="admin_dashboard.php" class="nav-logo">Jobs<span>CR</span></a>
        <div>Generar entrevistas</div>
    </nav>

    <div class="contenedor">
        <h1 class="titulo">Programación de entrevistas</h1>
        <p class="subtitulo">
            En esta sección se programan entrevistas únicamente para candidatos aceptados.
            Al guardar una entrevista, el sistema marcará que el candidato pasó a la siguiente ronda.
        </p>

        <?php if (isset($_GET['success'])): ?>
            <div class="mensaje success"><?php echo htmlspecialchars($_GET['success']); ?></div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="mensaje error"><?php echo htmlspecialchars($_GET['error']); ?></div>
        <?php endif; ?>

        <?php if ($resultado->num_rows === 0): ?>
            <div class="card">
                <h2>No hay candidatos aceptados</h2>
                <p>Primero debes aceptar candidatos desde el catálogo de candidatos.</p>
            </div>
        <?php endif; ?>

        <?php while ($fila = $resultado->fetch_assoc()): ?>
            <div class="card">
                <span class="badge">Candidato aceptado</span>
                <h2><?php echo htmlspecialchars($fila["nombre"] . " " . $fila["primer_apellido"] . " " . $fila["segundo_apellido"]); ?></h2>
                <p><strong>Identificación:</strong> <?php echo htmlspecialchars($fila["identificacion"]); ?></p>
                <p><strong>Correo:</strong> <?php echo htmlspecialchars($fila["correo"]); ?></p>
                <p><strong>Teléfono:</strong> <?php echo htmlspecialchars($fila["telefono"]); ?></p>
                <p><strong>Provincia:</strong> <?php echo htmlspecialchars($fila["provincia"] ?? "Sin registrar"); ?></p>
                <p><strong>Último cargo:</strong> <?php echo htmlspecialchars($fila["ultimo_cargo"] ?? "Sin registrar"); ?></p>

                <form action="guardar_entrevista.php" method="POST" style="margin-top: 1rem;">
                <?php echo csrf_field(); ?>
                    <input type="hidden" name="identificacion_usuario" value="<?php echo htmlspecialchars($fila["identificacion"]); ?>">

                    <div class="form-row">
                        <div class="form-group">
                            <label>Fecha de entrevista</label>
                            <input type="date" name="fecha_entrevista" required>
                        </div>

                        <div class="form-group">
                            <label>Hora de entrevista</label>
                            <input type="time" name="hora_entrevista" required>
                        </div>

                        <div class="form-group">
                            <label>Modalidad</label>
                            <select name="modalidad" required>
                                <option value="">Seleccione una opción</option>
                                <option value="Presencial">Presencial</option>
                                <option value="Virtual">Virtual</option>
                                <option value="Telefónica">Telefónica</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Observaciones</label>
                        <textarea name="observaciones" placeholder="Comentarios adicionales sobre la entrevista"></textarea>
                    </div>

                    <button type="submit" class="btn btn-principal">Guardar entrevista</button>
                </form>
            </div>
        <?php endwhile; ?>

        <a href="admin_dashboard.php" class="btn btn-secundario">Volver al dashboard</a>
    </div>
</body>
</html>