<?php
// index.php

/*
 * Este arquivo funciona como um roteador de entrada.
 * Ele verifica se o usuário já está logado na sessão.
 */

// 1. Inclui o arquivo de conexão.
// O 'conexao.php' já inicia a sessão (session_start())
include 'conexao.php'; 

// 2. Verifica se a variável de sessão 'user_id' EXISTE
if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
    
    // Se sim, o usuário está logado. Redireciona para o painel principal.
    header("Location: dashbord.php");
    exit; // Garante que o script pare de ser executado

} else {
    
    // Se não, o usuário não está logado. Redireciona para a página de login.
    header("Location: login.php");
    exit; // Garante que o script pare de ser executado
    
}

?>