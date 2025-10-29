<?php
// editar_tarefa.php

// 1. Verifica o login
include 'verifica_login.php';

// 2. Pega o ID da tarefa pela URL (GET)
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    // Se não houver ID ou não for número, volta ao dashboard
    header("Location: dashbord.php");
    exit;
}

$id_tarefa = $_GET['id'];

// 3. Busca os dados da tarefa no banco
// IMPORTANTE: Verifica se a tarefa pertence ao usuário logado
try {
    $sql = "SELECT id, titulo, descricao 
            FROM tarefas 
            WHERE id = ? AND id_usuario = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_tarefa, $user_id_logado]);
    
    $tarefa = $stmt->fetch();

    // Se a tarefa não for encontrada (ou não pertencer ao usuário), volta ao dashboard
    if (!$tarefa) {
        header("Location: dashbord.php");
        exit;
    }

} catch (PDOException $e) {
    die("Erro ao buscar tarefa: " . $e->getMessage());
}

// 4. Inclui o Header
$titulo_pagina = "Editar Tarefa";
include 'header.php';
?>

<div class="form-container edit-form">
    <h2>Editar Tarefa</h2>

    <form action="atualizar_tarefa.php" method="POST">
        
        <input type="hidden" name="id" value="<?php echo $tarefa['id']; ?>">
        
        <div class="form-group">
            <label for="titulo">Título:</label>
            <input type="text" id="titulo" name="titulo" 
                   value="<?php echo htmlspecialchars($tarefa['titulo']); ?>" required>
        </div>
        <div class="form-group">
            <label for="descricao">Descrição:</label>
            <textarea id="descricao" name="descricao" rows="5"><?php echo htmlspecialchars($tarefa['descricao']); ?></textarea>
        </div>
        <div class="form-group">
            <button type="submit">Atualizar Tarefa</button>
            <a href="dashbord.php" class="btn-cancelar">Cancelar</a>
        </div>
    </form>
</div>

<?php
// 5. Inclui o Footer
include 'footer.php';
?>