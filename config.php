<?php
// Parámetros de conexión para XAMPP
define('DB_HOST', 'localhost');
define('DB_USER', 'root'); // Usuario por defecto de XAMPP
define('DB_PASS', '');     // Clave por defecto de XAMPP
define('DB_NAME', 'smartlove_db');

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Establecer zona horaria si es necesario
    // $pdo->exec("SET time_zone = '+00:00';");

} catch (PDOException $e) {
    die("Error de conexión a la base de datos: " . $e->getMessage());
}

/**
 * Función auxiliar para generar el código de reserva (RF4, RF9)
 */
function generarCodigoReserva() {
    // Genera un prefijo (SL: Smart Love) y un número aleatorio de 4 dígitos
    return 'SL' . str_pad(mt_rand(1000, 9999), 4, '0', STR_PAD_LEFT);
}

// Iniciar sesión al comienzo de la mayoría de los archivos PHP
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function getFecha($fecha) {
    $fecha_new = date("d-m-Y", strtotime($fecha));
    return $fecha_new;
}

/**
 * Genera un código de reserva alfanumérico único.
 * @param int $length Longitud del código alfanumérico.
 * @return string Código único con prefijo 'RES-'.
 */
if (!function_exists('generarCodigoReserva')) {
    function generarCodigoReserva($length = 8) {
        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $code = '';
        // Genera 8 caracteres alfanuméricos aleatorios
        for ($i = 0; $i < $length; $i++) {
            $code .= $characters[rand(0, strlen($characters) - 1)];
        }
        return 'RES-' . $code;
    }
}
?>