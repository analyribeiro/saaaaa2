<?php
// verifica_login.php

// Inclui a conexão (que já inicia a sessão)
include_once 'conexao.php'; 
// (Usar 'include_once' evita problemas se 'conexao.php' já foi incluído)

// Verifica se a variável de sessão 'user_id' NÃO está definida
if (!isset($_SESSION['user_id'])) {
    // Se não estiver logado, redireciona para a página de login
    header("Location: login.php");
    exit; // Para a execução do script
}

// Se chegou até aqui, o usuário está logado.
// Podemos guardar o ID e o nome em variáveis para facilitar o uso
$user_id_logado = $_SESSION['user_id'];
$user_nome_logado = $_SESSION['user_nome'];

?>