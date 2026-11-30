<?php
require_once __DIR__ . '/includes/bootstrap.php';
$errors = [];
$values = ['nome'=>'','email'=>'','rua'=>'','numero'=>'','bairro'=>'','cidade'=>'','estado'=>''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    foreach ($values as $key => $_) $values[$key] = trim((string)($_POST[$key] ?? ''));
    $password = $_POST['senha'] ?? '';
    if ($values['nome'] === '') $errors[] = 'Informe o nome.';
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Informe um e-mail válido.';
    if (!is_string($password) || strlen($password) < 8) $errors[] = 'A senha deve ter pelo menos 8 caracteres.';
    if ($values['estado'] !== '' && strlen($values['estado']) > 2) $errors[] = 'Use a sigla do estado (ex.: SP).';
    if (!$errors) {
        try {
            $sql = 'INSERT INTO usuarios (nome,email,senha,rua,numero,bairro,cidade,estado) VALUES (?,?,?,?,?,?,?,?)';
            db()->prepare($sql)->execute([$values['nome'],$values['email'],password_hash($password, PASSWORD_DEFAULT),$values['rua'],$values['numero'],$values['bairro'],$values['cidade'],strtoupper($values['estado'])]);
            flash('Cadastro realizado com sucesso. Faça login para continuar.');
            redirect('login.php');
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') $errors[] = 'Este e-mail já está cadastrado.';
            else $errors[] = 'Não foi possível concluir o cadastro. Verifique a conexão com o banco.';
        }
    }
}
$pageTitle = 'Cadastro';
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading"><span class="eyebrow">NOVO REGISTRO</span><h1>Cadastro de aluno</h1><p>Preencha os campos para criar uma conta.</p></section>
<section class="content-card">
<?php foreach ($errors as $error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endforeach; ?>
<form method="post" action="cadastro.php">
<input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<div class="form-grid"><div class="field wide"><label for="nome">Nome completo *</label><input id="nome" name="nome" value="<?= e($values['nome']) ?>" autocomplete="name" maxlength="120" required></div>
<div class="field"><label for="email">E-mail *</label><input id="email" name="email" type="email" value="<?= e($values['email']) ?>" autocomplete="email" maxlength="160" required></div>
<div class="field"><label for="senha">Senha * (mínimo 8 caracteres)</label><input id="senha" name="senha" type="password" minlength="8" autocomplete="new-password" required></div>
<div class="field"><label for="rua">Rua</label><input id="rua" name="rua" value="<?= e($values['rua']) ?>" autocomplete="address-line1"></div>
<div class="field"><label for="numero">Número</label><input id="numero" name="numero" value="<?= e($values['numero']) ?>"></div>
<div class="field"><label for="bairro">Bairro</label><input id="bairro" name="bairro" value="<?= e($values['bairro']) ?>" autocomplete="address-level3"></div>
<div class="field"><label for="cidade">Cidade</label><input id="cidade" name="cidade" value="<?= e($values['cidade']) ?>" autocomplete="address-level2"></div>
<div class="field"><label for="estado">Estado (UF)</label><input id="estado" name="estado" value="<?= e($values['estado']) ?>" maxlength="2" autocomplete="address-level1"></div></div>
<button class="btn" type="submit">Salvar cadastro</button></form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
