<?php
// conexao.php

$db_host = 'localhost';     // Endereço do seu servidor MySQL
$db_name = 'db_sa3_tarefas';// Nome do banco de dados que criamos
$db_user = 'root';          // Usuário do MySQL (padrão do XAMPP/WAMP)
$db_pass = '';              // Senha do MySQL (padrão do XAMPP/WAMP)

// Configurações do PDO
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Lança exceções em erros
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Retorna arrays associativos
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Usa prepared statements reais
];

try {
    // Tenta criar a conexão PDO
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass, $options);
} catch (PDOException $e) {
    // Se a conexão falhar, exibe uma mensagem de erro e para a execução
    die("Erro na conexão com o banco de dados: " . $e->getMessage());
}

// Inicia a sessão em todas as páginas que incluem a conexão
// (Útil para login)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}