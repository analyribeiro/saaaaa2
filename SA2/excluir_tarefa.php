<?php
// excluir_tarefa.php

// 1. Verifica o login
include 'verifica_login.php';

// 2. Pega o ID da tarefa pela URL (GET)
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    
    $id_tarefa = $_GET['id'];

    // 3. Deleta a tarefa do banco
    try {
        // Query DELETE, garantindo que o usuário só pode deletar suas próprias tarefas
        $sql = "DELETE FROM tarefas WHERE id = ? AND id_usuario = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id_tarefa, $user_id_logado]);
        
    } catch (PDOException $e) {
        die("Erro ao excluir tarefa: " . $e->getMessage());
    }
}

// 4. Redireciona de volta para o dashboard (mesmo se o ID não existir)
header("Location: dashbord.php");
exit;
?>