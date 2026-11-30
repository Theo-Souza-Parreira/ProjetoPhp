<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (logged_in()) redirect('usuarios.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $password = $_POST['senha'] ?? '';
    if ($email && is_string($password)) {
        $stmt = db()->prepare('SELECT codigo, nome, email, senha FROM usuarios WHERE email = ? LIMIT 1');
        $stmt->execute([$email]); $user = $stmt->fetch();
        if ($user && password_verify($password, $user['senha'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$user['codigo'];
            $_SESSION['user_name'] = $user['nome'];
            flash('Bem-vindo(a), ' . $user['nome'] . '!');
            redirect('usuarios.php');
        }
    }
    $error = 'E-mail ou senha inválidos.';
}
$pageTitle = 'Entrar';
require __DIR__ . '/includes/header.php';
?>
<section class="form-wrap"><div class="form-intro"><span class="eyebrow">ÁREA RESTRITA</span><h1>Entre na sua conta</h1><p>Acesse o portal para consultar e gerenciar os cadastros.</p></div><div class="content-card">
<?php if ($error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
<form method="post" action="login.php">
<input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<label for="email">E-mail</label><input id="email" name="email" type="email" autocomplete="username" required>
<label for="senha">Senha</label><input id="senha" name="senha" type="password" autocomplete="current-password" required>
<button class="btn btn-full" type="submit">Entrar</button>
</form><p class="form-note">Ainda não tem cadastro? <a href="cadastro.php">Criar conta</a></p>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
