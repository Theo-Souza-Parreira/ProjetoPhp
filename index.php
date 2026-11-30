<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Início';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="hero-copy">
    <span class="eyebrow">ORGANIZAÇÃO ACADÊMICA</span>
    <h1>Seu espaço para <span>gerenciar alunos.</span></h1>
    <p>Um portal simples para cadastrar, consultar, atualizar e administrar informações de alunos em um só lugar.</p>
    <div class="actions">
      <?php if (logged_in()): ?><a class="btn" href="usuarios.php">Acessar alunos</a>
      <?php else: ?><a class="btn" href="login.php">Acessar o portal</a><a class="btn btn-outline" href="cadastro.php">Criar cadastro</a><?php endif; ?>
    </div>
  </div>
  <div class="hero-panel"><div class="panel-icon">✦</div><h2>Portal do Aluno</h2><p>Informações organizadas, acesso simples e navegação intuitiva.</p><div class="panel-line"></div><small>CADASTRO · CONSULTA · GERENCIAMENTO</small></div>
</section>
<section class="features">
  <article class="feature"><span>01</span><h2>Cadastro</h2><p>Registre alunos com dados pessoais e endereço.</p></article>
  <article class="feature"><span>02</span><h2>Consulta</h2><p>Encontre e visualize os registros cadastrados.</p></article>
  <article class="feature"><span>03</span><h2>Atualização</h2><p>Mantenha as informações sempre corretas.</p></article>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
