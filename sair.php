<?php
require 'conexao.php';
$_SESSION = [];
session_destroy();
header('Location: login.php');
exit;
