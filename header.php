<?php require_once __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo ?? 'Doa+') ?> | Doa+</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="topo">
    <div class="container topo-inner">
        <a class="logo" href="index.php">Doa<span>+</span></a>
        <button class="menu-btn" aria-label="Abrir menu" onclick="document.getElementById('menu').classList.toggle('aberto')">☰</button>
        <nav id="menu">
            <a href="index.php">Início</a>
            <a href="sobre.php">Sobre</a>
            <a href="contato.php">Contato</a>
            <?php if (!empty($_SESSION['usuario_nome'])): ?>
                <a href="painel.php">Olá, <?= e(explode(' ', $_SESSION['usuario_nome'])[0]) ?></a>
                <a class="btn-nav" href="logout.php">Sair</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a class="btn-nav" href="cadastro.php">Cadastre-se</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main>
