<?php
// Credenciais publicas de exemplo: somente no ambiente de demonstracao.
$bacuriDemo = getenv('BACURI_DEMO') === '1';
$demoEmail = $bacuriDemo ? 'admin@turismo.local' : '';
$demoPass = $bacuriDemo ? 'Admin@123' : '';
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
        <input type="hidden" name="csrf_token" value="<?= e(login_csrf_token()) ?>">
        <div class="brand-mark">✈️</div>
        <h1>Turismo Express</h1>
        <p>Entre para gerenciar pacotes, clientes, reservas, pagamentos e vouchers.</p>
        <?php foreach ($flashMessages as $msg): ?>
            <div class="toast <?= e($msg['type']) ?>"><?= e($msg['message']) ?></div>
        <?php endforeach; ?>
        <label>E-mail
            <input type="email" name="email" required autofocus value="<?= htmlspecialchars($demoEmail, ENT_QUOTES, 'UTF-8') ?>">
        </label>
        <label>Senha
            <input type="password" name="senha" required value="<?= htmlspecialchars($demoPass, ENT_QUOTES, 'UTF-8') ?>">
        </label>
        <button class="btn" type="submit">Entrar no sistema</button>
            <?php if ($bacuriDemo): ?>
            <div style="margin-top:16px;font-size:.85rem;line-height:1.5" role="note">
                <strong>Acesso de demonstração</strong><br>
                E-mail: <code><?= htmlspecialchars($demoEmail, ENT_QUOTES, 'UTF-8') ?></code><br>
                Senha: <code><?= htmlspecialchars($demoPass, ENT_QUOTES, 'UTF-8') ?></code>
            </div>
        <?php endif; ?>
    </form>
</body>
</html>
