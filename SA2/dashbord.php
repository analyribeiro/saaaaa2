<?php
// dashbord.php

// 1. VERIFICA O LOGIN
// Esta é uma página protegida, então incluímos o verificador
include 'verifica_login.php';
// (O 'verifica_login.php' já inclui 'conexao.php' e o $user_id_logado)


// 2. BUSCA AS TAREFAS DO USUÁRIO NO BANCO
try {
    // Query para selecionar APENAS as tarefas do usuário logado
    $sql = "SELECT id, titulo, descricao, status 
            FROM tarefas 
            WHERE id_usuario = ? 
            ORDER BY status ASC, id DESC"; // Pendentes primeiro
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id_logado]);
    
    // Pega todas as tarefas como um array
    $tarefas = $stmt->fetchAll();

} catch (PDOException $e) {
    echo "Erro ao buscar tarefas: " . $e->getMessage();
    $tarefas = []; // Define um array vazio em caso de erro
}


// 3. INCLUI O HEADER
// (Define o título da página ANTES de incluir o header)
$titulo_pagina = "Meu Dashboard";
include 'header.php';

?>

<div class="dashboard-container">
    <h2>Minhas Tarefas</h2>

    <div class="form-container task-form">
        <h3>Nova Tarefa</h3>
        <form action="cadastrar_tarefas.php" method="POST">
            <div class="form-group">
                <label for="titulo">Título:</label>
                <input type="text" id="titulo" name="titulo" required>
            </div>
            <div class="form-group">
                <label for="descricao">Descrição (opcional):</label>
                <textarea id="descricao" name="descricao" rows="3"></textarea>
            </div>
            <div class="form-group">
                <button type="submit">Adicionar Tarefa</button>
            </div>
        </form>
    </div>

    <div class="task-list">
        <h3>Lista de Tarefas</h3>
        
        <?php if (empty($tarefas)): ?>
            <p>Você ainda não tem nenhuma tarefa cadastrada.</p>
        <?php else: ?>
        
            <?php foreach ($tarefas as $tarefa): ?>
                <div class="task-item <?php echo $tarefa['status']; ?>">
                    <div class="task-info">
                        <h4><?php echo htmlspecialchars($tarefa['titulo']); ?></h4>
                        <p><?php echo nl2br(htmlspecialchars($tarefa['descricao'])); ?></p>
                        <span class="status">Status: <?php echo $tarefa['status']; ?></span>
                    </div>
                    <div class="task-actions">
                        <?php if ($tarefa['status'] == 'pendente'): ?>
                            <a href="mudar_status.php?id=<?php echo $tarefa['id']; ?>" class="btn-action btn-concluir">Concluir</a>
                        <?php else: ?>
                            <a href="mudar_status.php?id=<?php echo $tarefa['id']; ?>" class="btn-action btn-pendente">Reabrir</a>
                        <?php endif; ?>
                        
                        <a href="editar_tarefa.php?id=<?php echo $tarefa['id']; ?>" class="btn-action btn-editar">Editar</a>
                        
                        <a href="excluir_tarefa.php?id=<?php echo $tarefa['id']; ?>" 
                           class="btn-action btn-excluir" 
                           onclick="return confirm('Tem certeza que deseja excluir esta tarefa?');">Excluir</a>
                    </div>
                </div>
            <?php endforeach; ?>
            
        <?php endif; ?>
        
    </div> </div> <?php
// 4. INCLUI O FOOTER
include 'footer.php';
?>