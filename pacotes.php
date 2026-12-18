<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/ui.php';

require_login();

$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $titulo = trim($_POST['titulo'] ?? '');
    $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $titulo), '-'));

    $dados = array(
        (int) ($_POST['destino_id'] ?? 0),
        $titulo,
        $slug,
        trim($_POST['descricao'] ?? ''),
        trim($_POST['roteiro'] ?? ''),
        money_to_float($_POST['valor_base'] ?? '0'),
        (int) ($_POST['duracao_dias'] ?? 1),
        trim($_POST['incluso'] ?? ''),
        trim($_POST['nao_incluso'] ?? ''),
        isset($_POST['ativo']) ? 1 : 0,
    );

    if ($dados[0] <= 0 || $titulo === '') {
        flash('error', 'Informe destino e título do pacote.');
        redirect('pacotes.php');
    }

    if ($id > 0) {
        $stmt = $pdo->prepare('UPDATE pacotes SET destino_id=?, titulo=?, slug=?, descricao=?, roteiro=?, valor_base=?, duracao_dias=?, incluso=?, nao_incluso=?, ativo=? WHERE id=?');
        $stmt->execute(array_merge($dados, array($id)));
        flash('success', 'Pacote atualizado.');
    } else {
        $stmt = $pdo->prepare('INSERT INTO pacotes (destino_id, titulo, slug, descricao, roteiro, valor_base, duracao_dias, incluso, nao_incluso, ativo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute($dados);
        flash('success', 'Pacote cadastrado.');
    }

    redirect('pacotes.php');
}

if (isset($_GET['toggle'])) {
    $pdo->prepare('UPDATE pacotes SET ativo = IF(ativo=1,0,1) WHERE id=?')->execute(array((int) $_GET['toggle']));
    flash('success', 'Status do pacote atualizado.');
    redirect('pacotes.php');
}

$edit = null;
if (isset($_GET['editar'])) {
    $stmt = $pdo->prepare('SELECT * FROM pacotes WHERE id=?');
    $stmt->execute(array((int) $_GET['editar']));
    $edit = $stmt->fetch();
}

$destinos = $pdo->query('SELECT id, nome FROM destinos WHERE ativo = 1 ORDER BY nome')->fetchAll();
$pacotes = $pdo->query('SELECT p.*, d.nome AS destino FROM pacotes p INNER JOIN destinos d ON d.id = p.destino_id ORDER BY p.ativo DESC, p.created_at DESC')->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<section class="page-title">
    <div>
        <h1>Pacotes</h1>
        <p>Produtos turísticos com roteiro, duração, valor base e itens inclusos.</p>
    </div>
</section>

<section class="grid grid-2">
    <div class="card">
        <h2><?= $edit ? 'Editar pacote' : 'Novo pacote' ?></h2>

        <form class="form" method="post">
            <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">

            <label>Destino
                <select name="destino_id" required>
                    <option value="">Selecione</option>
                    <?php foreach ($destinos as $d): ?>
                        <option value="<?= (int)$d['id'] ?>" <?= (int)($edit['destino_id'] ?? 0) === (int)$d['id'] ? 'selected' : '' ?>>
                            <?= e($d['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>Título do pacote
                <input name="titulo" required value="<?= e($edit['titulo'] ?? '') ?>">
            </label>

            <div class="form-row">
                <label>Valor base por pessoa
                    <input data-money name="valor_base" value="<?= e(isset($edit['valor_base']) ? number_format((float)$edit['valor_base'], 2, ',', '.') : '') ?>">
                </label>

                <label>Duração em dias
                    <input type="number" name="duracao_dias" min="1" value="<?= (int)($edit['duracao_dias'] ?? 1) ?>">
                </label>
            </div>

            <label>Descrição comercial
                <textarea name="descricao"><?= e($edit['descricao'] ?? '') ?></textarea>
            </label>

            <label>Roteiro resumido
                <textarea name="roteiro"><?= e($edit['roteiro'] ?? '') ?></textarea>
            </label>

            <div class="form-row">
                <label>Incluso
                    <textarea name="incluso"><?= e($edit['incluso'] ?? '') ?></textarea>
                </label>

                <label>Não incluso
                    <textarea name="nao_incluso"><?= e($edit['nao_incluso'] ?? '') ?></textarea>
                </label>
            </div>

            <label style="display:flex;gap:8px;align-items:center">
                <input type="checkbox" name="ativo" style="width:auto" <?= (int)($edit['ativo'] ?? 1) === 1 ? 'checked' : '' ?>>
                Ativo
            </label>

            <div class="actions">
                <button class="btn">Salvar pacote</button>
                <?php if ($edit): ?>
                    <a class="btn btn-outline" href="pacotes.php">Cancelar</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="card">
        <h2>Padrão comercial Bacuri</h2>
        <p style="color:#64748b;line-height:1.6">
            Cada pacote deve ter promessa clara, preço base, roteiro objetivo e regras do que está incluso.
            Isso facilita venda por WhatsApp, geração de voucher e fechamento financeiro.
        </p>
    </div>
</section>

<section class="card pacotes-card" style="margin-top:16px">
    <h2>Pacotes cadastrados</h2>

    <div class="pacotes-list">
        <?php foreach ($pacotes as $p): ?>
            <article class="pacote-item">
                <div class="pacote-main">
                    <div class="pacote-icon">🧳</div>
                    <div class="pacote-texto">
                        <strong><?= e($p['titulo']) ?></strong>
                        <span><?= e($p['descricao']) ?></span>
                        <small>Destino: <?= e($p['destino']) ?></small>
                    </div>
                </div>

                <div class="pacote-meta">
                    <span class="info-chip"><?= brl($p['valor_base']) ?></span>
                    <span class="info-chip"><?= (int)$p['duracao_dias'] ?> dia(s)</span>
                </div>

                <div class="pacote-status">
                    <?= (int)$p['ativo'] === 1 ? '<span class="badge success">Ativo</span>' : '<span class="badge muted">Inativo</span>' ?>
                </div>

                <div class="pacote-actions">
                    <a class="btn btn-small btn-outline" href="pacotes.php?editar=<?= (int)$p['id'] ?>">Editar</a>
                    <a class="btn btn-small btn-warning" href="pacotes.php?toggle=<?= (int)$p['id'] ?>">Ativar/Inativar</a>
                </div>
            </article>
        <?php endforeach; ?>

        <?php if (!$pacotes): ?>
            <div class="info-empty">Nenhum pacote cadastrado.</div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
