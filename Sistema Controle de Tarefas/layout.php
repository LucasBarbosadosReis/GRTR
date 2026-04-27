<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$usuario_logado = $_SESSION["usuario"] ?? null;
$current_page   = basename($_SERVER["PHP_SELF"]);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GRTR — Gerenciador de Tarefas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">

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
            background: #f5f5f5;
            min-height: 100vh;
        }

        h1, h2, h3, h4, h5, .navbar-brand, .fw-bold {
            font-family: 'Syne', sans-serif;
        }

        .navbar {
            background: var(--brand-red) !important;
            border-bottom: 4px solid var(--brand-yellow);
            padding: 0.85rem 1.5rem;
        }
        .navbar-brand {
            color: var(--brand-white) !important;
            font-size: 1.6rem;
            font-weight: 800;
            letter-spacing: 2px;
        }
        .navbar-brand span {
            color: var(--brand-yellow);
        }
        .navbar-text {
            color: rgba(255,255,255,0.85) !important;
            font-size: 0.9rem;
        }
        .nav-link-logout {
            color: var(--brand-red) !important;
            background: var(--brand-yellow);
            border-radius: 6px;
            padding: 0.35rem 0.9rem !important;
            font-size: 0.85rem;
            font-weight: 700;
            transition: background 0.2s, color 0.2s;
        }
        .nav-link-logout:hover {
            background: var(--brand-white);
            color: var(--brand-red) !important;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 16px rgba(204,0,0,.10);
        }
        .card-header {
            background: var(--brand-red);
            color: var(--brand-white);
            border-radius: 12px 12px 0 0 !important;
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            border-bottom: 3px solid var(--brand-yellow);
        }

        .btn-primary {
            background: var(--brand-red);
            border-color: var(--brand-red);
            font-weight: 600;
            color: #fff;
        }
        .btn-primary:hover {
            background: var(--brand-red2);
            border-color: var(--brand-red2);
            color: #fff;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--brand-red);
            box-shadow: 0 0 0 3px rgba(204,0,0,.15);
        }

        footer {
            background: var(--brand-dark);
            color: #aaa;
            font-size: 0.8rem;
            padding: 1rem;
            text-align: center;
            margin-top: 3rem;
            border-top: 3px solid var(--brand-yellow);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-check2-square me-2"></i>GR<span>TR</span>
        </a>

        <?php if ($usuario_logado): ?>
        <div class="d-flex align-items-center gap-3 ms-auto">
            <span class="navbar-text">
                <i class="bi bi-person-circle me-1"></i>
                <?= htmlspecialchars($usuario_logado) ?>
            </span>
            <a href="logout.php" class="nav-link nav-link-logout">
                <i class="bi bi-box-arrow-right me-1"></i>Sair
            </a>
        </div>
        <?php endif; ?>
    </div>
</nav>

<div class="container py-4">
