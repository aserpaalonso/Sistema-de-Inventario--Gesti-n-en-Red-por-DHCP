<?php
// index.php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio - Inventario</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .contenedor { max-width: 600px; margin: 0 auto; text-align: center; }
        .reloj { font-size: 2em; margin: 20px 0; }
        a.boton { display: inline-block; padding: 10px 20px; background: #007bff; color: #fff; text-decoration: none; border-radius: 4px;>
        a.boton:hover { background: #0056b3; }
    </style>
    <script>
        function actualizarReloj() {
            const ahora = new Date();
            const opciones = { hour: '2-digit', minute: '2-digit', second: '2-digit' };
            const hora = ahora.toLocaleTimeString('es-ES', opciones);
            document.getElementById('reloj').textContent = hora;
        }
        setInterval(actualizarReloj, 1000);
        window.onload = actualizarReloj;
    </script>
</head>
<body>
<div class="contenedor">
    <h1>Sistema de Inventario</h1>

    <div class="reloj" id="reloj"></div>

    <?php if (isset($_SESSION['usuario'])): ?>
        <p>Sesión iniciada como <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong>.</p>
        <?php if ($_SESSION['rol'] === 'admin'): ?>
            <p><a class="boton" href="panel_admin.php">Ir al panel de administrador</a></p>
        <?php else: ?>
            <p><a class="boton" href="panel_user.php">Ir al panel de usuario</a></p>
        <?php endif; ?>
        <p><a href="logout.php">Cerrar sesión</a></p>
    <?php else: ?>
        <p><a class="boton" href="login.php">Iniciar sesión</a></p>
    <?php endif; ?>
</div>
</body>
</html>