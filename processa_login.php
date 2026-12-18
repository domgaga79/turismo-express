<?php
require_once __DIR__ . '/includes/auth.php';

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
