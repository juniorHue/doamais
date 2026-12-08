<?php
require_once __DIR__ . '/config.php';
if (empty($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}
$titulo = 'Painel';

$st = $pdo->prepare('SELECT nome, email, tipo, criado_em FROM usuarios WHERE id = ?');
$st->execute([$_SESSION['usuario_id']]);
$u = $st->fetch();
$total = $pdo->query('SELECT COUNT(*) FROM usuarios')->fetchColumn();

require 'header.php';
?>
<section class="container secao estreita">
    <h1>Olá, <?= e($u['nome']) ?>!</h1>
    <div class="alerta ok">Login realizado com sucesso. Os dados abaixo vêm do banco de dados.</div>
    <div class="card">
        <p><strong>E-mail:</strong> <?= e($u['email']) ?></p>
        <p><strong>Tipo de conta:</strong> <?= $u['tipo'] === 'ong' ? 'ONG / Instituição' : 'Doador' ?></p>
        <p><strong>Membro desde:</strong> <?= date('d/m/Y', strtotime($u['criado_em'])) ?></p>
        <p><strong>Total de usuários na plataforma:</strong> <?= (int)$total ?></p>
    </div>
</section>
<?php require 'footer.php'; ?>
