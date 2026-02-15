<?php
// eliminar_usuario.php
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

// Procesar eliminación
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);

    // Opcional: impedir que el admin se elimine a sí mismo
    if ($id === (int)($_SESSION['id'])) {
        $mensaje = 'No puedes eliminar tu propio usuario mientras estás logueado.';
    } else {
        $stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
        if (!$stmt) {
            die('Error prepare (delete): ' . $conn->error);
        }
        $stmt->bind_param('i', $id);
        if ($stmt->execute()) {
            $mensaje = 'Usuario eliminado correctamente.';
        } else {
            $mensaje = 'Error al eliminar usuario: ' . $stmt->error;
        }
        $stmt->close();
    }
}

//   lista de usuarios  
$result = $conn->query("SELECT id, usuario, rol, validado FROM usuarios WHERE usuario <> 'admin' ORDER BY usuario ASC");
if (!$result) {
    die('Error en consulta: ' . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar usuarios</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f0f0f0; }
        .mensaje { margin-top: 10px; color: green; }
        .error { margin-top: 10px; color: red; }
        .topbar { margin-bottom: 10px; }
        form { margin: 0; }
        button { padding: 4px 8px; }
    </style>
</head>
<body>
<div class="topbar">
    Administrador: <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong>
    | <a href="panel_admin.php">Volver al panel admin</a>
    | <a href="logout.php">Cerrar sesión</a>
</div>

<h1>Eliminar usuarios</h1>

<?php if ($mensaje): ?>
    <div class="mensaje"><?php echo htmlspecialchars($mensaje); ?></div>
<?php endif; ?>

<table>
    <tr>
        <th>ID</th>
        <th>Usuario</th>
        <th>Rol</th>
        <th>Validado</th>
        <th>Acción</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo (int)$row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['usuario']); ?></td>
            <td><?php echo htmlspecialchars($row['rol']); ?></td>
            <td><?php echo (int)$row['validado']; ?></td>
            <td>
                <form method="post" onsubmit="return confirm('¿Seguro que quieres eliminar este usuario?');">
                    <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                    <button type="submit">Eliminar</button>
                </form>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
<?php
$result->free();