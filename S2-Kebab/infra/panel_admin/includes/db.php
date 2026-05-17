<?php
// ============================================================
//  AMEGO HOSTINGS — Configuración de Base de Datos
//  Credenciales en sync con podman-compose.yml
// ============================================================
define('DB_HOST',    'db-amego');
define('DB_USER',    'amegohostings');
define('DB_PASS',    'amego');
define('DB_NAME',    'amegohostingsdb');
define('DB_CHARSET', 'utf8mb4');

function conectar(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $opciones = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $opciones);
        } catch (PDOException $e) {
            die("<div style='color:white;background:#c41e1e;padding:20px;font-family:sans-serif;border-radius:6px;margin:20px'>
                    <h2>❌ Error de conexión a la base de datos</h2>
                    <p><b>Host:</b> " . DB_HOST . " &nbsp;|&nbsp; <b>BD:</b> " . DB_NAME . "</p>
                    <p><b>Detalle:</b> " . htmlspecialchars($e->getMessage()) . "</p>
                    <p>Comprueba que el contenedor <b>BBDD</b> esté activo con <code>podman ps</code>.</p>
                 </div>");
        }
    }
    return $pdo;
}

$pdo = conectar();
