<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/ui.php';
$pdo = db();

function vagas_disponiveis(PDO $pdo, int $saidaId): int
{
    $stmt = $pdo->prepare('SELECT s.vagas_total, COALESCE(SUM(CASE WHEN r.status <> "CANCELADA" THEN r.quantidade ELSE 0 END), 0) reservadas FROM saidas s LEFT JOIN reservas r ON r.saida_id = s.id WHERE s.id = ? GROUP BY s.id');
    $stmt->execute([$saidaId]);
    $row = $stmt->fetch();
    return $row ? max(0, (int)$row['vagas_total'] - (int)$row['reservadas']) : 0;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $clienteId = (int) ($_POST['cliente_id'] ?? 0);
    $saidaId = (int) ($_POST['saida_id'] ?? 0);
    $quantidade = max(1, (int) ($_POST['quantidade'] ?? 1));
    $valorUnitario = money_to_float($_POST['valor_unitario'] ?? '0');
    $desconto = money_to_float($_POST['desconto'] ?? '0');
    $status = $_POST['status'] ?? 'PRE_RESERVA';
    $origem = $_POST['origem'] ?? 'WHATSAPP';
    $observacoes = trim($_POST['observacoes'] ?? '');
    $passageirosTexto = trim($_POST['passageiros'] ?? '');
    $valorTotal = max(0, ($quantidade * $valorUnitario) - $desconto);

    if ($clienteId <= 0 || $saidaId <= 0 || $valorUnitario <= 0) {
        flash('error', 'Informe cliente, saída e valor unitário.');
        redirect('reservas.php?nova=1');
    }
    if (vagas_disponiveis($pdo, $saidaId) < $quantidade) {
        flash('error', 'Não há vagas suficientes para esta saída.');
        redirect('reservas.php?nova=1&saida_id=' . $saidaId);
    }

    try {
        $pdo->beginTransaction();
        $codigo = codigo_reserva();
        $stmt = $pdo->prepare('INSERT INTO reservas (codigo, cliente_id, saida_id, quantidade, valor_unitario, desconto, valor_total, status, origem, observacoes, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$codigo, $clienteId, $saidaId, $quantidade, $valorUnitario, $desconto, $valorTotal, $status, $origem, $observacoes, current_user()['id']]);
        $reservaId = (int) $pdo->lastInsertId();

        if ($passageirosTexto !== '') {
            $linhas = preg_split('/\r\n|\r|\n/', $passageirosTexto);
            $stmtPass = $pdo->prepare('INSERT INTO reserva_passageiros (reserva_id, nome) VALUES (?, ?)');
            foreach ($linhas as $linha) {
                $nome = trim($linha);
                if ($nome !== '') {
                    $stmtPass->execute([$reservaId, $nome]);
                }
            }
        }
        $pdo->commit();
        flash('success', 'Reserva criada com sucesso. Código: ' . $codigo);
        redirect('reservas.php');
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        flash('error', 'Erro ao criar reserva.');
        redirect('reservas.php?nova=1');
    }
}

if (isset($_GET['status'], $_GET['id'])) {
    $status = $_GET['status'];
    if (in_array($status, ['PRE_RESERVA','CONFIRMADA','PAGA','CANCELADA'], true)) {
        $pdo->prepare('UPDATE reservas SET status=? WHERE id=?')->execute([$status, (int)$_GET['id']]);
        flash('success', 'Status da reserva atualizado.');
    }
    redirect('reservas.php');
}

$clientes = $pdo->query('SELECT id, nome, telefone FROM clientes ORDER BY nome')->fetchAll();
$saidas = $pdo->query('SELECT s.id, s.data_saida, s.vagas_total, p.titulo, p.valor_base, d.nome AS destino, COALESCE(SUM(CASE WHEN r.status <> "CANCELADA" THEN r.quantidade ELSE 0 END), 0) reservadas FROM saidas s INNER JOIN pacotes p ON p.id = s.pacote_id INNER JOIN destinos d ON d.id = p.destino_id LEFT JOIN reservas r ON r.saida_id = s.id WHERE s.status = "ABERTA" AND s.data_saida >= CURDATE() GROUP BY s.id ORDER BY s.data_saida')->fetchAll();
$statusFiltro = $_GET['status_filtro'] ?? '';
$params = [];
$sql = 'SELECT r.*, c.nome AS cliente, c.telefone, s.data_saida, p.titulo, d.nome AS destino FROM reservas r INNER JOIN clientes c ON c.id = r.cliente_id INNER JOIN saidas s ON s.id = r.saida_id INNER JOIN pacotes p ON p.id = s.pacote_id INNER JOIN destinos d ON d.id = p.destino_id';
if ($statusFiltro !== '' && in_array($statusFiltro, ['PRE_RESERVA','CONFIRMADA','PAGA','CANCELADA'], true)) {
    $sql .= ' WHERE r.status = ?';
    $params[] = $statusFiltro;
}
$sql .= ' ORDER BY r.created_at DESC LIMIT 200';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$reservas = $stmt->fetchAll();
$mostrarForm = isset($_GET['nova']) || isset($_GET['saida_id']);
$saidaSelecionada = (int) ($_GET['saida_id'] ?? 0);
?>
<section class="page-title">
    <div><h1>Reservas</h1><p>Venda, pré-reserva, confirmação, voucher e controle de saldo por cliente.</p></div>
    <div class="actions"><a class="btn" href="reservas.php?nova=1">Nova reserva</a></div>
</section>

<?php if ($mostrarForm): ?>
<section class="card" style="margin-bottom:16px">
    <h2>Nova reserva</h2>
    <form class="form" method="post">
        <div class="form-row">
            <label>Cliente
                <select name="cliente_id" required><option value="">Selecione</option><?php foreach ($clientes as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['nome'] . ($c['telefone'] ? ' · ' . $c['telefone'] : '')) ?></option><?php endforeach; ?></select>
            </label>
            <label>Saída/Pacote
                <select name="saida_id" required id="saidaSelect">
                    <option value="">Selecione</option>
                    <?php foreach ($saidas as $s): $livres = max(0, (int)$s['vagas_total'] - (int)$s['reservadas']); ?>
                        <option value="<?= (int)$s['id'] ?>" data-valor="<?= e($s['valor_base']) ?>" <?= $saidaSelecionada === (int)$s['id'] ? 'selected' : '' ?>><?= e(date_br($s['data_saida']) . ' · ' . $s['titulo'] . ' · ' . $s['destino'] . ' · ' . $livres . ' vagas') ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>
        <div class="form-row">
            <label>Quantidade <input type="number" name="quantidade" min="1" value="1" required></label>
            <label>Valor por pessoa <input data-money name="valor_unitario" id="valorUnitario" required></label>
        </div>
        <div class="form-row">
            <label>Desconto <input data-money name="desconto" value="0,00"></label>
            <label>Status
                <select name="status"><option value="PRE_RESERVA">Pré-reserva</option><option value="CONFIRMADA">Confirmada</option><option value="PAGA">Paga</option></select>
            </label>
        </div>
        <label>Origem
            <select name="origem"><option value="WHATSAPP">WhatsApp</option><option value="INSTAGRAM">Instagram</option><option value="INDICACAO">Indicação</option><option value="SITE">Site/Landing</option><option value="OUTRO">Outro</option></select>
        </label>
        <label>Passageiros, um por linha <textarea name="passageiros" placeholder="Nome do passageiro 1&#10;Nome do passageiro 2"></textarea></label>
        <label>Observações <textarea name="observacoes"></textarea></label>
        <div class="actions"><button class="btn">Salvar reserva</button><a class="btn btn-outline" href="reservas.php">Cancelar</a></div>
    </form>
</section>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const select = document.getElementById('saidaSelect');
    const valor = document.getElementById('valorUnitario');
    const preencher = () => {
        const opt = select.options[select.selectedIndex];
        if (opt && opt.dataset.valor && !valor.value) {
            valor.value = Number(opt.dataset.valor).toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        }
    };
    select.addEventListener('change', () => { valor.value = ''; preencher(); });
    preencher();
});
</script>
<?php endif; ?>

<section class="card">
    <div class="page-title" style="margin-bottom:12px">
        <div><h2>Reservas cadastradas</h2></div>
        <form class="actions" method="get">
            <select name="status_filtro"><option value="">Todos os status</option><?php foreach(['PRE_RESERVA','CONFIRMADA','PAGA','CANCELADA'] as $st): ?><option value="<?= $st ?>" <?= $statusFiltro===$st?'selected':'' ?>><?= $st ?></option><?php endforeach; ?></select>
            <button class="btn btn-outline">Filtrar</button>
        </form>
    </div>
    <div class="table-wrap"><table><thead><tr><th>Código</th><th>Cliente</th><th>Pacote</th><th>Data</th><th>Total/Saldo</th><th>Status</th><th>Ações</th></tr></thead><tbody>
    <?php foreach ($reservas as $r): $pago = reserva_pago((int)$r['id']); $saldo = max(0, (float)$r['valor_total'] - $pago); ?>
        <tr>
            <td><strong><?= e($r['codigo']) ?></strong><br><small><?= datetime_br($r['created_at']) ?></small></td>
            <td><?= e($r['cliente']) ?><br><small><?= e($r['telefone']) ?></small></td>
            <td><?= e($r['titulo']) ?><br><small><?= e($r['destino']) ?></small></td>
            <td><?= date_br($r['data_saida']) ?><br><small><?= (int)$r['quantidade'] ?> pessoa(s)</small></td>
            <td><?= brl($r['valor_total']) ?><br><small>Pago: <?= brl($pago) ?> · Saldo: <?= brl($saldo) ?></small></td>
            <td><?= status_badge($r['status']) ?></td>
            <td class="actions">
                <a class="btn btn-small btn-outline" href="voucher.php?id=<?= (int)$r['id'] ?>" target="_blank">Voucher</a>
                <a class="btn btn-small btn-outline" href="contrato.php?id=<?= (int)$r['id'] ?>" target="_blank">Contrato</a>
                <a class="btn btn-small" href="pagamentos.php?reserva_id=<?= (int)$r['id'] ?>">Receber</a>
                <?php if ($r['status'] !== 'CANCELADA'): ?><a class="btn btn-small btn-danger" data-confirm="Cancelar esta reserva?" href="reservas.php?id=<?= (int)$r['id'] ?>&status=CANCELADA">Cancelar</a><?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$reservas): ?><tr><td colspan="7">Nenhuma reserva encontrada.</td></tr><?php endif; ?>
    </tbody></table></div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
