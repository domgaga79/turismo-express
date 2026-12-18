<?php
require_once __DIR__ . '/auth.php';
require_login();
$config = get_config();
$user = current_user();
$paginaAtual = basename($_SERVER['PHP_SELF']);
$flashMessages = consume_flash();

$menu = [
    ['dashboard.php', 'Dashboard', '📊'],
    ['clientes.php', 'Clientes', '👥'],
    ['destinos.php', 'Destinos', '🗺️'],
    ['pacotes.php', 'Pacotes', '🧳'],
    ['saidas.php', 'Saídas', '🚌'],
    ['reservas.php', 'Reservas', '🎫'],
    ['pagamentos.php', 'Pagamentos', '💳'],
    ['leads.php', 'Leads', '📩'],
    ['relatorios.php', 'Relatórios', '📈'],
    ['usuarios.php', 'Usuários', '🔐'],
    ['configuracoes.php', 'Configurações', '⚙️'],
];
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($config['nome_agencia'] ?? 'Turismo Express') ?></title>
    <meta name="theme-color" content="#0f766e">
    <link rel="icon" type="image/svg+xml" href="assets/img/favicon.svg?v=20260613-1">
    <link rel="alternate icon" type="image/png" href="assets/img/favicon.png?v=20260613-1">
    <link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png?v=20260613-1">
    <link rel="stylesheet" href="assets/css/style.css?v=20260613-2">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="dashboard.php">
            <div class="brand-mark">✈️</div>
            <div>
                <strong><?= e($config['nome_agencia'] ?? 'Turismo Express') ?></strong>
                <span>Gestão de agência</span>
            </div>
        </a>
        <nav class="menu">
            <?php foreach ($menu as $item): ?>
                <a href="<?= e($item[0]) ?>" class="<?= $paginaAtual === $item[0] ? 'active' : '' ?>">
                    <span><?= $item[2] ?></span><?= e($item[1]) ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </aside>

    <main class="main">
        <header class="topbar">
            <button class="menu-toggle" type="button" onclick="document.body.classList.toggle('sidebar-open')">☰</button>
            <div>
                <strong><?= e($user['nome'] ?? 'Usuário') ?></strong>
                <span><?= e($user['papel'] ?? '') ?></span>
            </div>
            <a class="btn btn-outline" href="logout.php">Sair</a>
        </header>

        <?php foreach ($flashMessages as $msg): ?>
            <div class="toast <?= e($msg['type']) ?>"><?= e($msg['message']) ?></div>
        <?php endforeach; ?>
