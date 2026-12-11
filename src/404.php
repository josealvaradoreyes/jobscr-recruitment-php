<?php
require_once "seguridad.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error 404 | JobsCR</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy: #0d1b2a;
            --navy2: #1b2d42;
            --teal: #00b894;
            --teal2: #00cba7;
            --white: #ffffff;
            --gray2: #c8d6e3;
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
            display: flex;
            flex-direction: column;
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
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 20px;
        }

        .card {
            max-width: 700px;
            width: 100%;
            text-align: center;
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 3rem 2rem;
        }

        .codigo {
            font-family: 'Syne', sans-serif;
            font-size: 5rem;
            font-weight: 800;
            color: var(--teal2);
            line-height: 1;
            margin-bottom: 1rem;
        }

        .titulo {
            font-family: 'Syne', sans-serif;
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .texto {
            color: var(--gray2);
            line-height: 1.8;
            margin-bottom: 2rem;
        }

        .acciones {
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 0.95rem 1.5rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
            transition: 0.2s;
        }

        .btn-principal {
            background: var(--teal);
            color: var(--navy);
        }

        .btn-principal:hover {
            background: var(--teal2);
        }

        .btn-secundario {
            border: 1px solid rgba(255,255,255,0.18);
            color: var(--white);
        }

        .btn-secundario:hover {
            border-color: var(--teal2);
            color: var(--teal2);
        }

        @media (max-width: 768px) {
            nav {
                padding: 0 1rem;
            }

            .codigo {
                font-size: 3.8rem;
            }

            .titulo {
                font-size: 1.6rem;
            }

            .card {
                padding: 2rem 1.2rem;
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
            <div class="codigo">404</div>
            <h1 class="titulo">Página no encontrada</h1>
            <p class="texto">
                El recurso que intentaste abrir no existe, fue movido o no está disponible en este momento.
            </p>

            <div class="acciones">
                <a href="index.php" class="btn btn-principal">Volver al inicio</a>
                <a href="login.php" class="btn btn-secundario">Ir al login</a>
            </div>
        </div>
    </div>

</body>
</html>