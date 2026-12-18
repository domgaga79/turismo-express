<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/ui.php';

require_role(['ADMIN']);

$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dados = [
        trim($_POST['nome_agencia'] ?? 'Turismo Express'),
        trim($_POST['whatsapp'] ?? ''),
        trim($_POST['email'] ?? ''),
        trim($_POST['cnpj'] ?? ''),
        trim($_POST['endereco'] ?? ''),
        trim($_POST['logo'] ?? ''),
    ];

    $id = (int)($_POST['id'] ?? 0);

    if ($id > 0) {
        $stmt = $pdo->prepare('UPDATE configuracoes SET nome_agencia=?, whatsapp=?, email=?, cnpj=?, endereco=?, logo=? WHERE id=?');
        $stmt->execute(array_merge($dados, array($id)));
    } else {
        $stmt = $pdo->prepare('INSERT INTO configuracoes (nome_agencia, whatsapp, email, cnpj, endereco, logo) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute($dados);
    }

    flash('success', 'Configurações atualizadas.');
    redirect('configuracoes.php');
}

require_once __DIR__ . '/includes/header.php';

$config = get_config();
?>
<section class="page-title">
    <div>
        <h1>Configurações</h1>
        <p>Identidade da agência, contatos e dados exibidos em voucher, contrato e landing.</p>
    </div>
</section>

<section class="grid grid-2">
    <div class="card">
        <h2>Dados da agência</h2>

        <form class="form" method="post">
            <input type="hidden" name="id" value="<?= (int)($config['id'] ?? 0) ?>">

            <label>
                Nome da agência
                <input name="nome_agencia" required value="<?= e($config['nome_agencia'] ?? 'Turismo Express') ?>">
            </label>

            <div class="form-row">
                <label>
                    WhatsApp com DDI
                    <input name="whatsapp" value="<?= e($config['whatsapp'] ?? '') ?>">
                </label>

                <label>
                    E-mail
                    <input type="email" name="email" value="<?= e($config['email'] ?? '') ?>">
                </label>
            </div>

            <label>
                CNPJ
                <input name="cnpj" value="<?= e($config['cnpj'] ?? '') ?>">
            </label>

            <label>
                Endereço
                <input name="endereco" value="<?= e($config['endereco'] ?? '') ?>">
            </label>

            <label>
                URL da logo
                <input name="logo" placeholder="assets/img/logo.png ou https://..." value="<?= e($config['logo'] ?? '') ?>">
            </label>

            <button class="btn">Salvar configurações</button>
        </form>
    </div>

    <div class="card">
        <h2>Usuário inicial</h2>
        <p style="color:#64748b;line-height:1.6">
            O pacote vem com usuário padrão <strong>admin@turismo.local</strong>.
            Após instalar, altere a senha diretamente no banco ou pela tela de usuários.
        </p>
        <a class="btn btn-outline" href="landing-page.php" target="_blank">Abrir landing pública</a>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
