<?php
require 'conexao.php';
$comando = $conexao->query('SELECT filmes.*, usuarios.nome AS autor FROM filmes JOIN usuarios ON filmes.id_usuario = usuarios.id ORDER BY filmes.id DESC');
?>
<meta charset="UTF-8">
<h1>Sugestão de filmes</h1>
<?php if (isset($_SESSION['id_usuario'])) { ?>
    <p>Olá, <?= texto($_SESSION['nome']) ?>! Idade: <?= texto($_SESSION['idade']) ?> anos.</p>
    <a href="novo_filme.php">Novo filme</a> | <a href="amigos.php">Amigos</a> | <a href="sair.php">Sair</a>
<?php } else { ?>
    <a href="cadastro.php">Cadastro</a> | <a href="login.php">Login</a>
<?php } ?>
<h2>Filmes</h2>
<?php while ($filme = $comando->fetch(PDO::FETCH_ASSOC)) { ?>
    <a href="filme.php?id=<?= $filme['id'] ?>"><img src="<?= texto($filme['foto']) ?>" width="150" alt="Foto do filme"></a><br>
    <?= texto($filme['nome']) ?><br>
    Nota: <?= texto($filme['nota_usuario']) ?><br>
    Cadastrado por: <?= texto($filme['autor']) ?><br>
    <?php
    $curtidas = $conexao->prepare('SELECT COUNT(*) FROM curtidas WHERE id_filme = ?');
    $curtidas->execute([$filme['id']]);
    ?>
    Curtidas: <?= $curtidas->fetchColumn() ?><br>
    <hr>
<?php } ?>
