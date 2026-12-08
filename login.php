<?php
$titulo = 'Login';
require_once __DIR__ . '/config.php';

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    $st = $pdo->prepare('SELECT * FROM usuarios WHERE email = ?');
    $st->execute([$email]);
    $u = $st->fetch();

    if ($u && password_verify($senha, $u['senha_hash'])) {
        session_regenerate_id(true);
        $_SESSION['usuario_id'] = $u['id'];
        $_SESSION['usuario_nome'] = $u['nome'];
        header('Location: painel.php');
        exit;
    }
    $erro = 'E-mail ou senha incorretos.';
}
require 'header.php';
?>
<section class="container secao estreita">
    <h1>Entrar</h1>
    <?php if ($erro): ?><div class="alerta erro"><?= e($erro) ?></div><?php endif; ?>
    <form method="post" class="form">
        <label>E-mail<input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required></label>
        <label>Senha<input type="password" name="senha" required></label>
        <button class="btn" type="submit">Entrar</button>
        <p class="pequeno">Ainda não tem conta? <a href="cadastro.php">Cadastre-se</a></p>
    </form>
</section>
<?php require 'footer.php'; ?>
