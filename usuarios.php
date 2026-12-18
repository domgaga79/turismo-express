<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/ui.php';
require_role(['ADMIN']);
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $papel = $_POST['papel'] ?? 'VENDEDOR';
    $ativo = isset($_POST['ativo']) ? 1 : 0;
    $senha = (string)($_POST['senha'] ?? '');

    if ($nome === '' || $email === '' || !in_array($papel, ['ADMIN','VENDEDOR','FINANCEIRO'], true)) {
        flash('error', 'Informe nome, e-mail e perfil válido.');
        redirect('usuarios.php');
    }

    try {
        if ($id > 0) {
            if ($senha !== '') {
                $hash = password_hash($senha, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare('UPDATE usuarios SET nome=?, email=?, papel=?, ativo=?, senha=? WHERE id=?');
                $stmt->execute([$nome, $email, $papel, $ativo, $hash, $id]);
            } else {
                $stmt = $pdo->prepare('UPDATE usuarios SET nome=?, email=?, papel=?, ativo=? WHERE id=?');
                $stmt->execute([$nome, $email, $papel, $ativo, $id]);
            }
            flash('success', 'Usuário atualizado.');
        } else {
            if ($senha === '') {
                flash('error', 'Informe a senha do novo usuário.');
                redirect('usuarios.php');
            }
            $stmt = $pdo->prepare('INSERT INTO usuarios (nome, email, senha, papel, ativo) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$nome, $email, password_hash($senha, PASSWORD_DEFAULT), $papel, $ativo]);
            flash('success', 'Usuário criado.');
        }
    } catch (Throwable $e) {
        flash('error', 'Não foi possível salvar. Verifique se o e-mail já existe.');
    }
    redirect('usuarios.php');
}

$edit = null;
if (isset($_GET['editar'])) {
    $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE id=?');
    $stmt->execute([(int)$_GET['editar']]);
    $edit = $stmt->fetch();
}
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    if ($id !== (int)current_user()['id']) {
        $pdo->prepare('UPDATE usuarios SET ativo=IF(ativo=1,0,1) WHERE id=?')->execute([$id]);
        flash('success', 'Status do usuário atualizado.');
    } else {
        flash('error', 'Você não pode inativar seu próprio usuário.');
    }
    redirect('usuarios.php');
}
$usuarios = $pdo->query('SELECT * FROM usuarios ORDER BY ativo DESC, nome')->fetchAll();
?>
<section class="page-title"><div><h1>Usuários</h1><p>Controle de acesso administrativo, vendas e financeiro.</p></div></section>
<section class="grid grid-2">
    <div class="card">
        <h2><?= $edit ? 'Editar usuário' : 'Novo usuário' ?></h2>
        <form class="form" method="post">
            <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
            <label>Nome <input name="nome" required value="<?= e($edit['nome'] ?? '') ?>"></label>
            <label>E-mail <input type="email" name="email" required value="<?= e($edit['email'] ?? '') ?>"></label>
            <div class="form-row">
                <label>Perfil
                    <select name="papel">
                        <?php foreach(['ADMIN'=>'Administrador','VENDEDOR'=>'Vendedor','FINANCEIRO'=>'Financeiro'] as $valor=>$label): ?>
                        <option value="<?= $valor ?>" <?= ($edit['papel'] ?? 'VENDEDOR') === $valor ? 'selected' : '' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Senha <?= $edit ? '(preencha só para alterar)' : '' ?><input type="password" name="senha" <?= $edit ? '' : 'required' ?>></label>
            </div>
            <label style="display:flex;gap:8px;align-items:center"><input type="checkbox" name="ativo" style="width:auto" <?= (int)($edit['ativo'] ?? 1) === 1 ? 'checked' : '' ?>> Ativo</label>
            <div class="actions"><button class="btn">Salvar usuário</button><?php if($edit): ?><a class="btn btn-outline" href="usuarios.php">Cancelar</a><?php endif; ?></div>
        </form>
    </div>
    <div class="card"><h2>Perfis</h2><p style="color:#64748b;line-height:1.7"><strong>ADMIN:</strong> acesso total.<br><strong>VENDEDOR:</strong> operação comercial, clientes, reservas e pacotes.<br><strong>FINANCEIRO:</strong> pagamentos e relatórios financeiros.</p></div>
</section>
<section class="card" style="margin-top:16px">
    <h2>Usuários cadastrados</h2>
    <div class="table-wrap"><table><thead><tr><th>Nome</th><th>E-mail</th><th>Perfil</th><th>Status</th><th>Ações</th></tr></thead><tbody>
    <?php foreach($usuarios as $u): ?>
        <tr><td><?= e($u['nome']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['papel']) ?></td><td><?= (int)$u['ativo']===1?'<span class="badge success">Ativo</span>':'<span class="badge muted">Inativo</span>' ?></td><td class="actions"><a class="btn btn-small btn-outline" href="usuarios.php?editar=<?= (int)$u['id'] ?>">Editar</a><a class="btn btn-small btn-warning" href="usuarios.php?toggle=<?= (int)$u['id'] ?>">Ativar/Inativar</a></td></tr>
    <?php endforeach; ?>
    </tbody></table></div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
