<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION["usuario_id"])) {
    header("Location: index.php");
    exit;
}

require_once "conexao.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = trim($_POST["usuario"] ?? "");
    $senha   = trim($_POST["senha"]   ?? "");

    if ($usuario === "" || $senha === "") {
        $erro = "Preencha todos os campos.";
    } else {
        $senha_md5 = md5($senha);
        $stmt = $pdo->prepare("SELECT id, usuario FROM usuarios WHERE usuario = ? AND senha = ? LIMIT 1");
        $stmt->execute([$usuario, $senha_md5]);
        $user = $stmt->fetch();

        if ($user) {
            $_SESSION["usuario_id"] = $user["id"];
            $_SESSION["usuario"]    = $user["usuario"];
            header("Location: index.php");
            exit;
        } else {
            $erro = "Usuário ou senha incorretos.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GRTR — Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">

    <style>
        :root {
            --brand-red:    #cc0000;
            --brand-red2:   #ff1a1a;
            --brand-yellow: #FFD600;
            --brand-white:  #ffffff;
            --brand-dark:   #1a0000;
        }
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--brand-red);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: var(--brand-white);
            border-radius: 16px;
            padding: 2.5rem 2rem;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 8px 40px rgba(0,0,0,.3);
            border-top: 6px solid var(--brand-yellow);
        }
        .login-logo {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 2.4rem;
            color: var(--brand-red);
            letter-spacing: 3px;
        }
        .login-logo span { color: var(--brand-yellow); }
        .login-subtitle {
            color: #888;
            font-size: 0.9rem;
            margin-bottom: 1.8rem;
        }
        .form-label { font-weight: 600; font-size: 0.88rem; color: #333; }
        .form-control:focus {
            border-color: var(--brand-red);
            box-shadow: 0 0 0 3px rgba(204,0,0,.15);
        }
        .btn-login {
            background: var(--brand-red);
            border: none;
            width: 100%;
            padding: 0.7rem;
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            border-radius: 8px;
            color: #fff;
            transition: background 0.2s;
        }
        .btn-login:hover { background: var(--brand-red2); color: #fff; }
        .badge-hint {
            background: #fff8e1;
            color: #555;
            border-radius: 6px;
            font-size: 0.78rem;
            padding: 0.4rem 0.7rem;
            border: 1px solid var(--brand-yellow);
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center mb-1">
            <div class="login-logo">GR<span>TR</span></div>
            <p class="login-subtitle">Acesse sua conta para gerenciar tarefas</p>
        </div>

        <?php if ($erro): ?>
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span><?= htmlspecialchars($erro) ?></span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <form method="POST" action="login.php" novalidate>
            <div class="mb-3">
                <label for="usuario" class="form-label">Usuário</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" class="form-control" id="usuario" name="usuario"
                           value="<?= htmlspecialchars($_POST['usuario'] ?? '') ?>"
                           placeholder="Digite seu usuário" required autofocus>
                </div>
            </div>

            <div class="mb-4">
                <label for="senha" class="form-label">Senha</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" id="senha" name="senha"
                           placeholder="Digite sua senha" required>
                </div>
            </div>

            <button type="submit" class="btn btn-login">
                <i class="bi bi-box-arrow-in-right me-2"></i>Entrar
            </button>
        </form>

        <div class="text-center mt-3">
            <span class="badge-hint">
                <i class="bi bi-info-circle me-1"></i>
                Teste: <strong>admin</strong> / <strong>123456</strong>
            </span>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
