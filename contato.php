<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Contato';
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading"><span class="eyebrow">FALE CONOSCO</span><h1>Contato</h1><p>Este espaço apresenta os canais de contato do projeto acadêmico.</p></section>
<section class="content-card"><h2>Atendimento</h2><p>Para dúvidas sobre o funcionamento do sistema, procure o responsável pelo desenvolvimento ou o professor orientador.</p><p class="muted">Este formulário demonstrativo não envia mensagens.</p><form onsubmit="event.preventDefault(); alert('Formulário demonstrativo. Nenhuma mensagem foi enviada.');"><label for="nome">Nome</label><input id="nome" name="nome" autocomplete="name" required><label for="email">E-mail</label><input id="email" name="email" type="email" autocomplete="email" required><label for="mensagem">Mensagem</label><textarea id="mensagem" name="mensagem" rows="4" required></textarea><button class="btn" type="submit">Enviar demonstração</button></form></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
