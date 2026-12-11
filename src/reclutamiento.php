<?php
require_once "seguridad.php";
require_once "conexion.php";

if (!isset($_SESSION["identificacion"])) {
    header("Location: login.php?error=Debes iniciar sesión para acceder al reclutamiento");
    exit();
}

$identificacion = $_SESSION["identificacion"];
$nombreCompletoSesion = $_SESSION["nombre"] . " " . $_SESSION["primer_apellido"];

$mensajeCandidato = "";
$estadoCandidato = "Pendiente";
$siguienteRonda = "No";

$sqlEstado = $conexion->prepare("SELECT mensaje_candidato, estado_candidato, siguiente_ronda FROM usuarios WHERE identificacion = ?");
$sqlEstado->bind_param("s", $identificacion);
$sqlEstado->execute();
$resEstado = $sqlEstado->get_result();

if ($resEstado->num_rows > 0) {
    $filaEstado = $resEstado->fetch_assoc();
    $mensajeCandidato = $filaEstado["mensaje_candidato"] ?? "";
    $estadoCandidato = $filaEstado["estado_candidato"] ?? "Pendiente";
    $siguienteRonda = $filaEstado["siguiente_ronda"] ?? "No";
}

$datos = [
    "nombre_completo" => $nombreCompletoSesion,
    "tipo_identificacion" => "Cédula",
    "numero_identificacion" => $identificacion,
    "correo_electronico" => "",
    "telefono" => "",
    "provincia" => "",
    "direccion_exacta" => "",
    "modalidad_trabajo" => "",
    "disponibilidad_horaria" => "",
    "tipo_jornada" => "",
    "nivel_academico" => "",
    "titulo_carrera" => "",
    "anio_finalizacion" => "",
    "anios_experiencia" => "",
    "ultimo_cargo" => "",
    "nombre_empresa" => "",
    "telefono_empresa" => ""
];

$consulta = $conexion->prepare("SELECT * FROM reclutamiento WHERE identificacion_usuario = ?");
$consulta->bind_param("s", $identificacion);
$consulta->execute();
$resultado = $consulta->get_result();

if ($resultado->num_rows > 0) {
    $fila = $resultado->fetch_assoc();
    $datos = array_merge($datos, $fila);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reclutamiento | JobsCR</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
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
            --shadow: 0 4px 24px rgba(13,27,42,0.10);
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
            align-items: center;
            justify-content: space-between;
            padding: 0 3rem;
            height: 68px;
            box-shadow: 0 2px 20px rgba(0,0,0,0.25);
        }
        .nav-logo {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 1.55rem;
            color: var(--white);
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        .nav-logo span { color: var(--teal); }
        .nav-logo-dot {
            width: 8px; height: 8px; border-radius: 50%;
            background: var(--teal); display: inline-block; margin-bottom: 2px;
        }
        .usuario { color: var(--gray2); font-size: 0.95rem; }
        .usuario strong { color: var(--teal2); }
        .contenedor {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px 40px;
        }
        .encabezado { margin-bottom: 1.5rem; }
        .encabezado h1 {
            font-family: 'Syne', sans-serif;
            font-size: 2.1rem;
            margin-bottom: 0.6rem;
        }
        .encabezado p {
            color: var(--gray2);
            line-height: 1.7;
            max-width: 900px;
        }
        .mensaje {
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 1rem;
            font-size: 0.95rem;
        }
        .error {
            background: rgba(231, 76, 60, 0.18);
            border: 1px solid rgba(231, 76, 60, 0.35);
            color: #ffd2cc;
        }
        .success {
            background: rgba(0, 184, 148, 0.18);
            border: 1px solid rgba(0, 184, 148, 0.35);
            color: #cffff1;
        }
        .card {
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 1.8rem;
        }
        .seccion-titulo {
            font-family: 'Syne', sans-serif;
            font-size: 1.25rem;
            margin: 1.6rem 0 1rem;
            color: var(--teal2);
        }
        .seccion-titulo:first-of-type { margin-top: 0; }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        .form-group { margin-bottom: 1rem; }
        .form-group label {
            display: block;
            margin-bottom: 0.45rem;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--gray2);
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
            font-size: 0.95rem;
            outline: none;
            font-family: 'DM Sans', sans-serif;
        }
        .form-group input::placeholder,
        .form-group textarea::placeholder { color: var(--gray); }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus { border-color: var(--teal); }
        .form-group select option { color: #000; }
        .form-group textarea { min-height: 90px; resize: vertical; }
        .acciones {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-top: 1rem;
        }
        .btn {
            display: inline-block;
            padding: 0.95rem 1.4rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
            transition: 0.2s;
            border: none;
            cursor: pointer;
        }
        .btn-principal {
            background: var(--teal);
            color: var(--navy);
        }
        .btn-principal:hover { background: var(--teal2); }
        .btn-secundario {
            border: 1px solid rgba(255,255,255,0.18);
            color: var(--white);
            background: transparent;
        }
        .btn-secundario:hover {
            border-color: var(--teal2);
            color: var(--teal2);
        }
        @media (max-width: 900px) {
            nav {
                padding: 0 1rem;
                flex-direction: column;
                justify-content: center;
                gap: 6px;
                height: auto;
                padding-top: 12px;
                padding-bottom: 12px;
            }
            .form-row { grid-template-columns: 1fr; }
            .encabezado h1 { font-size: 1.7rem; }
        }
    </style>
</head>
<body>
    <nav>
        <a href="index.php" class="nav-logo">
            <span class="nav-logo-dot"></span>Jobs<span>CR</span>
        </a>
        <div class="usuario">
            Bienvenido(a), <strong><?php echo htmlspecialchars($nombreCompletoSesion); ?></strong>
        </div>
    </nav>
	<?php if (!empty($mensajeCandidato)): ?>
    <div class="mensaje success" style="max-width: 1100px; margin: 20px auto 0; padding: 12px 14px; border-radius: 10px; background: rgba(0, 184, 148, 0.18); border: 1px solid rgba(0, 184, 148, 0.35); color: #cffff1;">
        <strong>Estado de tu candidatura:</strong> <?php echo htmlspecialchars($estadoCandidato); ?><br>
        <?php echo htmlspecialchars($mensajeCandidato); ?>
        <?php if ($siguienteRonda === "Si"): ?>
            <br><strong>Has sido seleccionado(a) para la siguiente ronda de entrevistas.</strong>
        <?php endif; ?>
    </div>
<?php endif; ?>

    <div class="contenedor">
        <div class="encabezado">
            <h1>Formulario de Reclutamiento</h1>
            <p>
                Completa tu información personal, académica y experiencia laboral.
                Podrás guardar los datos y modificarlos posteriormente.
            </p>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <div class="mensaje error"><?php echo htmlspecialchars($_GET['error']); ?></div>
        <?php endif; ?>

        <?php if (isset($_GET['success'])): ?>
            <div class="mensaje success"><?php echo htmlspecialchars($_GET['success']); ?></div>
        <?php endif; ?>


        <div class="card">
            <form action="guardar_reclutamiento.php" method="POST">
                <?php echo csrf_field(); ?>
                <div class="seccion-titulo">Datos personales</div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Nombre completo</label>
                        <input type="text" name="nombre_completo" value="<?php echo htmlspecialchars($datos['nombre_completo']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Tipo de identificación</label>
                        <select name="tipo_identificacion" required>
                            <option value="Cédula" <?php if ($datos['tipo_identificacion'] == 'Cédula') echo 'selected'; ?>>Cédula</option>
                            <option value="Pasaporte" <?php if ($datos['tipo_identificacion'] == 'Pasaporte') echo 'selected'; ?>>Pasaporte</option>
                            <option value="DIMEX" <?php if ($datos['tipo_identificacion'] == 'DIMEX') echo 'selected'; ?>>DIMEX</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Número de identificación</label>
                        <input type="text" name="numero_identificacion" value="<?php echo htmlspecialchars($datos['numero_identificacion']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Correo electrónico</label>
                        <input type="email" name="correo_electronico" value="<?php echo htmlspecialchars($datos['correo_electronico']); ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Teléfono</label>
                        <input type="text" name="telefono" value="<?php echo htmlspecialchars($datos['telefono']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Provincia</label>
                        <select name="provincia" required>
                            <option value="">Seleccione una provincia</option>
                            <?php
                            $provincias = ["San José","Alajuela","Cartago","Heredia","Guanacaste","Puntarenas","Limón"];
                            foreach ($provincias as $provincia) {
                                $selected = ($datos['provincia'] == $provincia) ? 'selected' : '';
                                echo "<option value=\"$provincia\" $selected>$provincia</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Dirección exacta</label>
                    <textarea name="direccion_exacta" placeholder="Ejemplo: Heredia, Barva, 200 metros al norte de la escuela..."><?php echo htmlspecialchars($datos['direccion_exacta']); ?></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Disponibilidad para trabajar</label>
                        <select name="modalidad_trabajo" required>
                            <option value="">Seleccione una opción</option>
                            <option value="Presencial" <?php if ($datos['modalidad_trabajo'] == 'Presencial') echo 'selected'; ?>>Presencial</option>
                            <option value="Remoto" <?php if ($datos['modalidad_trabajo'] == 'Remoto') echo 'selected'; ?>>Remoto</option>
                            <option value="Híbrido" <?php if ($datos['modalidad_trabajo'] == 'Híbrido') echo 'selected'; ?>>Híbrido</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Disponibilidad horaria</label>
                        <input type="text" name="disponibilidad_horaria" value="<?php echo htmlspecialchars($datos['disponibilidad_horaria']); ?>" placeholder="Ejemplo: Lunes a viernes de 8:00 a.m. a 5:00 p.m." required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Tiempo</label>
                    <select name="tipo_jornada" required>
                        <option value="">Seleccione una opción</option>
                        <option value="Tiempo completo" <?php if ($datos['tipo_jornada'] == 'Tiempo completo') echo 'selected'; ?>>Tiempo completo</option>
                        <option value="Medio tiempo" <?php if ($datos['tipo_jornada'] == 'Medio tiempo') echo 'selected'; ?>>Medio tiempo</option>
                        <option value="Por proyecto" <?php if ($datos['tipo_jornada'] == 'Por proyecto') echo 'selected'; ?>>Por proyecto</option>
                    </select>
                </div>

                <div class="seccion-titulo">Información académica</div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Nivel académico más alto</label>
                        <select name="nivel_academico" required>
                            <option value="">Seleccione una opción</option>
                            <option value="Secundaria" <?php if ($datos['nivel_academico'] == 'Secundaria') echo 'selected'; ?>>Secundaria</option>
                            <option value="Técnico" <?php if ($datos['nivel_academico'] == 'Técnico') echo 'selected'; ?>>Técnico</option>
                            <option value="Bachillerato" <?php if ($datos['nivel_academico'] == 'Bachillerato') echo 'selected'; ?>>Bachillerato</option>
                            <option value="Licenciatura" <?php if ($datos['nivel_academico'] == 'Licenciatura') echo 'selected'; ?>>Licenciatura</option>
                            <option value="Maestría" <?php if ($datos['nivel_academico'] == 'Maestría') echo 'selected'; ?>>Maestría</option>
                            <option value="Doctorado" <?php if ($datos['nivel_academico'] == 'Doctorado') echo 'selected'; ?>>Doctorado</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Título o carrera</label>
                        <input type="text" name="titulo_carrera" value="<?php echo htmlspecialchars($datos['titulo_carrera']); ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Año de finalización o en curso</label>
                    <input type="text" name="anio_finalizacion" value="<?php echo htmlspecialchars($datos['anio_finalizacion']); ?>" placeholder="Ejemplo: 2025 o En curso" required>
                </div>

                <div class="seccion-titulo">Experiencia laboral</div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Años de experiencia laboral</label>
                        <input type="number" name="anios_experiencia" min="0" value="<?php echo htmlspecialchars($datos['anios_experiencia']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Último o actual cargo</label>
                        <input type="text" name="ultimo_cargo" value="<?php echo htmlspecialchars($datos['ultimo_cargo']); ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Nombre de empresa</label>
                        <input type="text" name="nombre_empresa" value="<?php echo htmlspecialchars($datos['nombre_empresa']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Teléfono de la empresa</label>
                        <input type="text" name="telefono_empresa" value="<?php echo htmlspecialchars($datos['telefono_empresa']); ?>" required>
                    </div>
                </div>

                <div class="acciones">
                    <button type="submit" class="btn btn-principal">Guardar información</button>
                    <a href="index.php" class="btn btn-secundario">Volver al inicio</a>
                    <a href="logout.php" class="btn btn-secundario">Cerrar sesión</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>