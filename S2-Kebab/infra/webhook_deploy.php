<?php
/**
 * AMEGO HOSTINGS - Webhook de Deploy
 *
 * Este archivo va en el SERVIDOR (s2-kebab), NO dentro del contenedor web.
 * Ejemplo de ubicación: /root/amego-infra/webhook_deploy.php
 *
 * Arrancar un servidor PHP mínimo para escucharlo:
 *   php -S 127.0.0.1:9000 /root/amego-infra/webhook_deploy.php
 *
 * O mejor, con un servicio systemd (ver webhook_deploy.service al final).
 */

// ── CONFIG ────────────────────────────────────────────────────
define('SECRET',       'xK9#mP2$qL7nRv4'); // igual que en api.php
define('DEPLOY_SCRIPT','/root/amego-infra/deploy_cliente.sh');
define('PORT_START',   8100);   // primer puerto a asignar
define('PORT_END',     8999);   // último puerto a asignar
define('LOG_FILE',     '/root/amego-infra/logs_deploy/deploy.log');

// ── HELPERS ───────────────────────────────────────────────────
function responder(int $code, string $msg): void {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode(['ok' => $code === 200, 'msg' => $msg]);
    exit;
}

function log_deploy(string $msg): void {
    $ts = date('Y-m-d H:i:s');
    file_put_contents(LOG_FILE, "[$ts] $msg\n", FILE_APPEND);
}

function puerto_libre(): ?int {
    // Leer puertos ya en uso por Podman
    $output = shell_exec("podman ps --format '{{.Ports}}' 2>/dev/null") ?? '';
    preg_match_all('/0\.0\.0\.0:(\d+)->/', $output, $m);
    $usados = array_map('intval', $m[1]);

    for ($p = PORT_START; $p <= PORT_END; $p++) {
        if (!in_array($p, $usados)) return $p;
    }
    return null; // sin puertos libres
}

// ── VALIDACIÓN ────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(405, 'Método no permitido');
}

$raw  = file_get_contents('php://input');
$data = json_decode($raw, true);

if (empty($data['secret']) || $data['secret'] !== SECRET) {
    log_deploy("ACCESO DENEGADO - secret inválido");
    responder(403, 'No autorizado');
}

$subdominio = preg_replace('/[^a-z0-9\-]/', '', strtolower($data['subdominio'] ?? ''));
if (strlen($subdominio) < 2 || strlen($subdominio) > 50) {
    responder(400, 'Subdominio inválido');
}

// ── ASIGNAR PUERTO LIBRE ──────────────────────────────────────
$puerto = puerto_libre();
if ($puerto === null) {
    log_deploy("ERROR: Sin puertos libres para $subdominio");
    responder(500, 'No hay puertos disponibles');
}

// ── EJECUTAR DEPLOY ───────────────────────────────────────────
$script = escapeshellarg(DEPLOY_SCRIPT);
$sub    = escapeshellarg($subdominio);
$prt    = escapeshellarg((string)$puerto);
$cmd    = "bash $script $sub $prt >> " . LOG_FILE . " 2>&1 &";

log_deploy("Iniciando deploy: subdominio=$subdominio puerto=$puerto");
exec($cmd);

responder(200, "Deploy iniciado: $subdominio en puerto $puerto");
?>
