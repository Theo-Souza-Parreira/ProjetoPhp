<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) redirect('usuarios.php');
$stmt = db()->prepare('SELECT codigo,nome,email FROM usuarios WHERE codigo=?');
$stmt->execute([$id]); $user = $stmt->fetch();
if (!$user) { flash('Cadastro não encontrado.', 'warning'); redirect('usuarios.php'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    db()->prepare('DELETE FROM usuarios WHERE codigo=?')->execute([$id]);
    flash('Cadastro excluído.'); redirect('usuarios.php');
}
$pageTitle = 'Excluir aluno';
require __DIR__ . '/includes/header.php';
?>
<section class="form-wrap"><div class="form-intro"><span class="eyebrow">EXCLUSÃO</span><h1>Remover cadastro?</h1><p>Esta ação não poderá ser desfeita.</p></div><div class="content-card"><p>Confirma a exclusão de <strong><?= e($user['nome']) ?></strong> (<?= e($user['email']) ?>)?</p><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><button class="btn btn-danger" type="submit">Sim, excluir</button> <a class="btn btn-outline" href="usuarios.php">Cancelar</a></form></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
