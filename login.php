<?php
require_once __DIR__ . '/includes/auth.php';
if (current_user()) {
    redirect('dashboard.php');
}
$flashMessages = consume_flash();
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login · Turismo Express</title>
    <meta name="theme-color" content="#0f766e">
    <link rel="icon" type="image/svg+xml" href="assets/img/favicon.svg?v=20260613-1">
    <link rel="alternate icon" type="image/png" href="assets/img/favicon.png?v=20260613-1">
    <link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png?v=20260613-1">
    <link rel="stylesheet" href="assets/css/style.css?v=20260613-1">
</head>
<body class="login-page">
    <form class="login-card form" method="post" action="processa_login.php">
        <div class="brand-mark">✈️</div>
        <h1>Turismo Express</h1>
        <p>Entre para gerenciar pacotes, clientes, reservas, pagamentos e vouchers.</p>
        <?php foreach ($flashMessages as $msg): ?>
            <div class="toast <?= e($msg['type']) ?>"><?= e($msg['message']) ?></div>
        <?php endforeach; ?>
        <label>E-mail
            <input type="email" name="email" required autofocus value="admin@turismo.local">
        </label>
        <label>Senha
            <input type="password" name="senha" required value="Admin@123">
        </label>
        <button class="btn" type="submit">Entrar no sistema</button>
        <small style="color:#64748b">Acesso inicial: admin@turismo.local / Admin@123</small>
    </form>
</body>
</html>
