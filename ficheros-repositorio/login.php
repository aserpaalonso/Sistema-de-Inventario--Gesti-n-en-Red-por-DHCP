<?php
// login.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require 'conexion.php';

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario  = trim($_POST['usuario'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($usuario !== '' && $password !== '') {
        // Buscar usuario
        $stmt = $conn->prepare(
            "SELECT id, password, rol, validado
             FROM usuarios
             WHERE usuario = ?"
        );
        if (!$stmt) {
            die("Error prepare (select): " . $conn->error);
        }

        $stmt->bind_param('s', $usuario);
        $stmt->execute();
        $stmt->bind_result($id, $hash, $rol, $validado);

        if ($stmt->fetch()) {
            if (password_verify($password, $hash)) {
                if ((int)$validado === 1) {
                    // Usuario validado, iniciar sesión
                    $_SESSION['usuario'] = $usuario;
                    $_SESSION['rol']     = $rol;
                    $_SESSION['id']      = $id;

                    if ($rol === 'admin') {
                        header('Location: panel_admin.php');
                    } else {
                        header('Location: panel_user.php');
                    }
                    exit();
                } else {
                    $mensaje = "Tu usuario aún no ha sido validado por el administrador.";
                }
            } else {
                $mensaje = "Contraseña incorrecta.";
            }
        } else {
            $mensaje = "Usuario no encontrado.";
        }

        $stmt->close();
    } else {
        $mensaje = "Rellena usuario y contraseña.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio de sesión</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { max-width: 400px; margin: 0 auto; }
        label { display: block; margin-top: 10px; }
        input[type="text"], input[type="password"] {
            width: 100%; padding: 8px; box-sizing: border-box;
        }
        button { margin-top: 15px; padding: 8px 16px; }
        .mensaje { color: red; margin-top: 10px; text-align: center; }
        .link-crear { text-align: center; margin-top: 10px; }
    </style>
</head>
<body>
<h1>Inicio de sesión</h1>

<?php if ($mensaje): ?>
    <div class="mensaje"><?php echo htmlspecialchars($mensaje); ?></div>
<?php endif; ?>

<form method="post" action="login.php">
    <label>
        Usuario:
        <input type="text" name="usuario" required>
    </label>
    <label>
        Contraseña:
        <input type="password" name="password" required>
    </label>
    <button type="submit">Entrar</button>
</form>

<div class="link-crear">
    <a href="crear_usuario.php">Crear cuenta</a>
</div>
</body>
</html>