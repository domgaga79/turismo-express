<?php
require_once __DIR__ . '/includes/auth.php';
require_login();
require_once __DIR__ . '/includes/ui.php';
$config = get_config();
$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT r.*, c.nome AS cliente, c.cpf, c.telefone, c.email, s.data_saida, s.data_retorno, p.titulo, p.roteiro, p.incluso, p.nao_incluso, d.nome AS destino, d.cidade, d.estado FROM reservas r INNER JOIN clientes c ON c.id = r.cliente_id INNER JOIN saidas s ON s.id = r.saida_id INNER JOIN pacotes p ON p.id = s.pacote_id INNER JOIN destinos d ON d.id = p.destino_id WHERE r.id=?');
$stmt->execute([$id]);
$reserva = $stmt->fetch();
if (!$reserva) { http_response_code(404); exit('Reserva não encontrada.'); }
$passageiros = db()->prepare('SELECT * FROM reserva_passageiros WHERE reserva_id=? ORDER BY id');
$passageiros->execute([$id]);
$passageiros = $passageiros->fetchAll();
$pago = reserva_pago($id);
$saldo = max(0, (float)$reserva['valor_total'] - $pago);
?>
<!doctype html>
<html lang="pt-br"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Voucher <?= e($reserva['codigo']) ?></title><link rel="stylesheet" href="assets/css/style.css"></head>
<body>
<main class="main" style="margin:0;max-width:900px;margin-inline:auto">
    <section class="page-title no-print" style="margin-top:20px"><div><h1>Voucher</h1><p><?= e($reserva['codigo']) ?></p></div><button class="btn" onclick="window.print()">Imprimir / Salvar PDF</button></section>
    <section class="card">
        <div style="display:flex;justify-content:space-between;gap:20px;align-items:flex-start;flex-wrap:wrap;border-bottom:1px solid #e2e8f0;padding-bottom:16px;margin-bottom:16px">
            <div>
                <h1 style="margin:0;font-weight:700;letter-spacing:-.04em"><?= e($config['nome_agencia'] ?? 'Turismo Express') ?></h1>
                <p style="margin:6px 0;color:#64748b"><?= e($config['endereco'] ?? '') ?></p>
                <p style="margin:0;color:#64748b">WhatsApp: <?= e($config['whatsapp'] ?? '') ?> · <?= e($config['email'] ?? '') ?></p>
            </div>
            <div style="text-align:right"><span class="badge success">Voucher de viagem</span><h2 style="margin:8px 0 0"><?= e($reserva['codigo']) ?></h2></div>
        </div>
        <div class="grid grid-2">
            <div><h3>Cliente</h3><p><strong><?= e($reserva['cliente']) ?></strong><br>Doc: <?= e($reserva['cpf']) ?><br>Telefone: <?= e($reserva['telefone']) ?><br>E-mail: <?= e($reserva['email']) ?></p></div>
            <div><h3>Pacote</h3><p><strong><?= e($reserva['titulo']) ?></strong><br>Destino: <?= e($reserva['destino']) ?> <?= e($reserva['estado']) ?><br>Saída: <?= date_br($reserva['data_saida']) ?><br>Retorno: <?= date_br($reserva['data_retorno']) ?></p></div>
        </div>
        <div class="grid grid-3" style="margin-top:14px">
            <div class="card"><span>Passageiros</span><h2><?= (int)$reserva['quantidade'] ?></h2></div>
            <div class="card"><span>Total</span><h2><?= brl($reserva['valor_total']) ?></h2></div>
            <div class="card"><span>Saldo</span><h2><?= brl($saldo) ?></h2></div>
        </div>
        <h3>Roteiro</h3><p style="white-space:pre-line;color:#334155"><?= e($reserva['roteiro']) ?></p>
        <h3>Passageiros</h3>
        <?php if ($passageiros): ?><ol><?php foreach ($passageiros as $p): ?><li><?= e($p['nome']) ?></li><?php endforeach; ?></ol><?php else: ?><p><?= e($reserva['cliente']) ?></p><?php endif; ?>
        <div class="grid grid-2">
            <div><h3>Incluso</h3><p style="white-space:pre-line;color:#334155"><?= e($reserva['incluso']) ?></p></div>
            <div><h3>Não incluso</h3><p style="white-space:pre-line;color:#334155"><?= e($reserva['nao_incluso']) ?></p></div>
        </div>
        <p style="margin-top:24px;color:#64748b">Apresente este voucher no embarque. Documento gerado em <?= date('d/m/Y H:i') ?>.</p>
    </section>
</main>
</body></html>
