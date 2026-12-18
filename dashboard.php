<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/ui.php';

$pdo = db();
$hoje = date('Y-m-d');
$mesInicio = date('Y-m-01');
$mesFim = date('Y-m-t');

$stats = [
    'clientes' => (int) $pdo->query('SELECT COUNT(*) total FROM clientes')->fetch()['total'],
    'pacotes' => (int) $pdo->query('SELECT COUNT(*) total FROM pacotes WHERE ativo = 1')->fetch()['total'],
    'saidas' => (int) $pdo->query("SELECT COUNT(*) total FROM saidas WHERE status = 'ABERTA' AND data_saida >= CURDATE()")->fetch()['total'],
    'reservas_mes' => 0,
    'faturamento_mes' => 0,
    'receber' => 0,
];

$stmt = $pdo->prepare('SELECT COUNT(*) total, COALESCE(SUM(valor_total), 0) valor FROM reservas WHERE DATE(created_at) BETWEEN ? AND ? AND status <> "CANCELADA"');
$stmt->execute([$mesInicio, $mesFim]);
$row = $stmt->fetch();
$stats['reservas_mes'] = (int) $row['total'];
$stats['faturamento_mes'] = (float) $row['valor'];

$stats['receber'] = (float) $pdo->query("SELECT COALESCE(SUM(r.valor_total),0) - COALESCE((SELECT SUM(p.valor) FROM pagamentos p INNER JOIN reservas rr ON rr.id = p.reserva_id WHERE rr.status <> 'CANCELADA'),0) AS total FROM reservas r WHERE r.status <> 'CANCELADA'")->fetch()['total'];

$proximas = $pdo->query('SELECT s.*, p.titulo, d.nome AS destino, (s.vagas_total - COALESCE(SUM(CASE WHEN r.status <> "CANCELADA" THEN r.quantidade ELSE 0 END), 0)) AS vagas_disponiveis FROM saidas s INNER JOIN pacotes p ON p.id = s.pacote_id INNER JOIN destinos d ON d.id = p.destino_id LEFT JOIN reservas r ON r.saida_id = s.id WHERE s.data_saida >= CURDATE() GROUP BY s.id ORDER BY s.data_saida ASC LIMIT 6')->fetchAll();
$reservas = $pdo->query('SELECT r.*, c.nome AS cliente, p.titulo FROM reservas r INNER JOIN clientes c ON c.id = r.cliente_id INNER JOIN saidas s ON s.id = r.saida_id INNER JOIN pacotes p ON p.id = s.pacote_id ORDER BY r.created_at DESC LIMIT 6')->fetchAll();
?>
<section class="page-title">
    <div>
        <h1>Dashboard</h1>
        <p>Visão geral da operação comercial, reservas e financeiro.</p>
    </div>
    <div class="actions page-actions">
        <a class="btn" href="reservas.php?nova=1">Nova reserva</a>
        <a class="btn btn-outline" href="landing-page.php" target="_blank">Ver landing</a>
    </div>
</section>

<section class="grid grid-4">
    <div class="card metric"><span>Clientes</span><strong><?= $stats['clientes'] ?></strong><small>Base cadastrada</small></div>
    <div class="card metric"><span>Pacotes ativos</span><strong><?= $stats['pacotes'] ?></strong><small>Produtos turísticos</small></div>
    <div class="card metric"><span>Saídas abertas</span><strong><?= $stats['saidas'] ?></strong><small>Com vagas futuras</small></div>
    <div class="card metric"><span>Reservas no mês</span><strong><?= $stats['reservas_mes'] ?></strong><small><?= brl($stats['faturamento_mes']) ?></small></div>
</section>

<section class="grid grid-2 dashboard-panels" style="margin-top:16px">
    <div class="card">
        <h2>Próximas saídas</h2>
        <div class="info-list">
            <?php foreach ($proximas as $s): ?>
                <div class="info-row">
                    <div class="info-row-head">
                        <span class="info-chip">📅 <?= date_br($s['data_saida']) ?></span>
                        <?= status_badge($s['status']) ?>
                    </div>
                    <div class="info-row-main">
                        <span class="info-title"><?= e($s['titulo']) ?></span>
                        <span class="info-sub"><?= e($s['destino']) ?></span>
                    </div>
                    <div class="info-row-values">
                        <span class="info-chip">Vagas: <?= max(0, (int) $s['vagas_disponiveis']) ?>/<?= (int) $s['vagas_total'] ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if (!$proximas): ?>
                <div class="info-empty">Nenhuma saída futura cadastrada.</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card">
        <h2>Reservas recentes</h2>
        <div class="info-list">
            <?php foreach ($reservas as $r): ?>
                <div class="info-row">
                    <div class="info-row-head">
                        <span class="info-chip">#<?= e($r['codigo']) ?></span>
                        <?= status_badge($r['status']) ?>
                    </div>
                    <div class="info-row-main">
                        <span class="info-title"><?= e($r['cliente']) ?></span>
                        <span class="info-sub"><?= e($r['titulo']) ?></span>
                    </div>
                    <div class="info-row-values">
                        <span class="info-chip">Total: <?= brl($r['valor_total']) ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if (!$reservas): ?>
                <div class="info-empty">Nenhuma reserva cadastrada.</div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="card" style="margin-top:16px">
    <h2>Resumo financeiro</h2>
    <div class="grid grid-3">
        <div class="metric"><span>Vendas geradas no mês</span><strong><?= brl($stats['faturamento_mes']) ?></strong></div>
        <div class="metric"><span>Saldo geral a receber</span><strong><?= brl($stats['receber']) ?></strong></div>
        <div class="metric"><span>WhatsApp comercial</span><strong class="metric-phone"><?= e($config['whatsapp'] ?? '') ?></strong></div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
