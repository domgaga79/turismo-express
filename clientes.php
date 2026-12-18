<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/ui.php';
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $dados = [
        trim($_POST['nome'] ?? ''),
        trim($_POST['cpf'] ?? ''),
        trim($_POST['telefone'] ?? ''),
        trim($_POST['email'] ?? ''),
        trim($_POST['cidade'] ?? ''),
        trim($_POST['observacoes'] ?? ''),
    ];
    if ($dados[0] === '') {
        flash('error', 'Informe o nome do cliente.');
        redirect('clientes.php');
    }
    if ($id > 0) {
        $stmt = $pdo->prepare('UPDATE clientes SET nome=?, cpf=?, telefone=?, email=?, cidade=?, observacoes=? WHERE id=?');
        $stmt->execute(array_merge($dados, array($id)));
        flash('success', 'Cliente atualizado com sucesso.');
    } else {
        $stmt = $pdo->prepare('INSERT INTO clientes (nome, cpf, telefone, email, cidade, observacoes) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute($dados);
        flash('success', 'Cliente cadastrado com sucesso.');
    }
    redirect('clientes.php');
}

if (isset($_GET['excluir'])) {
    $id = (int) $_GET['excluir'];
    try {
        $stmt = $pdo->prepare('DELETE FROM clientes WHERE id=?');
        $stmt->execute([$id]);
        flash('success', 'Cliente excluído.');
    } catch (Throwable $e) {
        flash('error', 'Não foi possível excluir. O cliente pode ter reservas vinculadas.');
    }
    redirect('clientes.php');
}

$edit = null;
if (isset($_GET['editar'])) {
    $stmt = $pdo->prepare('SELECT * FROM clientes WHERE id=?');
    $stmt->execute([(int) $_GET['editar']]);
    $edit = $stmt->fetch();
}

$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $stmt = $pdo->prepare('SELECT * FROM clientes WHERE nome LIKE ? OR telefone LIKE ? OR cpf LIKE ? ORDER BY nome');
    $like = '%' . $q . '%';
    $stmt->execute([$like, $like, $like]);
    $clientes = $stmt->fetchAll();
} else {
    $clientes = $pdo->query('SELECT * FROM clientes ORDER BY created_at DESC LIMIT 200')->fetchAll();
}
?>
<section class="page-title">
    <div><h1>Clientes</h1><p>Cadastro de passageiros, contratantes e interessados.</p></div>
</section>

<section class="grid grid-2">
    <div class="card">
        <h2><?= $edit ? 'Editar cliente' : 'Novo cliente' ?></h2>
        <form class="form" method="post">
            <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
            <label>Nome completo <input name="nome" required value="<?= e($edit['nome'] ?? '') ?>"></label>
            <div class="form-row">
                <label>CPF/Documento <input name="cpf" value="<?= e($edit['cpf'] ?? '') ?>"></label>
                <label>Telefone/WhatsApp <input name="telefone" value="<?= e($edit['telefone'] ?? '') ?>"></label>
            </div>
            <div class="form-row">
                <label>E-mail <input type="email" name="email" value="<?= e($edit['email'] ?? '') ?>"></label>
                <label>Cidade <input name="cidade" value="<?= e($edit['cidade'] ?? '') ?>"></label>
            </div>
            <label>Observações <textarea name="observacoes"><?= e($edit['observacoes'] ?? '') ?></textarea></label>
            <div class="actions">
                <button class="btn" type="submit">Salvar cliente</button>
                <?php if ($edit): ?><a class="btn btn-outline" href="clientes.php">Cancelar edição</a><?php endif; ?>
            </div>
        </form>
    </div>

    <div class="card">
        <h2>Buscar</h2>
        <form class="form" method="get">
            <label>Nome, telefone ou CPF <input name="q" value="<?= e($q) ?>"></label>
            <button class="btn btn-outline" type="submit">Pesquisar</button>
        </form>
    </div>
</section>

<section class="card" style="margin-top:16px">
    <h2>Clientes cadastrados</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Nome</th><th>Telefone</th><th>E-mail</th><th>Cidade</th><th>Criado em</th><th>Ações</th></tr></thead>
            <tbody>
            <?php foreach ($clientes as $c): ?>
                <tr>
                    <td><strong><?= e($c['nome']) ?></strong><br><small><?= e($c['cpf']) ?></small></td>
                    <td><?= e($c['telefone']) ?></td>
                    <td><?= e($c['email']) ?></td>
                    <td><?= e($c['cidade']) ?></td>
                    <td><?= datetime_br($c['created_at']) ?></td>
                    <td class="actions">
                        <a class="btn btn-small btn-outline" href="clientes.php?editar=<?= (int)$c['id'] ?>">Editar</a>
                        <a class="btn btn-small btn-danger" data-confirm="Excluir este cliente?" href="clientes.php?excluir=<?= (int)$c['id'] ?>">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$clientes): ?><tr><td colspan="6">Nenhum cliente encontrado.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
