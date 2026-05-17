<?php
$host = "BBDD"; // Usamos el container_name que responde al ping
$user = "amegohostings";
$pass = "amego";
$db   = "amegohostingsdb";

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        global $host, $user, $pass, $db;
        try {
            // Añadimos el puerto y forzamos el charset
            $dsn = "mysql:host=$host;port=3306;dbname=$db;charset=utf8mb4";
            $pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                // Esto ayuda a que PHP no intente cosas raras con MySQL 8
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            header('Content-Type: application/json');
            // IMPORTANTE: Esto te dirá el error real en el recuadro rojo
            die(json_encode([
                "status" => "error", 
                "msg" => "Causa real: " . $e->getMessage()
            ]));
        }
    }
    return $pdo;
}

// Para scripts antiguos que usen $conexion
$conexion = @new mysqli($host, $user, $pass, $db, 3306);
if ($conexion->connect_error) {
    // Silencioso o log error
}
?>
