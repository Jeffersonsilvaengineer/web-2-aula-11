<?php
require 'conexao.php';
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $classificacao = (int) $_POST['classificacao'];
    $nota = $_POST['nota_usuario'];
    if (!in_array($classificacao, [0,10,12,14,16,18])) {
        echo 'Classificação inválida!';
    } elseif ($classificacao > $_SESSION['idade']) {
        echo 'Você não pode cadastrar um filme com classificação maior que sua idade!';
    } elseif (!is_numeric($nota) || $nota < 0 || $nota > 10) {
        echo 'A nota deve ser de 0 a 10!';
    } else {
        $comando = $conexao->prepare('INSERT INTO filmes (id_usuario,nome,descricao,foto,link,classificacao,nota_usuario) VALUES (?,?,?,?,?,?,?)');
        $comando->execute([$_SESSION['id_usuario'],$_POST['nome'],$_POST['descricao'],$_POST['foto'],$_POST['link'],$classificacao,$nota]);
        header('Location: filmes.php');
        exit;
    }
}
?>
<meta charset="UTF-8">
<h2>Novo filme</h2>
<p>Sua idade: <?= texto($_SESSION['idade']) ?> anos</p>
<form method="post">
    Nome: <input name="nome" required><br><br>
    Descrição: <textarea name="descricao" required></textarea><br><br>
    Foto (endereço da imagem): <input type="url" name="foto" required><br><br>
    Link: <input type="url" name="link" required><br><br>
    Classificação (L = 0): <input type="number" name="classificacao" min="0" max="18" required><br><br>
    Nota (0 a 10): <input type="number" name="nota_usuario" min="0" max="10" step="0.1" required><br><br>
    <button>Salvar filme</button>
</form>
<p><a href="filmes.php">Voltar</a></p>
