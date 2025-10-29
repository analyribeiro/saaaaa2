<?php
// mudar_status.php

// 1. Verifica o login
include 'verifica_login.php';

// 2. Pega o ID da tarefa pela URL (GET)
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    
    $id_tarefa = $_GET['id'];

    try {
        // Primeiro, descobre o status ATUAL da tarefa
        $sql_select = "SELECT status FROM tarefas WHERE id = ? AND id_usuario = ?";
        $stmt_select = $pdo->prepare($sql_select);
        $stmt_select->execute([$id_tarefa, $user_id_logado]);
        $tarefa = $stmt_select->fetch();

        if ($tarefa) {
            // Inverte o status
            $novo_status = ($tarefa['status'] == 'pendente') ? 'concluida' : 'pendente';

            // 3. Atualiza o status no banco
            $sql_update = "UPDATE tarefas SET status = ? WHERE id = ? AND id_usuario = ?";
            $stmt_update = $pdo->prepare($sql_update);
            $stmt_update->execute([$novo_status, $id_tarefa, $user_id_logado]);
        }
        
    } catch (PDOException $e) {
        die("Erro ao mudar status da tarefa: " . $e->getMessage());
    }
}

// 4. Redireciona de volta para o dashboard
header("Location: dashbord.php");
exit;
?>