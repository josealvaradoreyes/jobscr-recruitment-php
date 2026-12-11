<?php
// Utilidades de seguridad compartidas: sesión, token CSRF y control de acceso.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Devuelve (y crea si hace falta) el token CSRF de la sesión. */
function csrf_token(): string
{
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf_token"];
}

/** Campo oculto para incluir dentro de cada formulario POST. */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token(), ENT_QUOTES) . '">';
}

/** Rechaza la petición si no es POST o si el token CSRF no coincide. */
function verificar_post_csrf(string $redireccion): void
{
    $token = $_POST["csrf_token"] ?? "";
    if ($_SERVER["REQUEST_METHOD"] !== "POST" || !is_string($token) || !hash_equals(csrf_token(), $token)) {
        $separador = str_contains($redireccion, "?") ? "&" : "?";
        header("Location: " . $redireccion . $separador . "error=" . urlencode("La solicitud no es válida o la sesión expiró. Intenta de nuevo."));
        exit();
    }
}

/** Inicia la sesión del usuario autenticado evitando la fijación de sesión. */
function iniciar_sesion_usuario(array $usuario): void
{
    session_regenerate_id(true);
    $_SESSION["identificacion"]   = $usuario["identificacion"];
    $_SESSION["nombre"]           = $usuario["nombre"];
    $_SESSION["primer_apellido"]  = $usuario["primer_apellido"];
    $_SESSION["tipo_usuario"]     = $usuario["tipo_usuario"];
}
