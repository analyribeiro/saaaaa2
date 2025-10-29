<?php
// logout.php

// Inclui a conexão para iniciar a sessão
include 'conexao.php';

// Limpa todas as variáveis da sessão
$_SESSION = array();

// Destrói a sessão
session_destroy();

// Redireciona para a página de login
header("Location: login.php");
exit;
?>