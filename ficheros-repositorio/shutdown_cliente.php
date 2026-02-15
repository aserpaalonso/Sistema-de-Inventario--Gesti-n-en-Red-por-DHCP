<?php
// shutdown_cliente.php
session_start();
require 'conexion.php';

//   Comprobar sesión y permisos
if (!isset($_SESSION['usuario'])) {
    http_response_code(403);
    exit('No autorizado');
}

// Solo admin puede apagar equipos (ajusta  el rol)
if ($_SESSION['rol'] !== 'admin') {
    http_response_code(403);
    exit('No tienes permisos para apagar equipos.');
}

// Solo aceptamos POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido');
}

if (empty($_POST['id'])) {
    http_response_code(400);
    exit('Falta ID de equipo');
}

$id = (int) $_POST['id'];

//   Buscar equipo en  BD
$stmt = $conn->prepare("SELECT ip, hostname FROM equipos WHERE id = ?");
if (!$stmt) {
    http_response_code(500);
    exit('Error en prepare: ' . $conn->error);
}
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    http_response_code(404);
    exit('Equipo no encontrado');
}

$equipo = $res->fetch_assoc();
$ip = $equipo['ip'];
$hostname = $equipo['hostname'];

$stmt->close();
$conn->close();

//  Ejecutar apagado vía SSH
 
$sshUser = 'remoto';                         // usuario creado por agente.sh en el cliente
$sshKey  = '/var/www/.ssh/id_ed25519';      // clave   
$shutdownCmd = 'sudo /sbin/shutdown -h now';
// Construimos comando SSH:
// -o StrictHostKeyChecking=no: evita bloqueo si aún no está en known_hosts
// & al final: que no bloquee la petición web
$cmd = sprintf(
    'ssh -i /var/www/.ssh/id_ed25519 vboxuser@192.168.10.100 "sudo /usr/sbin/shutdown -h now"',
    escapeshellarg($sshKey),
    escapeshellarg($sshUser),
    escapeshellarg($ip),
    escapeshellarg($shutdownCmd)
);

// Ejecutar
exec($cmd);

//   Respuesta  
 echo 'Se ha enviado la orden de apagado al equipo ' .
     htmlspecialchars($hostname) . ' (' . htmlspecialchars($ip) . ').';
