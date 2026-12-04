<?php
require 'conexao.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $senha = hash('sha256', $_POST['senha']);
    $comando = $conexao->prepare('SELECT * FROM usuarios WHERE email = ? AND senha = ?');
    $comando->execute([$email,$senha]);
    $usuario = $comando->fetch(PDO::FETCH_ASSOC);
    if ($usuario) {
        session_regenerate_id(true);
        $_SESSION['id_usuario'] = $usuario['id'];
        $_SESSION['nome'] = $usuario['nome'];
        $nascimento = new DateTime($usuario['nascimento']);
        $_SESSION['idade'] = $nascimento->diff(new DateTime())->y;
        header('Location: filmes.php');
        exit;
    }
    echo 'E-mail ou senha incorretos!';
}
?>
<meta charset="UTF-8">
<h2>Login</h2>
<form method="post">
    E-mail: <input type="email" name="email" required><br><br>
    Senha: <input type="password" name="senha" required><br><br>
    <button>Entrar</button>
</form>
<p><a href="cadastro.php">Cadastro</a></p>
<p><a href="filmes.php">Filmes</a></p>
