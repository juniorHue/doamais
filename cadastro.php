<?php
$titulo = 'Cadastro';
require_once __DIR__ . '/config.php';

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $tipo = ($_POST['tipo'] ?? '') === 'ong' ? 'ong' : 'doador';

    if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Informe seu nome e um e-mail válido.';
    } elseif (strlen($senha) < 6) {
        $erro = 'A senha deve ter pelo menos 6 caracteres.';
    } else {
        $st = $pdo->prepare('SELECT id FROM usuarios WHERE email = ?');
        $st->execute([$email]);
        if ($st->fetch()) {
            $erro = 'Este e-mail já está cadastrado.';
        } else {
            $st = $pdo->prepare('INSERT INTO usuarios (nome, email, senha_hash, tipo) VALUES (?, ?, ?, ?)');
            $st->execute([$nome, $email, password_hash($senha, PASSWORD_DEFAULT), $tipo]);
            $_SESSION['usuario_id'] = $pdo->lastInsertId();
            $_SESSION['usuario_nome'] = $nome;
            header('Location: painel.php');
            exit;
        }
    }
}
require 'header.php';
?>
<section class="container secao estreita">
    <h1>Crie sua conta</h1>
    <?php if ($erro): ?><div class="alerta erro"><?= e($erro) ?></div><?php endif; ?>
    <form method="post" class="form">
        <label>Nome<input type="text" name="nome" value="<?= e($_POST['nome'] ?? '') ?>" required></label>
        <label>E-mail<input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required></label>
        <label>Senha<input type="password" name="senha" minlength="6" required></label>
        <label>Eu sou
            <select name="tipo">
                <option value="doador">Doador</option>
                <option value="ong">ONG / Instituição</option>
            </select>
        </label>
        <button class="btn" type="submit">Cadastrar</button>
        <p class="pequeno">Já tem conta? <a href="login.php">Entrar</a></p>
    </form>
</section>
<?php require 'footer.php'; ?>
