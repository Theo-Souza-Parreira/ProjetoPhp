<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) redirect('usuarios.php');
$stmt = db()->prepare('SELECT codigo,nome,email,rua,numero,bairro,cidade,estado FROM usuarios WHERE codigo=?');
$stmt->execute([$id]); $user = $stmt->fetch();
if (!$user) { flash('Cadastro não encontrado.', 'warning'); redirect('usuarios.php'); }
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    foreach (['nome','email','rua','numero','bairro','cidade','estado'] as $key) $user[$key] = trim((string)($_POST[$key] ?? ''));
    if ($user['nome'] === '') $errors[] = 'Informe o nome.';
    if (!filter_var($user['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Informe um e-mail válido.';
    if (strlen($user['estado']) > 2) $errors[] = 'Use a sigla do estado.';
    if (!$errors) {
        try {
            db()->prepare('UPDATE usuarios SET nome=?,email=?,rua=?,numero=?,bairro=?,cidade=?,estado=? WHERE codigo=?')
                ->execute([$user['nome'],$user['email'],$user['rua'],$user['numero'],$user['bairro'],$user['cidade'],strtoupper($user['estado']),$id]);
            flash('Dados atualizados.'); redirect('usuarios.php');
        } catch (PDOException $ex) { $errors[] = $ex->getCode() === '23000' ? 'Este e-mail já pertence a outro cadastro.' : 'Não foi possível atualizar os dados.'; }
    }
}
$pageTitle = 'Editar aluno';
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading"><span class="eyebrow">ATUALIZAÇÃO</span><h1>Editar cadastro</h1><p>Altere os dados e salve as modificações.</p></section>
<section class="content-card">
<?php foreach ($errors as $error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endforeach; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><div class="form-grid">
<?php foreach (['nome'=>'Nome completo','email'=>'E-mail','rua'=>'Rua','numero'=>'Número','bairro'=>'Bairro','cidade'=>'Cidade','estado'=>'Estado (UF)'] as $key=>$label): ?>
<div class="field <?= $key==='nome' || $key==='email' ? 'wide' : '' ?>"><label for="<?= e($key) ?>"><?= e($label) ?><?= in_array($key,['nome','email'],true) ? ' *' : '' ?></label><input id="<?= e($key) ?>" name="<?= e($key) ?>" value="<?= e($user[$key]) ?>" <?= $key==='email'?'type="email"':'' ?> <?= $key==='estado'?'maxlength="2"':'' ?> <?= in_array($key,['nome','email'],true)?'required':'' ?>></div>
<?php endforeach; ?></div><button class="btn" type="submit">Salvar alterações</button> <a class="btn btn-outline" href="usuarios.php">Cancelar</a></form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
