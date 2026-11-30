<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();
$q = trim((string)($_GET['q'] ?? ''));
$sql = 'SELECT codigo,nome,email,cidade,estado FROM usuarios';
$params = [];
if ($q !== '') { $sql .= ' WHERE nome LIKE ? OR email LIKE ?'; $params = ["%{$q}%","%{$q}%"]; }
$sql .= ' ORDER BY nome';
$stmt = db()->prepare($sql); $stmt->execute($params); $users = $stmt->fetchAll();
$pageTitle = 'Alunos';
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading heading-row"><div><span class="eyebrow">GERENCIAMENTO</span><h1>Alunos cadastrados</h1><p>Consulte e administre os registros do sistema.</p></div><a class="btn" href="cadastro.php">+ Novo aluno</a></section>
<section class="content-card">
<form class="search-form" method="get"><label class="sr-only" for="q">Buscar aluno</label><input id="q" name="q" value="<?= e($q) ?>" placeholder="Buscar por nome ou e-mail"><button class="btn btn-small" type="submit">Buscar</button><?php if ($q !== ''): ?><a class="btn btn-outline btn-small" href="usuarios.php">Limpar</a><?php endif; ?></form>
<div class="table-wrap"><table><thead><tr><th>Nome</th><th>E-mail</th><th>Cidade</th><th>Ações</th></tr></thead><tbody>
<?php foreach ($users as $u): ?><tr><td><?= e($u['nome']) ?></td><td><?= e($u['email']) ?></td><td><?= e(trim(($u['cidade'] ?? '') . ' ' . ($u['estado'] ?? ''))) ?: '—' ?></td><td class="table-actions"><a href="editar.php?id=<?= (int)$u['codigo'] ?>">Editar</a><a class="danger-link" href="excluir.php?id=<?= (int)$u['codigo'] ?>">Excluir</a></td></tr><?php endforeach; ?>
<?php if (!$users): ?><tr><td colspan="4" class="empty">Nenhum aluno encontrado.</td></tr><?php endif; ?>
</tbody></table></div><p class="muted"><?= count($users) ?> registro(s) encontrado(s).</p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
