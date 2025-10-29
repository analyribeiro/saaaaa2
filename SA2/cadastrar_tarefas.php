<?php
// cadastrar_tarefas.php

// 1. Verifica o login e pega os dados do usuário
include 'verifica_login.php'; 

// 2. Verifica se os dados vieram via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 3. Pega os dados do formulário
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao']; // Pode ser vazio
    
    // 4. Validação (o título é obrigatório)
    if (empty($titulo)) {
        // Se o título estiver vazio, redireciona com uma mensagem de erro (opcional)
        // Para simplificar, vamos apenas redirecionar de volta
        header("Location: dashbord.php");
        exit;
    }

    // 5. Insere no banco de dados
    try {
        $sql = "INSERT INTO tarefas (titulo, descricao, id_usuario) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        
        // Executa a query, associando a tarefa ao ID do usuário logado
        $stmt->execute([$titulo, $descricao, $user_id_logado]);
        
    } catch (PDOException $e) {
        // Em um projeto real, você trataria o erro de forma mais elegante
        die("Erro ao cadastrar tarefa: " . $e->getMessage());
    }

    // 6. Redireciona de volta para o dashboard
    header("Location: dashbord.php");
    exit;

} else {
    // Se alguém tentar acessar este arquivo diretamente via GET, redireciona
    header("Location: dashbord.php");
    exit;
}
?>