<?php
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

$mensaje = '';

// Valida o rechazar usuarios por el adminnistrator
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['validar'])) {
        $id = intval($_POST['id']);
        $sql = "UPDATE usuarios SET validado = 1 WHERE id = $id";
        if ($conn->query($sql)) {
            $mensaje = "Usuario validado correctamente.";
        } else {
            $mensaje = "Error al validar usuario.";
        }
    } elseif (isset($_POST['rechazar'])) {
        $id = intval($_POST['id']);
        $sql = "DELETE FROM usuarios WHERE id = $id";
        if ($conn->query($sql)) {
            $mensaje = "Usuario eliminado.";
        } else {
            $mensaje = "Error al eliminar usuario.";
        }
    }
}

// Ccrgar listdo de usuarios pendientes de validacion por el admin
$sql_lista = "SELECT id, usuario, rol FROM usuarios WHERE validado = 0";
$result = $conn->query($sql_lista);
if (!$result) {
    die('Error en consulta: ' . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Validar usuarios</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid <?php echo '#ccc'; ?>; padding: 8px; text-align: left; }
        th { background: #f0f0f0; }
        .mensaje { margin-top: 10px; color: green; }
        .error { margin-top: 10px; color: red; }
        .topbar { margin-bottom: 10px; }
        form { margin: 0; display: inline; }
        button { padding: 4px 8px; }
    </style>
</head>
<body>

<div class="topbar">
    Administrador: <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong>
    | <a href="panel_admin.php">Volver al panel admin</a>
    | <a href="logout.php">Cerrar sesión</a>
</div>

<h1>Validar usuarios</h1>

<?php if ($mensaje): ?>
    <div class="mensaje"><?php echo htmlspecialchars($mensaje); ?></div>
<?php endif; ?>

<table>
    <tr>
        <th>ID</th>
        <th>Usuario</th>
        <th>Rol</th>
        <th>Acciones</th>
    </tr>

    <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo (int)$row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['usuario']); ?></td>
                <td><?php echo htmlspecialchars($row['rol']); ?></td>
                <td>
                    <form method="post">
                        <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                        <button type="submit" name="validar">Validar</button>
                    </form>
                    <form method="post">
                        <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                        <button type="submit" name="rechazar">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="4">No hay usuarios pendientes.</td></tr>
    <?php endif; ?>
</table>

</body>
</html>