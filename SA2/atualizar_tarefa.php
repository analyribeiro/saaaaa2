<?php
// atualizar_tarefa.php

// 1. Verifica o login
include 'verifica_login.php';

// 2. Verifica se os dados vieram via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 3. Pega os dados do formulário
    $id_tarefa = $_POST['id'];
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];

    // 4. Validação
    if (empty($id_tarefa) || empty($titulo)) {
        header("Location: dashbord.php");
        exit;
    }

    // 5. Atualiza o banco
    try {
        // Query de UPDATE, garantindo que o usuário só pode atualizar suas próprias tarefas
        $sql = "UPDATE tarefas 
                SET titulo = ?, descricao = ? 
                WHERE id = ? AND id_usuario = ?";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$titulo, $descricao, $id_tarefa, $user_id_logado]);

    } catch (PDOException $e) {
        die("Erro ao atualizar tarefa: " . $e->getMessage());
    }

    // 6. Redireciona de volta para o dashboard
    header("Location: dashbord.php");
    exit;

} else {
    // Se acessar via GET, redireciona
    header("Location: dashbord.php");
    exit;
}
?>