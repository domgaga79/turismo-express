<?php
require_once __DIR__ . '/config/db.php';
$config = get_config();
$pacotes = [];
try {
    $pacotes = db()->query('SELECT p.*, d.nome AS destino, d.imagem FROM pacotes p INNER JOIN destinos d ON d.id = p.destino_id WHERE p.ativo = 1 ORDER BY p.created_at DESC LIMIT 6')->fetchAll();
} catch (Throwable $e) {}
$whats = preg_replace('/\D+/', '', (string)($config['whatsapp'] ?? ''));
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($config['nome_agencia'] ?? 'Turismo Express') ?> · Pacotes, excursões e viagens</title>
    <meta name="description" content="Agência de turismo com pacotes, excursões, reservas e atendimento por WhatsApp.">
    <meta name="theme-color" content="#0f766e">
    <link rel="icon" type="image/svg+xml" href="assets/img/favicon.svg?v=20260613-1">
    <link rel="alternate icon" type="image/png" href="assets/img/favicon.png?v=20260613-1">
    <link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png?v=20260613-1">
    <meta property="og:title" content="<?= e($config['nome_agencia'] ?? 'Turismo Express') ?>">
    <meta property="og:description" content="Pacotes, excursões, reservas e atendimento por WhatsApp.">
    <meta property="og:image" content="assets/img/og-turismo-express.png?v=20260613-1">
    <link rel="stylesheet" href="assets/css/style.css?v=20260613-1">
</head>
<body class="landing-body">
<header class="landing-hero" id="inicio">
    <div class="landing-container">
        <nav class="landing-nav">
            <strong style="font-size:24px">✈️ <?= e($config['nome_agencia'] ?? 'Turismo Express') ?></strong>
            <div class="actions"><a href="#pacotes" class="btn btn-outline">Ver pacotes</a><a href="#contato" class="btn">Solicitar orçamento</a></div>
        </nav>
        <div class="landing-grid">
            <div>
                <h1>Viagens, excursões e experiências com atendimento organizado.</h1>
                <p>Pacotes turísticos com reserva controlada, vagas por saída, voucher profissional, contrato, pagamentos e acompanhamento pelo WhatsApp.</p>
                <div class="actions" style="margin-top:24px"><a href="#contato" class="btn">Quero viajar</a><?php if($whats): ?><a class="btn btn-outline" href="https://wa.me/<?= e($whats) ?>" target="_blank">Falar no WhatsApp</a><?php endif; ?></div>
            </div>
            <div class="lead-card" style="color:#14213d">
                <h2>Atendimento rápido</h2>
                <p style="color:#64748b;line-height:1.6">Informe seus dados e a equipe retorna com roteiros, datas, vagas e condições de pagamento.</p>
                <form class="form" method="post" action="processa_lead.php">
                    <label>Nome <input name="nome" required></label>
                    <label>WhatsApp <input name="telefone" required></label>
                    <label>Pacote de interesse
                        <select name="pacote_id"><option value="">Ainda não escolhi</option><?php foreach($pacotes as $p): ?><option value="<?= (int)$p['id'] ?>"><?= e($p['titulo']) ?></option><?php endforeach; ?></select>
                    </label>
                    <button class="btn">Enviar interesse</button>
                </form>
            </div>
        </div>
    </div>
</header>
<section class="landing-section" id="pacotes">
    <div class="landing-container">
        <div class="page-title"><div><h1>Pacotes em destaque</h1><p>Roteiros cadastrados no painel administrativo.</p></div></div>
        <div class="landing-cards">
            <?php foreach($pacotes as $p): ?>
                <article class="lead-card">
                    <?php if(!empty($p['imagem'])): ?><img src="<?= e($p['imagem']) ?>" alt="<?= e($p['destino']) ?>" style="width:100%;height:180px;object-fit:cover;border-radius:18px;margin-bottom:14px"><?php endif; ?>
                    <span class="badge info"><?= e($p['destino']) ?></span>
                    <h2><?= e($p['titulo']) ?></h2>
                    <p style="color:#64748b;line-height:1.6"><?= e($p['descricao']) ?></p>
                    <strong style="font-size:24px"><?= brl($p['valor_base']) ?></strong><small style="color:#64748b"> por pessoa</small>
                </article>
            <?php endforeach; ?>
            <?php if(!$pacotes): ?><div class="lead-card"><h2>Cadastre pacotes no painel</h2><p>Os pacotes ativos aparecerão automaticamente aqui.</p></div><?php endif; ?>
        </div>
    </div>
</section>
<section class="landing-section" style="background:#fff">
    <div class="landing-container landing-cards">
        <div class="lead-card"><h2>Reservas controladas</h2><p>Controle vagas por saída, pré-reservas, confirmações e cancelamentos.</p></div>
        <div class="lead-card"><h2>Voucher e contrato</h2><p>Gere documento de viagem e contrato em layout pronto para imprimir ou salvar em PDF.</p></div>
        <div class="lead-card"><h2>Financeiro integrado</h2><p>Registre sinal, parcelas, Pix, cartão, dinheiro e acompanhe saldo a receber.</p></div>
    </div>
</section>
<section class="landing-section" id="contato">
    <div class="landing-container grid grid-2">
        <div><h1>Solicite seu pacote</h1><p style="color:#64748b;line-height:1.7">Preencha o formulário e nossa equipe retorna com as opções disponíveis. Também é possível falar direto pelo WhatsApp.</p></div>
        <form class="lead-card form" method="post" action="processa_lead.php">
            <label>Nome <input name="nome" required></label>
            <div class="form-row"><label>WhatsApp <input name="telefone" required></label><label>E-mail <input type="email" name="email"></label></div>
            <label>Pacote de interesse <select name="pacote_id"><option value="">A definir</option><?php foreach($pacotes as $p): ?><option value="<?= (int)$p['id'] ?>"><?= e($p['titulo']) ?></option><?php endforeach; ?></select></label>
            <label>Mensagem <textarea name="mensagem" placeholder="Destino, quantidade de pessoas, data desejada..."></textarea></label>
            <button class="btn">Solicitar atendimento</button>
        </form>
    </div>
</section>
<footer style="padding:28px 20px;text-align:center;color:#64748b;background:#f1f5f9">Bacuri Digital · Turismo Express · Sistema de agência de turismo</footer>
</body>
</html>
