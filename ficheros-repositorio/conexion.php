<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$servidor     = 'localhost';
$usuarioBD    = 'inventario_user';
$contrasenaBD = 'PasswordSegural123';
$baseDatos    = 'inventario';

$conn = new mysqli($servidor, $usuarioBD, $contrasenaBD, $baseDatos);

if ($conn->connect_error) {
    die('Error de conexión (' . $conn->connect_errno . '): ' . $conn->connect_error);
}
?>