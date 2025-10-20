<?php
// Configurar zona horaria para Bolivia
date_default_timezone_set('America/La_Paz');

// Configuración de conexión a la base de datos
$servidor = "localhost";
$usuario_bd = "root";
$password_bd = "";
$nombre_bd = "reservamesa";

try {
    $pdo = new PDO("mysql:host=$servidor;dbname=$nombre_bd;charset=utf8", $usuario_bd, $password_bd);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // También configurar la zona horaria en MySQL
    $pdo->exec("SET time_zone = '-04:00'"); // Bolivia es UTC-4
} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// Función para generar código único de reserva
function generarCodigoReserva() {
    return 'RES' . str_pad(rand(1, 999999), 6, '0', STR_PAD_LEFT);
}

// Función para verificar disponibilidad de mesa
function verificarDisponibilidad($pdo, $id_mesa, $fecha, $hora) {
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as reservas 
        FROM reservas 
        WHERE id_mesa = ? AND fecha_reserva = ? AND hora_reserva = ? AND estado = 'confirmada'
    ");
    $stmt->execute([$id_mesa, $fecha, $hora]);
    $resultado = $stmt->fetch();
    
    return $resultado['reservas'] == 0;
}

// Función para mostrar fecha/hora en formato boliviano
function fechaBoliviana($fecha) {
    return date('d/m/Y', strtotime($fecha));
}

function horaBoliviana($hora) {
    return date('H:i', strtotime($hora));
}

function fechaHoraBoliviana($datetime) {
    return date('d/m/Y H:i', strtotime($datetime));
}
?>