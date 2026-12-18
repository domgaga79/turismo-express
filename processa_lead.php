<?php
require_once __DIR__ . '/config/db.php';
$nome = trim($_POST['nome'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$email = trim($_POST['email'] ?? '');
$pacoteId = (int)($_POST['pacote_id'] ?? 0) ?: null;
$mensagem = trim($_POST['mensagem'] ?? '');

if ($nome === '' || $telefone === '') {
    flash('error', 'Informe nome e WhatsApp para solicitar atendimento.');
    redirect('landing-page.php#contato');
}

$stmt = db()->prepare('INSERT INTO leads (nome, telefone, email, pacote_id, mensagem, status) VALUES (?, ?, ?, ?, ?, "NOVO")');
$stmt->execute([$nome, $telefone, $email, $pacoteId, $mensagem]);
$config = get_config();
$texto = rawurlencode("Olá, {$config['nome_agencia']}! Quero informações sobre turismo.\n\nNome: {$nome}\nTelefone: {$telefone}\nPacote de interesse: " . ($pacoteId ?: 'A definir') . "\nMensagem: {$mensagem}");
$whats = preg_replace('/\D+/', '', (string)($config['whatsapp'] ?? ''));
if ($whats !== '') {
    redirect('https://wa.me/' . $whats . '?text=' . $texto);
}
flash('success', 'Solicitação enviada. Nossa equipe entrará em contato.');
redirect('landing-page.php#contato');
