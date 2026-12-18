<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/ui.php';
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $dados = [
        (int) ($_POST['pacote_id'] ?? 0),
        $_POST['data_saida'] ?? '',
        $_POST['data_retorno'] ?: null,
        (int) ($_POST['vagas_total'] ?? 0),
        $_POST['status'] ?? 'ABERTA',
        trim($_POST['observacoes'] ?? ''),
    ];
    if ($dados[0] <= 0 || $dados[1] === '' || $dados[3] <= 0) {
        flash('error', 'Informe pacote, data de saída e vagas.');
        redirect('saidas.php');
    }
    if ($id > 0) {
        $stmt = $pdo->prepare('UPDATE saidas SET pacote_id=?, data_saida=?, data_retorno=?, vagas_total=?, status=?, observacoes=? WHERE id=?');
        $stmt->execute(array_merge($dados, array($id)));
        flash('success', 'Saída atualizada.');
    } else {
        $stmt = $pdo->prepare('INSERT INTO saidas (pacote_id, data_saida, data_retorno, vagas_total, status, observacoes) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute($dados);
        flash('success', 'Saída cadastrada.');
    }
    redirect('saidas.php');
}

$edit = null;
if (isset($_GET['editar'])) {
    $stmt = $pdo->prepare('SELECT * FROM saidas WHERE id=?');
    $stmt->execute([(int) $_GET['editar']]);
    $edit = $stmt->fetch();
}
$pacotes = $pdo->query('SELECT p.id, p.titulo, d.nome AS destino FROM pacotes p INNER JOIN destinos d ON d.id = p.destino_id WHERE p.ativo = 1 ORDER BY p.titulo')->fetchAll();
$saidas = $pdo->query('SELECT s.*, p.titulo, d.nome AS destino, COALESCE(SUM(CASE WHEN r.status <> "CANCELADA" THEN r.quantidade ELSE 0 END), 0) AS reservadas FROM saidas s INNER JOIN pacotes p ON p.id = s.pacote_id INNER JOIN destinos d ON d.id = p.destino_id LEFT JOIN reservas r ON r.saida_id = s.id GROUP BY s.id ORDER BY s.data_saida DESC')->fetchAll();
?>
<section class="page-title"><div><h1>Saídas</h1><p>Controle de datas, vagas, lotação e status de cada excursão ou viagem.</p></div></section>
<section class="grid grid-2">
    <div class="card">
        <h2><?= $edit ? 'Editar saída' : 'Nova saída' ?></h2>
        <form class="form" method="post">
            <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
            <label>Pacote
                <select name="pacote_id" required><option value="">Selecione</option>
                    <?php foreach ($pacotes as $p): ?>
                        <option value="<?= (int)$p['id'] ?>" <?= (int)($edit['pacote_id'] ?? 0) === (int)$p['id'] ? 'selected' : '' ?>><?= e($p['titulo'] . ' · ' . $p['destino']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <div class="form-row">
                <label>Data de saída <input type="date" name="data_saida" required value="<?= e($edit['data_saida'] ?? '') ?>"></label>
                <label>Data de retorno <input type="date" name="data_retorno" value="<?= e($edit['data_retorno'] ?? '') ?>"></label>
            </div>
            <div class="form-row">
                <label>Vagas totais <input type="number" name="vagas_total" min="1" value="<?= (int)($edit['vagas_total'] ?? 40) ?>"></label>
                <label>Status
                    <select name="status">
                        <?php foreach (['ABERTA','LOTADA','CANCELADA','FINALIZADA'] as $st): ?>
                            <option value="<?= $st ?>" <?= ($edit['status'] ?? 'ABERTA') === $st ? 'selected' : '' ?>><?= $st ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>
            <label>Observações <textarea name="observacoes"><?= e($edit['observacoes'] ?? '') ?></textarea></label>
            <div class="actions"><button class="btn">Salvar saída</button><?php if ($edit): ?><a class="btn btn-outline" href="saidas.php">Cancelar</a><?php endif; ?></div>
        </form>
    </div>
    <div class="card">
        <h2>Controle de vagas</h2>
        <p style="color:#64748b;line-height:1.6">As vagas são abatidas automaticamente pelas reservas ativas. Reservas canceladas não ocupam vaga.</p>
    </div>
</section>
<section class="card" style="margin-top:16px">
    <h2>Saídas cadastradas</h2>
    <div class="table-wrap"><table><thead><tr><th>Data</th><th>Pacote</th><th>Destino</th><th>Vagas</th><th>Status</th><th>Ações</th></tr></thead><tbody>
    <?php foreach ($saidas as $s): $livres = max(0, (int)$s['vagas_total'] - (int)$s['reservadas']); ?>
        <tr>
            <td><?= date_br($s['data_saida']) ?><br><small>Retorno: <?= date_br($s['data_retorno']) ?></small></td>
            <td><?= e($s['titulo']) ?></td>
            <td><?= e($s['destino']) ?></td>
            <td><strong><?= $livres ?></strong> livres<br><small><?= (int)$s['reservadas'] ?>/<?= (int)$s['vagas_total'] ?> reservadas</small></td>
            <td><?= status_badge($s['status']) ?></td>
            <td class="actions"><a class="btn btn-small btn-outline" href="saidas.php?editar=<?= (int)$s['id'] ?>">Editar</a><a class="btn btn-small" href="reservas.php?saida_id=<?= (int)$s['id'] ?>">Reservar</a></td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$saidas): ?><tr><td colspan="6">Nenhuma saída cadastrada.</td></tr><?php endif; ?>
    </tbody></table></div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
