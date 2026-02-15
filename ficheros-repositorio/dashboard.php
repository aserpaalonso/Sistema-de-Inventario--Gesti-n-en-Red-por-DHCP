<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit();
}

//  limitar el acceso solo a admin:
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header('Location: panel_user.php');
    exit();
}

$busqueda = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : '';

$sql = "SELECT
            id,
            hostname,
            ip,
            cpu_modelo,
            ram_gb,
            so_version,
            usuarios_actuales,
            ultimos_usuarios,
            ultima_actualizacion
        FROM equipos";

if ($busqueda !== '') {
    $busqueda_like = '%' . $conn->real_escape_string($busqueda) . '%';
    $sql .= " WHERE hostname LIKE '$busqueda_like'
              OR ip LIKE '$busqueda_like'
              OR so_version LIKE '$busqueda_like'
              OR cpu_modelo LIKE '$busqueda_like'
              OR ultimos_usuarios LIKE '$busqueda_like'";
}

$sql .= " ORDER BY hostname ASC";

$result = $conn->query($sql);
if (!$result) {
    die('Error en consulta: ' . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario de equipos</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { margin-bottom: 10px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f0f0f0; }
        .topbar { margin-bottom: 10px; }
        .buscador { margin-top: 10px; }
        input[type="text"] { padding: 4px; width: 250px; }
        button, input[type="submit"] { padding: 4px 8px; }
    </style>
</head>
<body>
<div class="topbar">
    Usuario: <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong>
    | <a href="panel_user.php">Panel usuario</a>
    | <a href="logout.php">Cerrar sesión</a>
</div>

<h1>Inventario de equipos</h1>

<form method="get" class="buscador">
    <label for="busqueda">Buscar:</label>
    <input type="text" name="busqueda" id="busqueda"
           value="<?php echo htmlspecialchars($busqueda); ?>">
    <input type="submit" value="Filtrar">
</form>

<table>
    <tr>
        <th>ID</th>
        <th>Hostname</th>
        <th>IP</th>
        <th>CPU</th>
        <th>RAM (GB)</th>
        <th>SO</th>
        <th>Usuarios actuales</th>
        <th>Últimos usuarios</th>
        <th>Última actualización</th>
        <th>Acciones</th>
    </tr>
    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo (int)$row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['hostname']); ?></td>
                <td><?php echo htmlspecialchars($row['ip']); ?></td>
                <td><?php echo htmlspecialchars($row['cpu_modelo']); ?></td>
                <td><?php echo (int)$row['ram_gb']; ?></td>
                <td><?php echo htmlspecialchars($row['so_version']); ?></td>
                <td><?php echo (int)$row['usuarios_actuales']; ?></td>
                <td><?php echo htmlspecialchars($row['ultimos_usuarios']); ?></td>
                <td><?php echo htmlspecialchars($row['ultima_actualizacion']); ?></td>
                <td>
                    <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
                        <form method="post"
                              action="shutdown_cliente.php"
                              onsubmit="return confirm('¿Apagar el equipo <?php echo htmlspecialchars($row['hostname']); ?>?');"
                              style="display:inline;">
                            <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                            <button type="submit"
                                    style="background:#c00;color:#fff;border:none;padding:4px 8px;border-radius:3px;cursor:pointer;">
                                Apagar
                            </button>
                        </form>
                      <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="10">No hay registros que coincidan con el filtro.</td>
        </tr>
    <?php endif; ?>
</table>

</body>
</html>
<?php
$result->free();
$conn->close();
?>