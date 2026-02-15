<?php
// panel_admin.php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit();
}

if ($_SESSION['rol'] !== 'admin') {
    header('Location: panel_user.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administrador</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        ul { list-style-type: none; padding: 0; }
        li { margin: 8px 0; }
        a { text-decoration: none; color: #007bff; }
        a:hover { text-decoration: underline; }
        .topbar { margin-bottom: 10px; }
    </style>
</head>
<body>
<div class="topbar">
    Administrador: <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong>
    | <a href="index.php">Inicio</a>
    | <a href="logout.php">Cerrar sesión</a>
</div>

<h1>Panel de Administrador</h1>
<p>Desde aquí puedes gestionar usuarios y ver el inventario completo.</p>

<ul>
    <li><a href="validar_usuario.php">Validar usuarios pendientes   - Sin Activar -</a></li>
    <li><a href="eliminar_usuario.php">Eliminar usuarios    - Activados -</a></li>
    <li><a href="dashboard.php">Ver equipos conectados DHCP</a></li>
</ul>

</body>
</html>