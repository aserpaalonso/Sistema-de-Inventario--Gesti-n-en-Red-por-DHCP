?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require 'conexion.php';

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario  = trim($_POST['usuario'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $rol      = $_POST['rol'] ?? 'lectura';

    if ($usuario !== '' && $password !== '') {

        // 1. Comprobar si el usuario ya existe
        $check = $conn->prepare("SELECT COUNT(*) FROM usuarios WHERE usuario = ?");
        if (!$check) {
            die("Error prepare (check): " . $conn->error);
        }

        $check->bind_param('s', $usuario);
        $check->execute();
        $check->bind_result($count);
        $check->fetch();
        $check->close();

        if ($count > 0) {
            $mensaje = "El usuario '$usuario' ya existe. Elige otro nombre.";
        } else {

            //   Hash seguro
            $hash = password_hash($password, PASSWORD_DEFAULT);

            //   usuario con validado = 0
            $stmt = $conn->prepare(
                "INSERT INTO usuarios (usuario, password, rol, validado) VALUES (?, ?, ?, 0)"
            );

            if (!$stmt) {
                die("Error prepare (insert): " . $conn->error);
            }

            $stmt->bind_param('sss', $usuario, $hash, $rol);

            if ($stmt->execute()) {
                $mensaje = "Usuario creado correctamente, pendiente de validación.";
            } else {
                $mensaje = "Error al crear usuario: " . $stmt->error;
            }

            $stmt->close();
        }

    } else {
        $mensaje = "Rellena usuario y contraseña";
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Crear usuario</title>
</head>
<body>
  <h1>Crear usuario</h1>

  <?php if ($mensaje): ?>
    <p><?php echo htmlspecialchars($mensaje); ?></p>
  <?php endif; ?>

  <form method="post" action="crear_usuario.php">
    <label>Usuario:
      <input type="text" name="usuario" required>
    </label><br><br>

    <label>Contraseña:
      <input type="password" name="password" required>
    </label><br><br>

    <label>Rol:
      <select name="rol">
        <option value="lectura">lectura</option>
        <option value="admin">admin</option>
      </select>
    </label><br><br>

    <button type="submit">Crear</button>
  </form>

  <p><a href="login.php">Volver al inicio de sesión</a></p>

</body>
</html>
