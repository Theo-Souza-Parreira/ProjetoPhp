<?php
require_once __DIR__ . '/bootstrap.php';
$pageTitle = $pageTitle ?? 'Portal do Aluno';
$notice = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Portal acadêmico para gerenciamento de alunos.">
<title><?= e($pageTitle) ?> | Portal do Aluno</title>
<link rel="stylesheet" href="assets/css/style.css">
<script src="assets/js/app.js" defer></script>
</head>
<body>
<a class="skip-link" href="#conteudo">Pular para o conteúdo</a>
<header class="topbar">
  <a class="brand" href="index.php"><span class="brand-mark">PA</span> Portal do Aluno</a>
  <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="menu">Menu</button>
  <nav id="menu" class="nav" aria-label="Navegação principal">
    <a href="index.php">Início</a><a href="sobre.php">Sobre</a>
    <a href="contato.php">Contato</a>
    <?php if (logged_in()): ?>
      <a href="usuarios.php">Alunos</a><a href="cadastro.php">Cadastrar</a>
      <a class="nav-cta" href="logout.php">Sair</a>
    <?php else: ?><a class="nav-cta" href="login.php">Entrar</a><?php endif; ?>
  </nav>
</header>
<main id="conteudo" class="container">
<?php if ($notice): ?><div class="alert alert-<?= e($notice['type']) ?>" role="status"><?= e($notice['message']) ?></div><?php endif; ?>
