<?php
// admin/session.php

// Iniciar la sesiÃ³n si no estÃ¡ ya iniciada.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Comprueba si hay un administrador logueado.
 *
 * @return bool True si estÃ¡ logueado, False si no.
 */
function is_logged_in() {
    return isset($_SESSION['admin_id']);
}

/**
 * Si no hay un administrador logueado, redirige a la pÃ¡gina de login.
 * Esta funciÃ³n debe llamarse al principio de cada pÃ¡gina protegida.
 */
function require_login() {
    if (!is_logged_in()) {
        // Guardar la URL a la que intentaban acceder para redirigirles despuÃ©s (opcional)
        // $_SESSION['return_to'] = $_SERVER['REQUEST_URI'];
        
        header('Location: index.php');
        exit();
    }
}

/**
 * Cierra la sesiÃ³n del administrador.
 */
function logout() {
    // Limpiar todas las variables de sesiÃ³n
    $_SESSION = [];

    // Borrar la cookie de sesiÃ³n
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }

    // Finalmente, destruir la sesiÃ³n
    session_destroy();
}

?>
