<?php
require_once 'auth.php';        // session_start() + protección
require_once 'includes/db.php'; // $pdo

// ── Detectar si la columna 'activo' existe en usuarios ───────────────────────
$tiene_activo = false;
try {
    $cols = $pdo->query("SHOW COLUMNS FROM usuarios LIKE 'activo'")->fetchAll();
    $tiene_activo = count($cols) > 0;
} catch (PDOException $e) {}

// ── Acciones AJAX ─────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
    header('Content-Type: application/json');

    // Cambiar estado activo/inactivo
    if ($_POST['accion'] === 'cambiar_estado' && $tiene_activo) {
        $id     = (int)$_POST['id'];
        $activo = $_POST['activo'] === '1' ? 1 : 0;
        try {
            $pdo->prepare("UPDATE usuarios SET activo = ? WHERE id_usuario = ?")
                ->execute([$activo, $id]);
            echo json_encode(['ok' => true]);
        } catch (PDOException $e) {
            echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
        }

    // Crear la columna activo en la tabla usuarios
    } elseif ($_POST['accion'] === 'crear_columna_activo') {
        try {
            $pdo->exec("ALTER TABLE usuarios ADD COLUMN activo TINYINT(1) NOT NULL DEFAULT 1");
            echo json_encode(['ok' => true]);
        } catch (PDOException $e) {
            echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
        }
    }
    exit();
}

// ── Cargar datos ──────────────────────────────────────────────────────────────
$usuarios  = [];
$total     = 0;
$activos   = 0;
$inactivos = 0;
$error_tabla = null;

try {
    $campos = $tiene_activo
        ? "id_usuario, nombre, email, fecha_registro, activo"
        : "id_usuario, nombre, email, fecha_registro";

    $usuarios = $pdo->query("SELECT $campos FROM usuarios ORDER BY fecha_registro DESC")->fetchAll();
    $total    = count($usuarios);

    if ($tiene_activo) {
        foreach ($usuarios as $u) {
            ($u['activo'] ?? 1) ? $activos++ : $inactivos++;
        }
    }
} catch (PDOException $e) {
    $error_tabla = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amego Hosting · Panel Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Oswald:wght@400;600;700&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #c41e1e;
            --dark:    #111111;
            --card:    #1a1a1a;
            --card2:   #202020;
            --border:  #2a2a2a;
            --text:    #e0e0e0;
            --muted:   #777777;
            --gold:    #e8b84b;
            --green:   #2ecc71;
            --red:     #e74c3c;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Lato', sans-serif;
            background: var(--dark);
            color: var(--text);
            min-height: 100vh;
        }

        /* HEADER */
        .header {
            background: linear-gradient(135deg, #0a0a0a, #1a1a1a);
            border-bottom: 3px solid var(--primary);
            padding: 16px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .logo {
            font-family: 'Bebas Neue', cursive;
            font-size: 1.9rem;
            letter-spacing: 3px;
        }
        .logo span { color: var(--primary); }

        .header-right { display: flex; align-items: center; gap: 28px; }

        .stat { text-align: center; }
        .stat-num {
            display: block;
            font-family: 'Oswald', sans-serif;
            font-size: 1.5rem;
            color: var(--gold);
            line-height: 1;
        }
        .stat-lbl { font-size: 0.62rem; text-transform: uppercase; letter-spacing: 1px; color: var(--muted); }

        .admin-name {
            font-size: 0.8rem;
            color: var(--muted);
            border-left: 1px solid #333;
            padding-left: 20px;
        }
        .admin-name b { color: var(--text); display: block; font-size: 0.9rem; }

        .btn-logout {
            background: var(--primary);
            color: white;
            padding: 8px 18px;
            text-decoration: none;
            font-family: 'Oswald', sans-serif;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-radius: 4px;
            transition: background 0.2s, transform 0.15s;
        }
        .btn-logout:hover { background: #8e1515; transform: scale(1.04); }

        /* CONTENIDO */
        .container { padding: 32px 40px; }

        /* AVISO columna faltante */
        .notice {
            background: #1a1600;
            border: 1px solid #4a3800;
            border-left: 4px solid var(--gold);
            border-radius: 6px;
            padding: 13px 18px;
            margin-bottom: 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }
        .notice p { font-size: 0.88rem; color: #c9a030; }
        .notice code {
            background: #2a2000;
            padding: 1px 6px;
            border-radius: 3px;
            font-size: 0.82rem;
        }
        .btn-gold {
            background: var(--gold);
            color: #111;
            border: none;
            padding: 8px 16px;
            font-family: 'Oswald', sans-serif;
            font-size: 0.82rem;
            text-transform: uppercase;
            border-radius: 4px;
            cursor: pointer;
            white-space: nowrap;
            transition: opacity 0.2s;
        }
        .btn-gold:hover { opacity: 0.85; }

        .notice-err {
            background: rgba(196,30,30,0.1);
            border-left-color: var(--red);
        }
        .notice-err p { color: #f08080; }

        /* CARD */
        .card {
            background: var(--card);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(0,0,0,0.5);
        }
        .card-header {
            background: var(--card2);
            padding: 16px 22px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .card-title {
            font-family: 'Oswald', sans-serif;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .search-box {
            background: #252525;
            border: 1px solid var(--border);
            border-radius: 4px;
            color: var(--text);
            padding: 7px 13px;
            font-family: 'Lato', sans-serif;
            font-size: 0.88rem;
            width: 220px;
            transition: border-color 0.2s;
        }
        .search-box:focus { outline: none; border-color: var(--gold); }
        .search-box::placeholder { color: var(--muted); }

        /* TABLA */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }

        thead th {
            background: #242424;
            padding: 12px 16px;
            font-family: 'Oswald', sans-serif;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--gold);
            text-align: left;
            white-space: nowrap;
        }
        tbody td {
            padding: 11px 16px;
            border-bottom: 1px solid var(--border);
            font-size: 0.9rem;
            vertical-align: middle;
        }
        tbody tr:hover { background: #1e1e1e; }
        tbody tr:last-child td { border-bottom: none; }

        .id-cell { color: var(--muted); font-size: 0.78rem; font-family: monospace; }
        .email-cell { color: #94b4d4; font-size: 0.85rem; }
        .date-cell { color: var(--muted); font-size: 0.82rem; white-space: nowrap; }

        /* SELECT ESTADO */
        .select-estado {
            appearance: none;
            -webkit-appearance: none;
            background: #252525;
            border: 1px solid var(--border);
            border-radius: 4px;
            color: var(--text);
            padding: 6px 26px 6px 10px;
            font-family: 'Lato', sans-serif;
            font-size: 0.83rem;
            cursor: pointer;
            width: 120px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath fill='%23e8b84b' d='M5 6L0 0h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 9px center;
            transition: border-color 0.2s;
        }
        .select-estado:focus { outline: none; border-color: var(--gold); }
        .select-estado:disabled { opacity: 0.35; cursor: not-allowed; }
        .select-estado.activo   { border-color: #27ae60; color: var(--green); }
        .select-estado.inactivo { border-color: #c0392b; color: var(--red);   }

        /* Dot indicador */
        .dot {
            display: inline-block;
            width: 6px; height: 6px;
            border-radius: 50%;
            margin-left: 5px;
            vertical-align: middle;
            opacity: 0;
            transition: opacity 0.3s;
        }
        .dot.show { opacity: 1; }
        .dot.ok  { background: var(--green); }
        .dot.err { background: var(--red); }

        /* Fila vacía */
        .empty td {
            text-align: center;
            color: var(--muted);
            padding: 50px;
            font-size: 0.95rem;
        }

        /* Toast */
        #toast {
            position: fixed;
            bottom: 26px; right: 26px;
            background: #1e1e1e;
            border-left: 4px solid var(--green);
            color: var(--text);
            padding: 11px 18px;
            border-radius: 6px;
            font-size: 0.85rem;
            box-shadow: 0 4px 16px rgba(0,0,0,0.5);
            opacity: 0;
            transform: translateY(10px);
            transition: opacity 0.3s, transform 0.3s;
            pointer-events: none;
            z-index: 999;
        }
        #toast.show { opacity: 1; transform: translateY(0); }
        #toast.err  { border-color: var(--red); }
    </style>
</head>
<body>

<!-- HEADER -->
<header class="header">
    <div class="logo">🚀 AMEGO<span>.</span>HOSTING</div>
    <div class="header-right">
        <div class="stat">
            <span class="stat-num"><?= $total ?></span>
            <span class="stat-lbl">Usuarios</span>
        </div>
        <?php if ($tiene_activo): ?>
        <div class="stat">
            <span class="stat-num" style="color:var(--green)"><?= $activos ?></span>
            <span class="stat-lbl">Activos</span>
        </div>
        <div class="stat">
            <span class="stat-num" style="color:var(--red)"><?= $inactivos ?></span>
            <span class="stat-lbl">Inactivos</span>
        </div>
        <?php endif; ?>
        <div class="admin-name">
            <span>Sesión</span>
            <b><?= htmlspecialchars($_SESSION['admin']) ?></b>
        </div>
        <a href="logout.php" class="btn-logout">Salir 🚪</a>
    </div>
</header>

<!-- CONTENIDO -->
<div class="container">

    <?php if ($error_tabla): ?>
    <div class="notice notice-err">
        <p>❌ Error al leer la tabla <code>usuarios</code>: <?= htmlspecialchars($error_tabla) ?></p>
    </div>
    <?php endif; ?>

    <?php if (!$tiene_activo): ?>
    <div class="notice" id="notice-activo">
        <p>
            ℹ️ La tabla <code>usuarios</code> no tiene la columna <code>activo</code> todavía.
            El desplegable aparece en modo vista previa.
            Pulsa el botón para añadirla a la base de datos (todos los usuarios quedarán como activos por defecto).
        </p>
        <button class="btn-gold" onclick="crearColumnaActivo()">Añadir columna activo</button>
    </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <span class="card-title">👥 Usuarios Registrados</span>
            <input class="search-box" type="text" id="searchInput" placeholder="🔍 Buscar por nombre o email…" oninput="filtrar()">
        </div>

        <div class="table-wrap">
            <table id="tabla">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Fecha Registro</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($usuarios)): ?>
                    <tr class="empty"><td colspan="5">No hay usuarios registrados.</td></tr>
                <?php else: ?>
                    <?php foreach ($usuarios as $u):
                        $id     = (int)$u['id_usuario'];
                        $nombre = htmlspecialchars($u['nombre']);
                        $email  = htmlspecialchars($u['email']);
                        $fecha  = $u['fecha_registro'] ? date('d/m/Y H:i', strtotime($u['fecha_registro'])) : '—';
                        $activo = isset($u['activo']) ? (int)$u['activo'] : 1;
                        $clase  = $activo ? 'activo' : 'inactivo';
                    ?>
                    <tr data-nombre="<?= strtolower($nombre) ?>" data-email="<?= strtolower($email) ?>">
                        <td class="id-cell">#<?= $id ?></td>
                        <td><b><?= $nombre ?></b></td>
                        <td class="email-cell"><?= $email ?></td>
                        <td class="date-cell"><?= $fecha ?></td>
                        <td>
                            <select
                                class="select-estado <?= $clase ?>"
                                data-id="<?= $id ?>"
                                <?= !$tiene_activo ? 'disabled title="Columna activo pendiente de crear"' : '' ?>
                                onchange="cambiarEstado(this)"
                            >
                                <option value="1" <?= $activo ? 'selected' : '' ?>>✔ Activo</option>
                                <option value="0" <?= !$activo ? 'selected' : '' ?>>✖ Inactivo</option>
                            </select>
                            <span class="dot" id="dot-<?= $id ?>"></span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="toast"></div>

<script>
// ── Cambiar estado AJAX ───────────────────────────────────────────────────────
function cambiarEstado(sel) {
    const id     = sel.dataset.id;
    const activo = sel.value;
    const dot    = document.getElementById('dot-' + id);

    sel.className = 'select-estado ' + (activo === '1' ? 'activo' : 'inactivo');
    dot.className = 'dot show';

    fetch('', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `accion=cambiar_estado&id=${id}&activo=${activo}`
    })
    .then(r => r.json())
    .then(d => {
        dot.className = 'dot show ' + (d.ok ? 'ok' : 'err');
        toast(d.ok ? '✔ Estado guardado' : '❌ ' + (d.error || 'Error'), !d.ok);
        setTimeout(() => dot.className = 'dot', 2200);
    })
    .catch(() => {
        dot.className = 'dot show err';
        toast('❌ Sin respuesta del servidor', true);
        setTimeout(() => dot.className = 'dot', 2200);
    });
}

// ── Crear columna activo ──────────────────────────────────────────────────────
function crearColumnaActivo() {
    if (!confirm('¿Añadir la columna activo (TINYINT) a la tabla usuarios?')) return;
    fetch('', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'accion=crear_columna_activo'
    })
    .then(r => r.json())
    .then(d => {
        if (d.ok) {
            toast('✔ Columna creada. Recargando…', false);
            setTimeout(() => location.reload(), 1400);
        } else {
            toast('❌ ' + (d.error || 'Error'), true);
        }
    });
}

// ── Búsqueda ──────────────────────────────────────────────────────────────────
function filtrar() {
    const q = document.getElementById('searchInput').value.toLowerCase();
    document.querySelectorAll('#tabla tbody tr[data-nombre]').forEach(tr => {
        const ok = tr.dataset.nombre.includes(q) || tr.dataset.email.includes(q);
        tr.style.display = ok ? '' : 'none';
    });
}

// ── Toast ─────────────────────────────────────────────────────────────────────
let _tt;
function toast(msg, err) {
    const el = document.getElementById('toast');
    clearTimeout(_tt);
    el.textContent = msg;
    el.className = 'show' + (err ? ' err' : '');
    _tt = setTimeout(() => el.className = '', 3000);
}
</script>
</body>
</html>
