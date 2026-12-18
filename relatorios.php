<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/ui.php';
$pdo = db();
$inicio = $_GET['inicio'] ?? date('Y-m-01');
$fim = $_GET['fim'] ?? date('Y-m-t');

$stmt = $pdo->prepare('SELECT COUNT(*) reservas, COALESCE(SUM(valor_total),0) vendas FROM reservas WHERE DATE(created_at) BETWEEN ? AND ? AND status <> "CANCELADA"');
$stmt->execute([$inicio, $fim]);
$resumo = $stmt->fetch();

$stmt = $pdo->prepare('SELECT COALESCE(SUM(pg.valor),0) total FROM pagamentos pg WHERE pg.data_pagamento BETWEEN ? AND ?');
$stmt->execute([$inicio, $fim]);
$recebido = (float) $stmt->fetch()['total'];

$stmt = $pdo->prepare('SELECT p.titulo, d.nome AS destino, COUNT(r.id) reservas, COALESCE(SUM(r.quantidade),0) passageiros, COALESCE(SUM(r.valor_total),0) total FROM reservas r INNER JOIN saidas s ON s.id = r.saida_id INNER JOIN pacotes p ON p.id = s.pacote_id INNER JOIN destinos d ON d.id = p.destino_id WHERE DATE(r.created_at) BETWEEN ? AND ? AND r.status <> "CANCELADA" GROUP BY p.id ORDER BY total DESC');
$stmt->execute([$inicio, $fim]);
$porPacote = $stmt->fetchAll();

$stmt = $pdo->prepare('SELECT r.codigo, c.nome AS cliente, p.titulo, r.valor_total, COALESCE(SUM(pg.valor),0) pago, (r.valor_total - COALESCE(SUM(pg.valor),0)) saldo FROM reservas r INNER JOIN clientes c ON c.id = r.cliente_id INNER JOIN saidas s ON s.id = r.saida_id INNER JOIN pacotes p ON p.id = s.pacote_id LEFT JOIN pagamentos pg ON pg.reserva_id = r.id WHERE r.status <> "CANCELADA" GROUP BY r.id HAVING saldo > 0.01 ORDER BY saldo DESC');
$stmt->execute();
$aReceber = $stmt->fetchAll();
?>
<section class="page-title">
    <div>
        <h1>Relatórios</h1>
        <p>Indicadores comerciais, vendas por pacote e contas a receber.</p>
    </div>
</section>

<section class="card no-print">
    <form class="form" method="get">
        <div class="form-row">
            <label>Início <input type="date" name="inicio" value="<?= e($inicio) ?>"></label>
            <label>Fim <input type="date" name="fim" value="<?= e($fim) ?>"></label>
        </div>
        <div class="actions page-actions">
            <button class="btn">Atualizar relatório</button>
            <button class="btn btn-outline" type="button" onclick="window.print()">Imprimir</button>
        </div>
    </form>
</section>

<section class="grid grid-4" style="margin-top:16px">
    <div class="card metric"><span>Reservas válidas</span><strong><?= (int)$resumo['reservas'] ?></strong></div>
    <div class="card metric"><span>Vendas geradas</span><strong><?= brl($resumo['vendas']) ?></strong></div>
    <div class="card metric"><span>Recebido no período</span><strong><?= brl($recebido) ?></strong></div>
    <div class="card metric"><span>Saldo do período</span><strong><?= brl(((float)$resumo['vendas']) - $recebido) ?></strong></div>
</section>

<section class="grid grid-2 report-panels" style="margin-top:16px">
    <div class="card">
        <h2>Vendas por pacote</h2>
        <div class="info-list">
            <?php foreach ($porPacote as $p): ?>
                <div class="info-row">
                    <div class="info-row-main">
                        <span class="info-title"><?= e($p['titulo']) ?></span>
                        <span class="info-sub"><?= e($p['destino']) ?></span>
                    </div>
                    <div class="info-row-values">
                        <span class="info-chip">Reservas: <?= (int)$p['reservas'] ?></span>
                        <span class="info-chip">Passageiros: <?= (int)$p['passageiros'] ?></span>
                        <span class="info-chip">Total: <?= brl($p['total']) ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if (!$porPacote): ?>
                <div class="info-empty">Sem vendas no período.</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card">
        <h2>Contas a receber</h2>
        <div class="info-list">
            <?php foreach ($aReceber as $r): ?>
                <div class="info-row">
                    <div class="info-row-head">
                        <span class="info-chip">Reserva: <?= e($r['codigo']) ?></span>
                    </div>
                    <div class="info-row-main">
                        <span class="info-title"><?= e($r['cliente']) ?></span>
                        <span class="info-sub"><?= e($r['titulo']) ?></span>
                    </div>
                    <div class="info-row-values">
                        <span class="info-chip">Total: <?= brl($r['valor_total']) ?></span>
                        <span class="info-chip">Pago: <?= brl($r['pago']) ?></span>
                        <span class="info-chip">Saldo: <?= brl($r['saldo']) ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if (!$aReceber): ?>
                <div class="info-empty">Nenhuma conta em aberto.</div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
