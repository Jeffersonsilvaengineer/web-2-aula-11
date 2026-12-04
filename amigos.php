<?php
require 'conexao.php';
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}
$id = $_SESSION['id_usuario'];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $amigo = (int) $_POST['id_amigo'];
    $consulta = $conexao->prepare('SELECT id FROM usuarios WHERE id = ? AND id <> ?');
    $consulta->execute([$amigo,$id]);
    if ($consulta->fetch()) {
        if ($_POST['acao'] == 'solicitar') {
            $consulta = $conexao->prepare('SELECT * FROM amigos WHERE id_usuario = ? AND id_amigo = ?');
            $consulta->execute([$id,$amigo]);
            if (!$consulta->fetch()) {
                $consulta = $conexao->prepare('SELECT * FROM pendente WHERE id_usuario = ? AND id_amigo = ?');
                $consulta->execute([$amigo,$id]);
                if (!$consulta->fetch()) {
                    $comando = $conexao->prepare('INSERT IGNORE INTO pendente VALUES (?,?)');
                    $comando->execute([$id,$amigo]);
                }
            }
        }
        if ($_POST['acao'] == 'aprovar') {
            $consulta = $conexao->prepare('SELECT * FROM pendente WHERE id_usuario = ? AND id_amigo = ?');
            $consulta->execute([$amigo,$id]);
            if ($consulta->fetch()) {
                $conexao->beginTransaction();
                $comando = $conexao->prepare('INSERT IGNORE INTO amigos VALUES (?,?)');
                $comando->execute([$id,$amigo]);
                $comando->execute([$amigo,$id]);
                $comando = $conexao->prepare('DELETE FROM pendente WHERE (id_usuario = ? AND id_amigo = ?) OR (id_usuario = ? AND id_amigo = ?)');
                $comando->execute([$amigo,$id,$id,$amigo]);
                $conexao->commit();
            }
        }
    }
    header('Location: amigos.php');
    exit;
}
$consulta = $conexao->prepare('SELECT * FROM usuarios WHERE id <> ? ORDER BY nome');
$consulta->execute([$id]);
?>
<meta charset="UTF-8">
<h2>Amigos</h2>
<p>Usuário: <?= texto($_SESSION['nome']) ?></p>
<?php while ($usuario = $consulta->fetch(PDO::FETCH_ASSOC)) {
    $outro = $usuario['id'];
    $verifica = $conexao->prepare('SELECT * FROM amigos WHERE id_usuario = ? AND id_amigo = ?');
    $verifica->execute([$id,$outro]);
    $amizade = $verifica->fetch();
    $verifica = $conexao->prepare('SELECT * FROM pendente WHERE id_usuario = ? AND id_amigo = ?');
    $verifica->execute([$outro,$id]);
    $recebida = $verifica->fetch();
    $verifica->execute([$id,$outro]);
    $enviada = $verifica->fetch();
?>
    <p><?= texto($usuario['nome']) ?> (<?= texto($usuario['email']) ?>)</p>
    <?php if ($amizade) { ?>
        Amigo
    <?php } elseif ($enviada) { ?>
        Solicitação enviada
    <?php } else { ?>
        <form method="post">
            <input type="hidden" name="id_amigo" value="<?= $outro ?>">
            <button name="acao" value="<?= $recebida ? 'aprovar' : 'solicitar' ?>"><?= $recebida ? 'Aprovar amizade' : 'Solicitar amizade' ?></button>
        </form>
    <?php } ?>
    <hr>
<?php } ?>
<a href="filmes.php">Voltar</a>
