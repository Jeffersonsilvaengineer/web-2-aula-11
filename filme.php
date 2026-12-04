<?php
require 'conexao.php';
$id = (int) ($_GET['id'] ?? 0);
$consulta = $conexao->prepare('SELECT filmes.*, usuarios.nome AS autor FROM filmes JOIN usuarios ON filmes.id_usuario = usuarios.id WHERE filmes.id = ?');
$consulta->execute([$id]);
$filme = $consulta->fetch(PDO::FETCH_ASSOC);
if (!$filme) {
    exit('Filme não encontrado!');
}
$logado = isset($_SESSION['id_usuario']);
$amigo = false;
if ($logado) {
    $usuario = $_SESSION['id_usuario'];
    $consulta = $conexao->prepare('SELECT * FROM amigos WHERE id_usuario = ? AND id_amigo = ?');
    $consulta->execute([$usuario,$filme['id_usuario']]);
    $amigo = (bool) $consulta->fetch();
}
if ($logado && $_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($_POST['acao'] == 'curtir') {
        $comando = $conexao->prepare('INSERT IGNORE INTO curtidas VALUES (?,?)');
        $comando->execute([$usuario,$id]);
    }
    if ($_POST['acao'] == 'comentar' && $amigo && trim($_POST['comentario']) != '') {
        $comando = $conexao->prepare('INSERT INTO comentarios (id_usuario,id_filme,comentario) VALUES (?,?,?)');
        $comando->execute([$usuario,$id,$_POST['comentario']]);
    }
    header('Location: filme.php?id='.$id);
    exit;
}
$consulta = $conexao->prepare('SELECT COUNT(*) FROM curtidas WHERE id_filme = ?');
$consulta->execute([$id]);
$total = $consulta->fetchColumn();
?>
<meta charset="UTF-8">
<h2><?= texto($filme['nome']) ?></h2>
<img src="<?= texto($filme['foto']) ?>" width="200" alt="Foto do filme">
<p><?= texto($filme['descricao']) ?></p>
<p>Classificação: <?= $filme['classificacao'] == 0 ? 'L' : texto($filme['classificacao']).' anos' ?></p>
<p>Nota: <?= texto($filme['nota_usuario']) ?></p>
<p>Cadastrado por: <?= texto($filme['autor']) ?></p>
<p><a href="<?= texto($filme['link']) ?>">Link do filme</a></p>
<p>Curtidas: <?= $total ?></p>
<?php if ($logado) { ?>
    <form method="post"><button name="acao" value="curtir">Curtir</button></form>
<?php } ?>
<h3>Comentários</h3>
<?php if ($amigo) { ?>
    <form method="post">
        <textarea name="comentario" required></textarea><br>
        <button name="acao" value="comentar">Comentar</button>
    </form>
    <?php
    $consulta = $conexao->prepare('SELECT comentarios.*, usuarios.nome FROM comentarios JOIN usuarios ON comentarios.id_usuario = usuarios.id WHERE id_filme = ? ORDER BY comentarios.id DESC');
    $consulta->execute([$id]);
    while ($comentario = $consulta->fetch(PDO::FETCH_ASSOC)) { ?>
        <p><?= texto($comentario['nome']) ?>: <?= texto($comentario['comentario']) ?></p>
    <?php } ?>
<?php } else { ?>
    <p>Somente amigos de quem cadastrou o filme podem ver e escrever comentários.</p>
<?php } ?>
<p><a href="filmes.php">Voltar</a></p>
