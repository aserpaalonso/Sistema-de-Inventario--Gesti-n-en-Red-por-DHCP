<?php
// logout.php
session_start();

// Elimina todas conexion de sesión
$_SESSION = [];

// Destruir la sesión
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();

// Volver a la página de inicio
header('Location: index.php');
exit();