<?php
require_once __DIR__ . '/includes/db.php';
session_start();
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $stmt = $pdo->prepare("SELECT * FROM PERSONA WHERE Nombre_Apellido = ? AND password = ?");
    $stmt->execute([$user, $pass]);
    $usuario = $stmt->fetch();
    if ($usuario) {
        $_SESSION['admin'] = $usuario['Nombre_Apellido'];
        header("Location: index.php");
        exit();
    } else {
        $error = "Usuario o contraseña incorrectos";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login · Amego Hostings</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Oswald:wght@300;400;600;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary:   #c41e1e;
            --primary-d: #8b0000;
            --primary-m: #e03030;
            --gold:      #e8b84b;
            --gold-lt:   #f5d98a;
            --dark:      #121212;
            --card-bg:   #1e1e1e;
            --card-bd:   #2d2d2d;
            --text:      #e0e0e0;
            --muted:     #888;
        }
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Lato', sans-serif;
            background: var(--dark);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            z-index: 0;
            background:
                radial-gradient(ellipse 70% 60% at 15% 50%, rgba(196,30,30,.22) 0%, transparent 55%),
                radial-gradient(ellipse 50% 50% at 85% 20%, rgba(232,184,75,.09) 0%, transparent 55%),
                radial-gradient(ellipse 40% 40% at 80% 90%, rgba(139,0,0,.15) 0%, transparent 55%);
        }
        body::after {
            content: '';
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            background-image: repeating-linear-gradient(-55deg, transparent, transparent 50px, rgba(232,184,75,.018) 50px, rgba(232,184,75,.018) 51px);
        }
        .login-wrap {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 420px;
            padding: 1.5rem;
            animation: fadeUp .55s ease both;
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .card {
            background: var(--card-bg);
            border: 1px solid var(--card-bd);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(0,0,0,.65), 0 0 0 1px rgba(255,255,255,.04) inset;
        }
        .card-top {
            background: linear-gradient(135deg, var(--primary-d) 0%, var(--primary) 100%);
            padding: 2rem 2rem 1.5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .card-top::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: repeating-linear-gradient(-55deg, transparent, transparent 30px, rgba(255,255,255,.04) 30px, rgba(255,255,255,.04) 31px);
        }
        .card-top::after {
            content: '';
            position: absolute;
            bottom: -40px; right: -40px;
            width: 140px; height: 140px;
            border-radius: 50%;
            background: rgba(255,255,255,.06);
            pointer-events: none;
        }
        .logo-wrap {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: .8rem;
        }
        /* mix-blend-mode multiply hace desaparecer el fondo blanco del logo sobre el rojo */
        .logo-wrap img {
            width: 140px;
            height: 140px;
            object-fit: contain;
            mix-blend-mode: multiply;
            animation: logoFloat 5s ease-in-out infinite;
        }
        @keyframes logoFloat {
            0%, 100% { transform: translateY(0); }
            50%       { transform: translateY(-7px); }
        }
        .card-subtitle {
            position: relative;
            z-index: 1;
            font-family: 'Oswald', sans-serif;
            font-size: .72rem;
            font-weight: 400;
            letter-spacing: .22em;
            text-transform: uppercase;
            color: rgba(255,255,255,.75);
        }
        .card-body { padding: 2rem 2rem 2.2rem; }
        .section-label {
            font-family: 'Oswald', sans-serif;
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 1.4rem;
            display: flex;
            align-items: center;
            gap: .6rem;
        }
        .section-label::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, rgba(232,184,75,.4), transparent);
        }
        .form-group { margin-bottom: 1.2rem; }
        label {
            display: block;
            font-family: 'Oswald', sans-serif;
            font-size: .74rem;
            font-weight: 600;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: .45rem;
        }
        .input-wrap { position: relative; }
        .input-icon {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1rem;
            pointer-events: none;
            opacity: .55;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            background: #252525;
            border: 1px solid #3a3a3a;
            border-radius: 8px;
            color: var(--text);
            font-family: 'Lato', sans-serif;
            font-size: .95rem;
            padding: .75rem 1rem .75rem 2.6rem;
            transition: border-color .2s, background .2s, box-shadow .2s;
            outline: none;
        }
        input[type="text"]:focus, input[type="password"]:focus {
            border-color: var(--gold);
            background: #2d2d2d;
            box-shadow: 0 0 0 3px rgba(232,184,75,.12);
        }
        input::placeholder { color: #555; }
        .alert-error {
            background: rgba(196,30,30,.18);
            border: 1px solid rgba(196,30,30,.45);
            border-radius: 8px;
            color: #ff7b7b;
            font-size: .84rem;
            padding: .7rem 1rem;
            margin-bottom: 1.2rem;
            display: flex;
            align-items: center;
            gap: .5rem;
            animation: shake .35s ease;
        }
        @keyframes shake {
            0%,100% { transform: translateX(0); }
            25%      { transform: translateX(-6px); }
            75%      { transform: translateX(6px); }
        }
        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, var(--primary), var(--primary-d));
            color: #fff;
            font-family: 'Oswald', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            border: none;
            border-radius: 8px;
            padding: .85rem 1.5rem;
            cursor: pointer;
            transition: all .2s;
            box-shadow: 0 6px 22px rgba(196,30,30,.38);
            margin-top: .3rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .6rem;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, var(--primary-m), var(--primary));
            transform: translateY(-2px);
            box-shadow: 0 10px 32px rgba(196,30,30,.55);
        }
        .btn-login:active { transform: translateY(0); }
        .card-foot {
            padding: .9rem 2rem 1rem;
            border-top: 1px solid #252525;
            text-align: center;
            font-size: .74rem;
            color: #444;
            font-weight: 300;
        }
        .card-foot span { color: var(--gold); opacity: .6; }
    </style>
</head>
<body>
<div class="login-wrap">
    <div class="card">
        <div class="card-top">
            <div class="logo-wrap">
                <img src="data:image/png;base64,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" alt="Amego Hostings">
            </div>
            <div class="card-subtitle">Panel de Administración</div>
        </div>
        <div class="card-body">
            <div class="section-label">Acceso Restringido</div>
            <?php if ($error): ?>
            <div class="alert-error">
                <span>⚠️</span> <?php echo htmlspecialchars($error); ?>
            </div>
            <?php endif; ?>
            <form method="POST" autocomplete="off">
                <div class="form-group">
                    <label for="username">Usuario</label>
                    <div class="input-wrap">
                        <span class="input-icon">👤</span>
                        <input type="text" id="username" name="username" placeholder="amegohostings" required autocomplete="username">
                    </div>
                </div>
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <div class="input-wrap">
                        <span class="input-icon">🔑</span>
                        <input type="password" id="password" name="password" placeholder="••••••••" required autocomplete="current-password">
                    </div>
                </div>
                <button type="submit" class="btn-login">
                    <span>Entrar</span>
                    <span>→</span>
                </button>
            </form>
        </div>
        <div class="card-foot">
            © 2026 <span>Amego Hostings</span> · Soria · Software 100% libre
        </div>
    </div>
</div>
</body>
</html>
