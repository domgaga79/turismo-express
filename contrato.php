<?php
require_once __DIR__ . '/includes/auth.php';
require_login();
require_once __DIR__ . '/includes/ui.php';
$config = get_config();
$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT r.*, c.nome AS cliente, c.cpf, c.telefone, c.email, s.data_saida, s.data_retorno, p.titulo, p.roteiro, p.incluso, p.nao_incluso, d.nome AS destino FROM reservas r INNER JOIN clientes c ON c.id = r.cliente_id INNER JOIN saidas s ON s.id = r.saida_id INNER JOIN pacotes p ON p.id = s.pacote_id INNER JOIN destinos d ON d.id = p.destino_id WHERE r.id=?');
$stmt->execute([$id]);
$reserva = $stmt->fetch();
if (!$reserva) { http_response_code(404); exit('Reserva não encontrada.'); }
$pago = reserva_pago($id);
$saldo = max(0, (float)$reserva['valor_total'] - $pago);
?>
<!doctype html>
<html lang="pt-br"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Contrato <?= e($reserva['codigo']) ?></title><link rel="stylesheet" href="assets/css/style.css"></head>
<body>
<main class="main" style="margin:0;max-width:900px;margin-inline:auto">
<section class="page-title no-print" style="margin-top:20px"><div><h1>Contrato de prestação de serviço turístico</h1><p><?= e($reserva['codigo']) ?></p></div><button class="btn" onclick="window.print()">Imprimir / Salvar PDF</button></section>
<section class="card" style="line-height:1.75">
    <h1 style="font-weight:700;letter-spacing:-.04em">Contrato de Viagem · <?= e($reserva['codigo']) ?></h1>
    <p><strong>Contratada:</strong> <?= e($config['nome_agencia'] ?? 'Turismo Express') ?>, CNPJ <?= e($config['cnpj'] ?? '') ?>, endereço <?= e($config['endereco'] ?? '') ?>.</p>
    <p><strong>Contratante:</strong> <?= e($reserva['cliente']) ?>, documento <?= e($reserva['cpf']) ?>, telefone <?= e($reserva['telefone']) ?>, e-mail <?= e($reserva['email']) ?>.</p>
    <p><strong>Objeto:</strong> contratação do pacote turístico <strong><?= e($reserva['titulo']) ?></strong>, com destino <strong><?= e($reserva['destino']) ?></strong>, saída em <?= date_br($reserva['data_saida']) ?> e retorno em <?= date_br($reserva['data_retorno']) ?>, para <?= (int)$reserva['quantidade'] ?> passageiro(s).</p>
    <p><strong>Valor:</strong> <?= brl($reserva['valor_total']) ?>. Valor já recebido: <?= brl($pago) ?>. Saldo pendente: <?= brl($saldo) ?>.</p>
    <p><strong>Incluso:</strong><br><?= nl2br(e($reserva['incluso'])) ?></p>
    <p><strong>Não incluso:</strong><br><?= nl2br(e($reserva['nao_incluso'])) ?></p>
    <p><strong>Condições:</strong> a reserva é pessoal e intransferível sem autorização da agência. Cancelamentos, remarcações e reembolsos devem ser tratados diretamente com a agência, observando custos operacionais, prazos de fornecedores, transporte, hospedagem e regras específicas do pacote contratado.</p>
    <p><strong>Responsabilidades do contratante:</strong> conferir documentos pessoais, horários, dados dos passageiros, regras de bagagem, ponto de embarque e exigências do destino antes da viagem.</p>
    <p><strong>Observações da reserva:</strong><br><?= nl2br(e($reserva['observacoes'])) ?></p>
    <div class="grid grid-2" style="margin-top:50px;text-align:center">
        <div>____________________________________<br><?= e($config['nome_agencia'] ?? 'Turismo Express') ?></div>
        <div>____________________________________<br><?= e($reserva['cliente']) ?></div>
    </div>
    <p style="color:#64748b;margin-top:30px">Gerado em <?= date('d/m/Y H:i') ?>.</p>
</section>
</main>
</body></html>
