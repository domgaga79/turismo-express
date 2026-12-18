<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/ui.php';
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $dados = [
        trim($_POST['nome'] ?? ''),
        trim($_POST['cidade'] ?? ''),
        trim($_POST['estado'] ?? ''),
        trim($_POST['pais'] ?? 'Brasil'),
        trim($_POST['descricao'] ?? ''),
        trim($_POST['imagem'] ?? ''),
        isset($_POST['ativo']) ? 1 : 0,
    ];
    if ($dados[0] === '') {
        flash('error', 'Informe o nome do destino.');
        redirect('destinos.php');
    }
    if ($id > 0) {
        $stmt = $pdo->prepare('UPDATE destinos SET nome=?, cidade=?, estado=?, pais=?, descricao=?, imagem=?, ativo=? WHERE id=?');
        $stmt->execute(array_merge($dados, array($id)));
        flash('success', 'Destino atualizado.');
    } else {
        $stmt = $pdo->prepare('INSERT INTO destinos (nome, cidade, estado, pais, descricao, imagem, ativo) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute($dados);
        flash('success', 'Destino cadastrado.');
    }
    redirect('destinos.php');
}

if (isset($_GET['toggle'])) {
    $pdo->prepare('UPDATE destinos SET ativo = IF(ativo=1,0,1) WHERE id=?')->execute([(int) $_GET['toggle']]);
    flash('success', 'Status do destino atualizado.');
    redirect('destinos.php');
}

$edit = null;
if (isset($_GET['editar'])) {
    $stmt = $pdo->prepare('SELECT * FROM destinos WHERE id=?');
    $stmt->execute([(int) $_GET['editar']]);
    $edit = $stmt->fetch();
}
$destinos = $pdo->query('SELECT * FROM destinos ORDER BY ativo DESC, nome ASC')->fetchAll();
?>
<section class="page-title"><div><h1>Destinos</h1><p>Locais comercializados pela agência, com descrição e imagem para landing.</p></div></section>
<section class="grid grid-2">
    <div class="card">
        <h2><?= $edit ? 'Editar destino' : 'Novo destino' ?></h2>
        <form class="form" method="post">
            <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
            <label>Nome do destino <input name="nome" required value="<?= e($edit['nome'] ?? '') ?>"></label>
            <div class="form-row">
                <label>Cidade <input name="cidade" value="<?= e($edit['cidade'] ?? '') ?>"></label>
                <label>Estado <input name="estado" maxlength="2" value="<?= e($edit['estado'] ?? '') ?>"></label>
            </div>
            <label>País <input name="pais" value="<?= e($edit['pais'] ?? 'Brasil') ?>"></label>
            <label>URL da imagem <input name="imagem" placeholder="https://..." value="<?= e($edit['imagem'] ?? '') ?>"></label>
            <label>Descrição <textarea name="descricao"><?= e($edit['descricao'] ?? '') ?></textarea></label>
            <label style="display:flex;gap:8px;align-items:center"><input type="checkbox" name="ativo" style="width:auto" <?= (int)($edit['ativo'] ?? 1) === 1 ? 'checked' : '' ?>> Ativo</label>
            <div class="actions"><button class="btn">Salvar destino</button><?php if ($edit): ?><a class="btn btn-outline" href="destinos.php">Cancelar</a><?php endif; ?></div>
        </form>
    </div>
    <div class="card">
        <h2>Uso operacional</h2>
        <p style="color:#64748b;line-height:1.6">O destino alimenta os pacotes, a landing comercial e os filtros de venda. Mantenha imagem e descrição curtas para o WhatsApp e para o atendimento comercial.</p>
    </div>
</section>
<section class="card destinos-card" style="margin-top:16px">
    <h2>Destinos cadastrados</h2>

    <div class="destinos-list">
        <?php foreach ($destinos as $d): ?>
            <?php
                $local = trim(($d['cidade'] ?? '') . ' ' . ($d['estado'] ?? ''));
                $localCompleto = trim($local . (($d['pais'] ?? '') !== '' ? ' · ' . $d['pais'] : ''));
            ?>
            <article class="destino-item">
                <div class="destino-main">
                    <div class="destino-icon">🗺️</div>
                    <div class="destino-texto">
                        <strong><?= e($d['nome']) ?></strong>
                        <span><?= $localCompleto !== '' ? e($localCompleto) : 'Local não informado' ?></span>
                        <?php if (!empty($d['descricao'])): ?>
                            <small><?= e($d['descricao']) ?></small>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="destino-status">
                    <?= (int)$d['ativo'] === 1 ? '<span class="badge success">Ativo</span>' : '<span class="badge muted">Inativo</span>' ?>
                </div>

                <div class="destino-actions">
                    <a class="btn btn-small btn-outline" href="destinos.php?editar=<?= (int)$d['id'] ?>">Editar</a>
                    <a class="btn btn-small btn-warning" href="destinos.php?toggle=<?= (int)$d['id'] ?>">Ativar/Inativar</a>
                </div>
            </article>
        <?php endforeach; ?>

        <?php if (!$destinos): ?>
            <div class="info-empty">Nenhum destino cadastrado.</div>
        <?php endif; ?>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
