<?php
require_once "seguridad.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro | JobsCR</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy: #0d1b2a;
            --navy2: #1b2d42;
            --teal: #00b894;
            --teal2: #00cba7;
            --gold: #f4a623;
            --light: #f0f4f8;
            --white: #ffffff;
            --gray: #8a9bb0;
            --gray2: #c8d6e3;
            --text: #1a2a3a;
            --radius: 14px;
            --shadow: 0 4px 24px rgba(13,27,42,0.10);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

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

        .nav-logo span {
            color: var(--teal);
        }

        .nav-logo-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--teal);
            display: inline-block;
            margin-bottom: 2px;
        }

        .contenedor {
            max-width: 700px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .card {
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 2rem;
        }

        .titulo {
            font-family: 'Syne', sans-serif;
            font-size: 2rem;
            margin-bottom: 0.8rem;
            text-align: center;
        }

        .subtitulo {
            text-align: center;
            color: var(--gray2);
            margin-bottom: 2rem;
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

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.45rem;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--gray2);
        }

        .form-group input {
            width: 100%;
            padding: 0.85rem 1rem;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.16);
            background: rgba(255,255,255,0.06);
            color: var(--white);
            font-size: 0.95rem;
            outline: none;
        }

        .form-group input::placeholder {
            color: var(--gray);
        }

        .form-group input:focus {
            border-color: var(--teal);
        }

        .btn {
            width: 100%;
            padding: 0.95rem 1rem;
            background: var(--teal);
            color: var(--navy);
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
            margin-top: 0.5rem;
        }

        .btn:hover {
            background: var(--teal2);
        }

        .acciones {
            text-align: center;
            margin-top: 1.4rem;
            color: var(--gray2);
        }

        .acciones a {
            color: var(--teal2);
            text-decoration: none;
            font-weight: 600;
        }

        .acciones a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            nav {
                padding: 0 1rem;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .titulo {
                font-size: 1.6rem;
            }

            .card {
                padding: 1.4rem;
            }
        }
    </style>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>
<body>

    <nav>
        <a href="index.php" class="nav-logo">
            <span class="nav-logo-dot"></span>Jobs<span>CR</span>
        </a>
    </nav>

    <div class="contenedor">
        <div class="card">
            <h1 class="titulo">Crear cuenta</h1>
            <p class="subtitulo">
                Regístrate para ingresar al sistema y completar tu información de reclutamiento.
            </p>

            <?php if (isset($_GET['error'])): ?>
                <div class="mensaje error">
                    <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['success'])): ?>
                <div class="mensaje success">
                    <?php echo htmlspecialchars($_GET['success']); ?>
                </div>
            <?php endif; ?>

            <form action="procesar_registro.php" method="POST">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <label for="identificacion">Identificación</label>
                    <input type="text" id="identificacion" name="identificacion" placeholder="Ej: 123456789" required>
                </div>

                <div class="form-group">
                    <label for="contrasena">Contraseña</label>
                    <input type="password" id="contrasena" name="contrasena" placeholder="Ingresa tu contraseña" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="nombre">Nombre</label>
                        <input type="text" id="nombre" name="nombre" placeholder="Tu nombre" required>
                    </div>

                    <div class="form-group">
                        <label for="primer_apellido">Primer apellido</label>
                        <input type="text" id="primer_apellido" name="primer_apellido" placeholder="Tu primer apellido" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="segundo_apellido">Segundo apellido</label>
                    <input type="text" id="segundo_apellido" name="segundo_apellido" placeholder="Tu segundo apellido" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="correo">Correo electrónico</label>
                        <input type="email" id="correo" name="correo" placeholder="ejemplo@correo.com" required>
                    </div>

                    <div class="form-group">
                        <label for="telefono">Teléfono</label>
                        <input type="text" id="telefono" name="telefono" placeholder="Ej: 8888-8888" required>
                    </div>
                </div>

                <button type="submit" class="btn">Registrarme</button>
            </form>

            <div class="acciones">
                ¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a>
            </div>
        </div>
    </div>

</body>
</html>