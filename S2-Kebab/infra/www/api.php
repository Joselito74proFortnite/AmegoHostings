<?php

/**
 * AMEGO HOSTINGS - API (CORREGIDA)
 */

$host = "BBDD";
$user = "amegohostings";
$pass = "amego";
$db   = "amegohostingsdb";

session_start();

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit(0); }

// ── CONEXIÓN ──────────────────────────────────────────────────
require_once 'config.php';

// ── UTILIDADES ────────────────────────────────────────────────
function body() { return json_decode(file_get_contents('php://input'), true) ?? []; }
function ok($d)  { echo json_encode(array_merge(['ok' => true, 'status' => 'ok'], $d)); exit; }
function err($m) { echo json_encode(['ok' => false, 'status' => 'error', 'msg' => $m]); exit; }

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'registro':        registro();        break;
    case 'login':           login();           break;
    case 'check_session':   
    case 'sesion':          check_sesion();    break;
    case 'logout':          logout();          break;
    case 'listar_menus':    listar_menus();    break;
    case 'listar_extras':   listar_extras();   break;
    case 'listar_ofertas':  listar_ofertas();  break;
    case 'crear_pedido':    crear_pedido();    break;
    case 'pago_confirmar':  pago_confirmar();  break;
    case 'mis_pedidos':      mis_pedidos();     break;
    default: err('Acción no válida');
}

// ── AUTH ──────────────────────────────────────────────────────

function registro(): void {
    $d = body();
    if (empty($d['nombre']) || empty($d['email']) || empty($d['pass'])) {
        err('Faltan datos: rellena nombre, email y contraseña.');
    }
    try {
        $pdo = db();
        $stmt = $pdo->prepare("SELECT id_usuario FROM usuarios WHERE email = ?");
        $stmt->execute([$d['email']]);
        if ($stmt->fetch()) { err('Este email ya está registrado.'); }

        $sql  = "INSERT INTO usuarios (nombre, email, password_hash) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $resultado = $stmt->execute([$d['nombre'], $d['email'], $d['pass']]);

        if ($resultado) { ok(['msg' => '¡Cuenta creada!']); } else { err('No se pudo guardar.'); }
    } catch (PDOException $e) { err('Error DB: ' . $e->getMessage()); }
}

function login(): void {
    $d = body();
    $password = $d['password'] ?? $d['pass'] ?? '';
    if (empty($d['email']) || empty($password)) { err('Introduce email y contraseña.'); }
    try {
        $pdo  = db();
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$d['email']]);
        $u = $stmt->fetch();
        if ($u && $password === $u['password_hash']) {
            $_SESSION['user_id']    = $u['id_usuario'];
            $_SESSION['user_name']  = $u['nombre'];
            $_SESSION['user_email'] = $u['email'];
            ok(['nombre' => $u['nombre'], 'email' => $u['email']]);
        } else { err('Credenciales incorrectas.'); }
    } catch (Exception $e) { err('Error login.'); }
}

function check_sesion(): void {
    if (isset($_SESSION['user_id'])) {
        ok(['logueado' => true, 'nombre' => $_SESSION['user_name'], 'email' => $_SESSION['user_email'] ?? '']);
    } else { ok(['logueado' => false]); }
}

function logout(): void { session_destroy(); ok(['msg' => 'Sesión cerrada']); }

function listar_menus(): void {
    try { $rows = db()->query("SELECT * FROM menus WHERE activo = 1 ORDER BY id_menu")->fetchAll(); ok(['data' => $rows]); } 
    catch (Exception $e) { err($e->getMessage()); }
}

function listar_extras(): void {
    try { $rows = db()->query("SELECT * FROM extras WHERE activo = 1 ORDER BY id_extra")->fetchAll(); ok(['data' => $rows]); } 
    catch (Exception $e) { err($e->getMessage()); }
}

function listar_ofertas(): void {
    try { $rows = db()->query("SELECT * FROM ofertas WHERE activo = 1 AND (fecha_fin IS NULL OR fecha_fin >= CURDATE()) ORDER BY id_oferta")->fetchAll(); ok(['data' => $rows]); } 
    catch (Exception $e) { err($e->getMessage()); }
}

// ── PEDIDOS Y PAGO ───────────────────────────────────────────

function crear_pedido(): void {
    if (!isset($_SESSION['user_id'])) { err('Debes iniciar sesión.'); }
    $d      = body();
    $menus  = $d['menus']  ?? [];
    $extras = $d['extras'] ?? [];
    if (empty($menus) && empty($extras)) { err('Cesta vacía.'); }

    $pdo = db();
    try {
        $pdo->beginTransaction();
        $total = 0;
        foreach ($menus as $item) {
            $row = $pdo->prepare("SELECT precio FROM menus WHERE id_menu = ?");
            $row->execute([$item['id_menu']]);
            $m = $row->fetch();
            if ($m) $total += $m['precio'] * ($item['cantidad'] ?? 1);
        }
        foreach ($extras as $item) {
            $row = $pdo->prepare("SELECT precio FROM extras WHERE id_extra = ?");
            $row->execute([$item['id_extra']]);
            $e = $row->fetch();
            if ($e) $total += $e['precio'] * ($item['cantidad'] ?? 1);
        }

        // LÓGICA DE PUERTO DINÁMICO
        // Buscamos el último puerto usado o empezamos en 8100
        $stmtP = $pdo->query("SELECT MAX(puerto) as ultimo FROM pedidos WHERE puerto IS NOT NULL");
        $resP = $stmtP->fetch();
        $nuevo_puerto = ($resP['ultimo']) ? (int)$resP['ultimo'] + 1 : 8100;

        $stmt = $pdo->prepare("INSERT INTO pedidos (id_usuario, total, estado, puerto) VALUES (?, ?, 'pendiente', ?)");
        $stmt->execute([$_SESSION['user_id'], $total, $nuevo_puerto]);
        $id_pedido = (int)$pdo->lastInsertId();

        foreach ($menus as $item) {
            $stmt = $pdo->prepare("INSERT INTO pedido_menus (id_pedido, id_menu, cantidad) VALUES (?, ?, ?)");
            $stmt->execute([$id_pedido, $item['id_menu'], $item['cantidad'] ?? 1]);
        }
        foreach ($extras as $item) {
            $stmt = $pdo->prepare("INSERT INTO pedido_extras (id_pedido, id_extra, cantidad) VALUES (?, ?, ?)");
            $stmt->execute([$id_pedido, $item['id_extra'], $item['cantidad'] ?? 1]);
        }

        $subdominio = preg_replace('/[^a-z0-9\-]/', '', strtolower($d['subdominio'] ?? ''));
        if ($subdominio) {
            $stmt = $pdo->prepare("UPDATE pedidos SET subdominio = ? WHERE id_pedido = ?");
            $stmt->execute([$subdominio, $id_pedido]);
        }

        $pdo->commit();
        ok(['id_pedido' => $id_pedido, 'total' => number_format($total, 2, '.', ''), 'promo' => $total >= 20]);
    } catch (Exception $e) { $pdo->rollBack(); err($e->getMessage()); }
}

function pago_confirmar(): void {
    if (!isset($_SESSION['user_id'])) { err('Inicia sesión.'); }
    $d = body();
    try {
        $pdo  = db();
        $stmt = $pdo->prepare("UPDATE pedidos SET estado = 'pagado' WHERE id_pedido = ? AND id_usuario = ?");
        $stmt->execute([$d['id_pedido'], $_SESSION['user_id']]);
        if ($stmt->rowCount() === 0) { err('Pedido no encontrado.'); }

        $row = $pdo->prepare("SELECT total, subdominio, puerto FROM pedidos WHERE id_pedido = ?");
        $row->execute([$d['id_pedido']]);
        $pedido = $row->fetch();

        if (!empty($pedido['subdominio']) && !empty($pedido['puerto'])) {
            disparar_deploy($pedido['subdominio'], $pedido['puerto']);
        }
        ok(['promo' => ($pedido['total'] >= 20)]);
    } catch (Exception $e) { err($e->getMessage()); }
}

function mis_pedidos(): void {
    if (!isset($_SESSION['user_id'])) { err('Inicia sesión.'); }
    try {
        $pdo = db();
        $pedidos = $pdo->prepare("SELECT id_pedido, total, estado, fecha FROM pedidos WHERE id_usuario = ? ORDER BY fecha DESC");
        $pedidos->execute([$_SESSION['user_id']]);
        $rows = $pedidos->fetchAll();
        foreach ($rows as &$p) {
            $sm = $pdo->prepare("SELECT m.nombre, pm.cantidad FROM pedido_menus pm JOIN menus m ON m.id_menu = pm.id_menu WHERE pm.id_pedido = ?");
            $sm->execute([$p['id_pedido']]);
            $p['menus'] = $sm->fetchAll();
        }
        ok(['data' => $rows]);
    } catch (Exception $e) { err($e->getMessage()); }
}


// ── DEPLOY (CON PUERTO ENVIADO AL WEBHOOK) ──────────────────────

function disparar_deploy(string $subdominio, int $puerto): void {
    $webhook_url    = 'http://host.containers.internal:9000/webhook_deploy.php';
    $webhook_secret = 'xK9#mP2$qL7nRv4';

    $payload = json_encode([
        'secret'     => $webhook_secret,
        'subdominio' => $subdominio,
        'puerto'     => $puerto // Enviamos el puerto al webhook
    ]);

    $ctx = stream_context_create([
        'http' => [
            'method'  => 'POST',
            'header'  => "Content-Type: application/json\r\n",
            'content' => $payload,
            'timeout' => 10, // Aumentamos un poco el timeout por si el build tarda
        ]
    ]);

    // Usamos file_get_contents para llamar al webhook de forma silenciosa
    @file_get_contents($webhook_url, false, $ctx);
}
