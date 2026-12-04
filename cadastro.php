<?php
require 'conexao.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $nascimento = $_POST['nascimento'];
    $senha = hash('sha256', $_POST['senha']);
    $consulta = $conexao->prepare('SELECT id FROM usuarios WHERE email = ?');
    $consulta->execute([$email]);
    if ($consulta->fetch()) {
        echo 'E-mail já cadastrado!';
    } elseif ($nome == '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $nascimento == '' || $nascimento > date('Y-m-d') || $_POST['senha'] == '') {
        echo 'Preencha os dados corretamente!';
    } else {
        $comando = $conexao->prepare('INSERT INTO usuarios (nome,email,nascimento,senha) VALUES (?,?,?,?)');
        $comando->execute([$nome,$email,$nascimento,$senha]);
        echo 'Usuário cadastrado!';
    }
}
?>
<meta charset="UTF-8">
<h2>Cadastro</h2>
<form method="post">
    Nome: <input name="nome" required><br><br>
    E-mail: <input type="email" name="email" required><br><br>
    Nascimento: <input type="date" name="nascimento" required><br><br>
    Senha: <input type="password" name="senha" required><br><br>
    <button>Cadastrar</button>
</form>
<p><a href="login.php">Login</a></p>
