<?php
require_once "seguridad.php";

if (isset($_SESSION["identificacion"]) && isset($_SESSION["tipo_usuario"]) && $_SESSION["tipo_usuario"] === "admin") {
    header("Location: admin_dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | JobsCR</title>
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
            align-items: center;
            justify-content: space-between;
            padding: 0 3rem;
            height: 68px;
        }
        .nav-logo {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 1.55rem;
            color: var(--white);
            text-decoration: none;
        }
        .nav-logo span { color: var(--teal); }
        .contenedor {
            max-width: 500px;
            margin: 60px auto;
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
            text-align: center;
            margin-bottom: 0.8rem;
        }
        .subtitulo {
            text-align: center;
            color: var(--gray2);
            margin-bottom: 1.8rem;
            line-height: 1.6;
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
        .form-group { margin-bottom: 1rem; }
        .form-group label {
            display: block;
            margin-bottom: 0.45rem;
            color: var(--gray2);
        }
        .form-group input {
            width: 100%;
            padding: 0.85rem 1rem;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.16);
            background: rgba(255,255,255,0.06);
            color: var(--white);
            outline: none;
        }
        .btn {
            width: 100%;
            padding: 0.95rem 1rem;
            background: var(--teal);
            color: var(--navy);
            border: none;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
        }
        .btn:hover { background: var(--teal2); }
    </style>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>
<body>
    <nav>
        <a href="index.php" class="nav-logo">Jobs<span>CR</span></a>
    </nav>

    <div class="contenedor">
        <div class="card">
            <h1 class="titulo">Login administrativo</h1>
            <p class="subtitulo">Acceso exclusivo para administradores del sistema.</p>

            <?php if (isset($_GET['error'])): ?>
                <div class="mensaje error"><?php echo htmlspecialchars($_GET['error']); ?></div>
            <?php endif; ?>

            <?php if (isset($_GET['success'])): ?>
                <div class="mensaje success"><?php echo htmlspecialchars($_GET['success']); ?></div>
            <?php endif; ?>

            <form action="procesar_admin_login.php" method="POST">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <label>Identificación</label>
                    <input type="text" name="identificacion" required>
                </div>

                <div class="form-group">
                    <label>Contraseña</label>
                    <input type="password" name="contrasena" required>
                </div>

                <button type="submit" class="btn">Ingresar al panel</button>
            </form>
        </div>
    </div>
</body>
</html>