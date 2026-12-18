<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/ui.php';
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reservaId = (int) ($_POST['reserva_id'] ?? 0);
    $valor = money_to_float($_POST['valor'] ?? '0');
    $metodo = $_POST['metodo'] ?? 'PIX';
    $data = $_POST['data_pagamento'] ?: date('Y-m-d');
    $obs = trim($_POST['observacoes'] ?? '');

    if ($reservaId <= 0 || $valor <= 0) {
        flash('error', 'Informe reserva e valor válido.');
        redirect('pagamentos.php');
    }

    $stmt = $pdo->prepare('INSERT INTO pagamentos (reserva_id, valor, metodo, data_pagamento, observacoes, created_by) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([$reservaId, $valor, $metodo, $data, $obs, current_user()['id']]);

    $stmt = $pdo->prepare('SELECT * FROM reservas WHERE id=?');
    $stmt->execute([$reservaId]);
    $reserva = $stmt->fetch();
    if ($reserva && reserva_saldo($reserva) <= 0.01) {
        $pdo->prepare('UPDATE reservas SET status="PAGA" WHERE id=?')->execute([$reservaId]);
    } elseif ($reserva && $reserva['status'] === 'PRE_RESERVA') {
        $pdo->prepare('UPDATE reservas SET status="CONFIRMADA" WHERE id=?')->execute([$reservaId]);
    }

    flash('success', 'Pagamento registrado com sucesso.');
    redirect('pagamentos.php');
}

if (isset($_GET['excluir'])) {
    require_role(['ADMIN','FINANCEIRO']);
    $pdo->prepare('DELETE FROM pagamentos WHERE id=?')->execute([(int)$_GET['excluir']]);
    flash('success', 'Pagamento removido.');
    redirect('pagamentos.php');
}

$reservaSelecionada = (int) ($_GET['reserva_id'] ?? 0);
$reservas = $pdo->query('SELECT r.id, r.codigo, r.valor_total, c.nome AS cliente, p.titulo FROM reservas r INNER JOIN clientes c ON c.id = r.cliente_id INNER JOIN saidas s ON s.id = r.saida_id INNER JOIN pacotes p ON p.id = s.pacote_id WHERE r.status <> "CANCELADA" ORDER BY r.created_at DESC LIMIT 300')->fetchAll();
$pagamentos = $pdo->query('SELECT pg.*, r.codigo, c.nome AS cliente, p.titulo FROM pagamentos pg INNER JOIN reservas r ON r.id = pg.reserva_id INNER JOIN clientes c ON c.id = r.cliente_id INNER JOIN saidas s ON s.id = r.saida_id INNER JOIN pacotes p ON p.id = s.pacote_id ORDER BY pg.data_pagamento DESC, pg.created_at DESC LIMIT 200')->fetchAll();
?>
<section class="page-title"><div><h1>Pagamentos</h1><p>Registro de sinais, parcelas, quitações e baixa automática do saldo.</p></div></section>
<section class="grid grid-2">
    <div class="card">
        <h2>Novo pagamento</h2>
        <form class="form" method="post">
            <label>Reserva
                <select name="reserva_id" required><option value="">Selecione</option>
                <?php foreach ($reservas as $r): $saldo = reserva_saldo($r); ?>
                    <option value="<?= (int)$r['id'] ?>" <?= $reservaSelecionada === (int)$r['id'] ? 'selected' : '' ?>><?= e($r['codigo'] . ' · ' . $r['cliente'] . ' · ' . $r['titulo'] . ' · Saldo ' . brl($saldo)) ?></option>
                <?php endforeach; ?>
                </select>
            </label>
            <div class="form-row">
                <label>Valor recebido <input data-money name="valor" required></label>
                <label>Data <input type="date" name="data_pagamento" value="<?= date('Y-m-d') ?>"></label>
            </div>
            <label>Método
                <select name="metodo"><option value="PIX">Pix</option><option value="DINHEIRO">Dinheiro</option><option value="CARTAO">Cartão</option><option value="TRANSFERENCIA">Transferência</option><option value="BOLETO">Boleto</option></select>
            </label>
            <label>Observações <textarea name="observacoes"></textarea></label>
            <button class="btn">Registrar pagamento</button>
        </form>
    </div>
    <div class="card">
        <h2>Regras financeiras</h2>
        <p style="color:#64748b;line-height:1.6">Ao registrar pagamento, a reserva vira confirmada. Quando o saldo chega a zero, o sistema marca automaticamente como paga.</p>
    </div>
</section>
<section class="card" style="margin-top:16px">
    <h2>Pagamentos recentes</h2>
    <div class="table-wrap"><table><thead><tr><th>Data</th><th>Reserva</th><th>Cliente</th><th>Pacote</th><th>Método</th><th>Valor</th><th>Ações</th></tr></thead><tbody>
    <?php foreach ($pagamentos as $p): ?>
        <tr>
            <td><?= date_br($p['data_pagamento']) ?></td>
            <td><?= e($p['codigo']) ?></td>
            <td><?= e($p['cliente']) ?></td>
            <td><?= e($p['titulo']) ?></td>
            <td><span class="badge info"><?= e($p['metodo']) ?></span></td>
            <td><?= brl($p['valor']) ?></td>
            <td><a class="btn btn-small btn-danger" data-confirm="Remover este pagamento?" href="pagamentos.php?excluir=<?= (int)$p['id'] ?>">Remover</a></td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$pagamentos): ?><tr><td colspan="7">Nenhum pagamento registrado.</td></tr><?php endif; ?>
    </tbody></table></div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
