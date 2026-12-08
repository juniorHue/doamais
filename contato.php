<?php
$titulo = 'Contato';
require 'header.php';

$erro = $ok = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $assunto = trim($_POST['assunto'] ?? '');
    $mensagem = trim($_POST['mensagem'] ?? '');

    if ($nome === '' || $assunto === '' || $mensagem === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Preencha todos os campos com um e-mail válido.';
    } else {
        $st = $pdo->prepare('INSERT INTO mensagens (nome, email, assunto, mensagem) VALUES (?, ?, ?, ?)');
        $st->execute([$nome, $email, $assunto, $mensagem]);
        $ok = 'Mensagem enviada! Responderemos em breve.';
        $_POST = [];
    }
}
?>
<section class="container secao estreita">
    <h1>Contato</h1>
    <p>Dúvidas, sugestões ou quer ser parceiro? Fale com a gente.</p>
    <?php if ($erro): ?><div class="alerta erro"><?= e($erro) ?></div><?php endif; ?>
    <?php if ($ok): ?><div class="alerta ok"><?= e($ok) ?></div><?php endif; ?>
    <form method="post" class="form">
        <label>Nome<input type="text" name="nome" value="<?= e($_POST['nome'] ?? '') ?>" required></label>
        <label>E-mail<input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required></label>
        <label>Assunto<input type="text" name="assunto" value="<?= e($_POST['assunto'] ?? '') ?>" required></label>
        <label>Mensagem<textarea name="mensagem" rows="5" required><?= e($_POST['mensagem'] ?? '') ?></textarea></label>
        <button class="btn" type="submit">Enviar mensagem</button>
    </form>
</section>
<?php require 'footer.php'; ?>
