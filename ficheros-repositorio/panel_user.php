<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit();
}

if ($_SESSION['rol'] !== 'lectura' && $_SESSION['rol'] !== 'usuario') {
    header('Location: panel_admin.php');
    exit();
}

$usuario = $_SESSION['usuario']; // ej: vboxuser

// ultimos_usuarios es JSON tipo ["vboxuser","otro"]
$sql = "
    SELECT hostname,
           ip,
           so_version,
           usuarios_actuales,
           ultimos_usuarios,
           ultima_actualizacion
    FROM equipos
    WHERE ultimos_usuarios LIKE CONCAT('%\"', ?, '\"%')
    ORDER BY ultima_actualizacion DESC
    LIMIT 50
";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die('Error prepare: ' . $conn->error);
}
$stmt->bind_param('s', $usuario);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang=\"es\">
<head>
    <meta charset=\"UTF-8\">
    <title>Panel de Usuario</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f0f0f0; }
        .topbar { margin-bottom: 10px; }
        .topbar a { margin-left: 10px; }
    </style>
</head>
<body>
<div class=\"topbar\">
    Usuario: <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong>
    | <a href="index.php">Inicio</a>
    | <a href="logout.php">Cerrar sesión</a>
</div>

<h1>Panel de Usuario</h1>
<p>Aquí puedes ver los equipos en los que has iniciado sesión <em>( ultimos usuarios</em>).</p>
</tr>
    <?php endif; ?>
</table>

</body>
</html>
<?php
$stmt->close();
$conn->close();
?>

