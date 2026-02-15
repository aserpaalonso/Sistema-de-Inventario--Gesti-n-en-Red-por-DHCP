<?php
header('Content-Type: application/json');

$mysqli = new mysqli(
    'localhost',
    'inventario_user',
    'PasswordSegural123',
    'inventario'
);

if ($mysqli->connect_errno) {
    http_response_code(500);
    echo json_encode([
        'status'  => 'error',
        'message' => 'DB error: ' . $mysqli->connect_error
    ]);
    exit();
}

// Leer JSON del cuerpo
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    http_response_code(400);
    echo json_encode([
        'status'  => 'error',
        'message' => 'JSON inválido'
    ]);
    exit();
}

$hostname          = $input['hostname'] ?? null;
$ip                = $input['ip'] ?? null;
$cpu_modelo        = $input['cpu'] ?? null;
$ram_gb            = isset($input['ram_gb']) ? (int)$input['ram_gb'] : null;
$so_version        = $input['so_version'] ?? null;
$usuarios_actuales = isset($input['usuarios_actuales']) ? (int)$input['usuarios_actuales'] : 0;
$ultimos_usuarios  = isset($input['ultimos_usuarios'])
    ? json_encode($input['ultimos_usuarios'])
    : json_encode([]);

if (!$hostname || !$ip) {
    http_response_code(400);
    echo json_encode([
        'status'  => 'error',
        'message' => 'Faltan hostname o ip'
    ]);
    exit();
}

// Inserta y actualizar por hostname del equipo
$sql = "INSERT INTO equipos
        (hostname, ip, cpu_modelo, ram_gb, so_version,
         usuarios_actuales, ultimos_usuarios)
        VALUES (?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
          ip = VALUES(ip),
          cpu_modelo = VALUES(cpu_modelo),
          ram_gb = VALUES(ram_gb),
          so_version = VALUES(so_version),
          usuarios_actuales = VALUES(usuarios_actuales),
          ultimos_usuarios = VALUES(ultimos_usuarios),
          ultima_actualizacion = CURRENT_TIMESTAMP";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param(
"sssisis",
    $hostname,
    $ip,
    $cpu_modelo,
    $ram_gb,
    $so_version,
    $usuarios_actuales,
    $ultimos_usuarios
);

if (!$stmt->execute()) {
    http_response_code(500);
    echo json_encode([
        'status'  => 'error',
        'message' => 'Error al guardar: ' . $stmt->error
    ]);
    exit();
}

echo json_encode(['status' => 'ok']);