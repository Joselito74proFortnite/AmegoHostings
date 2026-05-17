<?php
session_start();

if (isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

require_once 'includes/db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email_input = trim($_POST['username'] ?? '');
    $pass_input  = $_POST['password'] ?? '';

    try {
        // La tabla 'usuarios' usa email + password_hash (bcrypt)
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ? LIMIT 1");
        $stmt->execute([$email_input]);
        $usuario = $stmt->fetch();
	
	if ($usuario && $pass_input === $usuario['password_hash'] && $usuario['email'] === 'soporte@amegohostings.es') {	
            $_SESSION['admin']    = $usuario['nombre'];
            $_SESSION['admin_id'] = $usuario['id_usuario'];
            header("Location: index.php");
            exit();
        } else {
            $error = "Tu usuario no esta autorizado para acceder a esta seccion";
        }
    } catch (PDOException $e) {
        $error = "Error de base de datos: " . $e->getMessage();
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
            --gold:      #e8b84b;
            --dark:      #111111;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Lato', sans-serif;
            background: var(--dark);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: white;
        }
        .card {
            background: #1a1a1a;
            padding: 44px 40px;
            border-radius: 8px;
            border-top: 4px solid var(--primary);
            box-shadow: 0 12px 40px rgba(0,0,0,0.6);
            width: 100%;
            max-width: 400px;
        }
        .logo {
            font-family: 'Bebas Neue', cursive;
            font-size: 2.2rem;
            text-align: center;
            letter-spacing: 3px;
            margin-bottom: 28px;
        }
        .logo span { color: var(--primary); }
        .form-group { margin-bottom: 16px; }
        label {
            display: block;
            margin-bottom: 6px;
            color: #777;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        input {
            width: 100%;
            padding: 12px 14px;
            background: #252525;
            border: 1px solid #333;
            color: white;
            border-radius: 4px;
            font-family: 'Lato', sans-serif;
            font-size: 0.95rem;
            transition: border-color 0.2s;
        }
        input:focus { border-color: var(--gold); outline: none; }
        .btn-login {
            width: 100%;
            padding: 13px;
            background: var(--primary);
            border: none;
            color: white;
            font-family: 'Oswald', sans-serif;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            border-radius: 4px;
            margin-top: 8px;
            transition: background 0.2s;
        }
        .btn-login:hover { background: var(--primary-d); }
        .alert {
            background: rgba(196,30,30,0.15);
            border: 1px solid var(--primary);
            color: #ff8888;
            padding: 10px 14px;
            border-radius: 4px;
            margin-bottom: 18px;
            font-size: 0.88rem;
        }
        .hint {
            margin-top: 18px;
            font-size: 0.78rem;
            color: #555;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="logo">AMEGO<span>.</span>ADMIN</div>

        <?php if ($error): ?>
            <div class="alert">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="username" placeholder="Introduce tu correo" required autofocus>
            </div>
            <div class="form-group">
                <label>Contraseña</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-login">Entrar al Panel →</button>
        </form>
        <p class="hint">Acceso restringido · Amego Hostings</p>
    </div>
</body>
</html>
