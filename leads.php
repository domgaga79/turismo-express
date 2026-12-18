<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/ui.php';
$pdo = db();

if (isset($_GET['status'], $_GET['id'])) {
    $status = $_GET['status'];
    if (in_array($status, ['NOVO','EM_ATENDIMENTO','CONVERTIDO','PERDIDO'], true)) {
        $pdo->prepare('UPDATE leads SET status=? WHERE id=?')->execute([$status, (int)$_GET['id']]);
        flash('success', 'Lead atualizado.');
    }
    redirect('leads.php');
}
$leads = $pdo->query('SELECT l.*, p.titulo AS pacote FROM leads l LEFT JOIN pacotes p ON p.id = l.pacote_id ORDER BY l.created_at DESC LIMIT 300')->fetchAll();
?>
<section class="page-title">
    <div>
        <h1>Leads</h1>
        <p>Interessados enviados pela landing pública e contatos comerciais.</p>
    </div>
    <a class="btn btn-outline" href="landing-page.php" target="_blank">Abrir landing</a>
</section>

<section class="card leads-card">
    <h2>Leads recebidos</h2>
    <div class="table-wrap leads-table-wrap">
        <table class="leads-table">
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Nome</th>
                    <th>Contato</th>
                    <th>Pacote</th>
                    <th>Mensagem</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach($leads as $l): ?>
                <tr>
                    <td><?= datetime_br($l['created_at']) ?></td>
                    <td><strong><?= e($l['nome']) ?></strong></td>
                    <td><?= e($l['telefone']) ?><br><small><?= e($l['email']) ?></small></td>
                    <td><?= e($l['pacote'] ?? '-') ?></td>
                    <td><?= e($l['mensagem']) ?></td>
                    <td><?= status_badge($l['status']) ?></td>
                    <td>
                        <div class="actions lead-actions">
                            <a class="btn btn-small btn-outline" target="_blank" href="https://wa.me/<?= preg_replace('/\D+/', '', (string)$l['telefone']) ?>?text=Ol%C3%A1%2C%20<?= urlencode($l['nome']) ?>%21%20Recebemos%20seu%20interesse%20em%20nossos%20pacotes%20de%20turismo.">WhatsApp</a>
                            <a class="btn btn-small" href="leads.php?id=<?= (int)$l['id'] ?>&status=EM_ATENDIMENTO">Atender</a>
                            <a class="btn btn-small btn-outline" href="leads.php?id=<?= (int)$l['id'] ?>&status=CONVERTIDO">Converter</a>
                            <a class="btn btn-small btn-danger" href="leads.php?id=<?= (int)$l['id'] ?>&status=PERDIDO">Perdido</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if(!$leads): ?><tr><td colspan="7">Nenhum lead recebido.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
