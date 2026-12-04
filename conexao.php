<?php
session_name('AULA11');
session_start();
$conexao = new PDO('mysql:host=localhost;dbname=sugestao_filmes;charset=utf8mb4', 'root', '');
function texto($valor) {
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}
?>
