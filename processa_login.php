<?php
require_once __DIR__ . '/includes/auth.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}
$token = $_POST['csrf_token'] ?? '';
if (!is_string($token) || empty($_SESSION['login_csrf']) || !hash_equals($_SESSION['login_csrf'], $token)) {
    http_response_code(419);
    exit('Sessão expirada. Atualize a página.');
}

$email = trim($_POST['email'] ?? '');
$senha = (string) ($_POST['senha'] ?? '');

if ($email === '' || $senha === '') {
    flash('error', 'Informe e-mail e senha.');
    redirect('login.php');
}

if (login_user($email, $senha)) {
    flash('success', 'Login realizado com sucesso.');
    redirect('dashboard.php');
}

flash('error', 'E-mail ou senha inválidos.');
redirect('login.php');
