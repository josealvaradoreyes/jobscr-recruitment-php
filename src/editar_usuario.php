<?php
require_once "seguridad.php";
require_once "conexion.php";

if (!isset($_SESSION["identificacion"]) || !isset($_SESSION["tipo_usuario"]) || $_SESSION["tipo_usuario"] !== "admin") {
    header("Location: admin_login.php?error=Debes iniciar sesión como administrador");
    exit();
}

if (!isset($_GET["id"]) || empty($_GET["id"])) {
    header("Location: admin_usuarios.php?error=Usuario no encontrado");
    exit();
}

$id = $_GET["id"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verificar_post_csrf("editar_usuario.php?id=" . urlencode($id));
    $identificacion_original = $_POST["identificacion_original"];
    $nombre = trim($_POST["nombre"]);
    $primer_apellido = trim($_POST["primer_apellido"]);
    $segundo_apellido = trim($_POST["segundo_apellido"]);
    $correo = trim($_POST["correo"]);
    $telefono = trim($_POST["telefono"]);
    $tipo_usuario = trim($_POST["tipo_usuario"]);
    $nueva_contrasena = trim($_POST["nueva_contrasena"]);

    if (empty($nombre) || empty($primer_apellido) || empty($segundo_apellido) || empty($correo) || empty($telefono) || empty($tipo_usuario)) {
        header("Location: editar_usuario.php?id=" . urlencode($identificacion_original) . "&error=Todos los campos obligatorios deben completarse");
        exit();
    }

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        header("Location: editar_usuario.php?id=" . urlencode($identificacion_original) . "&error=El correo no es válido");
        exit();
    }

    if (!empty($nueva_contrasena)) {
        $hash = password_hash($nueva_contrasena, PASSWORD_DEFAULT);
        $sql = $conexion->prepare("UPDATE usuarios SET nombre = ?, primer_apellido = ?, segundo_apellido = ?, correo = ?, telefono = ?, tipo_usuario = ?, contrasena = ? WHERE identificacion = ?");
        $sql->bind_param("ssssssss", $nombre, $primer_apellido, $segundo_apellido, $correo, $telefono, $tipo_usuario, $hash, $identificacion_original);
    } else {
        $sql = $conexion->prepare("UPDATE usuarios SET nombre = ?, primer_apellido = ?, segundo_apellido = ?, correo = ?, telefono = ?, tipo_usuario = ? WHERE identificacion = ?");
        $sql->bind_param("sssssss", $nombre, $primer_apellido, $segundo_apellido, $correo, $telefono, $tipo_usuario, $identificacion_original);
    }

    if ($sql->execute()) {
        header("Location: admin_usuarios.php?success=Usuario actualizado correctamente");
        exit();
    } else {
        header("Location: admin_usuarios.php?error=No se pudo actualizar el usuario");
        exit();
    }
}

$sql = $conexion->prepare("SELECT * FROM usuarios WHERE identificacion = ?");
$sql->bind_param("s", $id);
$sql->execute();
$resultado = $sql->get_result();

if ($resultado->num_rows !== 1) {
    header("Location: admin_usuarios.php?error=Usuario no encontrado");
    exit();
}

$usuario = $resultado->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario | JobsCR</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy: #0d1b2a;
            --navy2: #1b2d42;
            --teal: #00b894;
            --teal2: #00cba7;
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
        .contenedor {
            max-width: 700px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .card {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: var(--radius);
            padding: 2rem;
        }
        .titulo {
            font-family: 'Syne', sans-serif;
            font-size: 2rem;
            margin-bottom: 1rem;
        }
        .mensaje {
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 1rem;
            font-size: 0.95rem;
            background: rgba(231, 76, 60, 0.18);
            border: 1px solid rgba(231, 76, 60, 0.35);
            color: #ffd2cc;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        .form-group { margin-bottom: 1rem; }
        .form-group label {
            display: block;
            margin-bottom: 0.45rem;
            color: var(--gray2);
        }
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 0.85rem 1rem;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.16);
            background: rgba(255,255,255,0.06);
            color: var(--white);
            outline: none;
        }
        .form-group select option { color: #000; }
        .acciones {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-top: 1rem;
        }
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
            border: 1px solid rgba(255,255,255,0.18);
            color: var(--white);
            background: transparent;
        }
        @media (max-width: 768px) {
            .form-row { grid-template-columns: 1fr; }
        }
    </style>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>
<body>
    <div class="contenedor">
        <div class="card">
            <h1 class="titulo">Editar usuario</h1>

            <?php if (isset($_GET['error'])): ?>
                <div class="mensaje"><?php echo htmlspecialchars($_GET['error']); ?></div>
            <?php endif; ?>

            <form method="POST">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="identificacion_original" value="<?php echo htmlspecialchars($usuario["identificacion"]); ?>">

                <div class="form-row">
                    <div class="form-group">
                        <label>Identificación</label>
                        <input type="text" value="<?php echo htmlspecialchars($usuario["identificacion"]); ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label>Tipo de usuario</label>
                        <select name="tipo_usuario" required>
                            <option value="candidato" <?php if ($usuario["tipo_usuario"] === "candidato") echo "selected"; ?>>Candidato</option>
                            <option value="admin" <?php if ($usuario["tipo_usuario"] === "admin") echo "selected"; ?>>Administrador</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Nombre</label>
                        <input type="text" name="nombre" value="<?php echo htmlspecialchars($usuario["nombre"]); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Primer apellido</label>
                        <input type="text" name="primer_apellido" value="<?php echo htmlspecialchars($usuario["primer_apellido"]); ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Segundo apellido</label>
                    <input type="text" name="segundo_apellido" value="<?php echo htmlspecialchars($usuario["segundo_apellido"]); ?>" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Correo</label>
                        <input type="email" name="correo" value="<?php echo htmlspecialchars($usuario["correo"]); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Teléfono</label>
                        <input type="text" name="telefono" value="<?php echo htmlspecialchars($usuario["telefono"]); ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Nueva contraseña (opcional)</label>
                    <input type="password" name="nueva_contrasena" placeholder="Déjala vacía si no deseas cambiarla">
                </div>

                <div class="acciones">
                    <button type="submit" class="btn btn-principal">Guardar cambios</button>
                    <a href="admin_usuarios.php" class="btn btn-secundario">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>