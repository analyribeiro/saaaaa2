<?php
// cadastrar.php

// Inclui o arquivo de conexão
include 'conexao.php';

$mensagem_erro = '';
$mensagem_sucesso = '';

// Verifica se o formulário foi enviado (método POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Pega os dados do formulário
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    // Validação simples
    if (empty($nome) || empty($email) || empty($senha)) {
        $mensagem_erro = "Por favor, preencha todos os campos.";
    } else {
        // Cria o hash da senha (NUNCA armazene senhas em texto puro)
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

        try {
            // Prepara a query SQL para inserir o novo usuário
            $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            
            // Executa a query com os dados
            $stmt->execute([$nome, $email, $senha_hash]);

            $mensagem_sucesso = "Usuário cadastrado com sucesso! Você pode fazer o login agora.";
            // header('Location: login.php'); // Opcional: redirecionar direto
            
        } catch (PDOException $e) {
            // Verifica se o erro é de e-mail duplicado
            if ($e->getCode() == 23000) {
                $mensagem_erro = "Este e-mail já está cadastrado.";
            } else {
                $mensagem_erro = "Erro ao cadastrar: " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Sistema de Tarefas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container">
        <h2>Cadastrar Novo Usuário</h2>
        
        <?php if (!empty($mensagem_erro)): ?>
            <p class="mensagem erro"><?php echo $mensagem_erro; ?></p>
        <?php endif; ?>
        
        <?php if (!empty($mensagem_sucesso)): ?>
            <p class="mensagem sucesso"><?php echo $mensagem_sucesso; ?></p>
        <?php endif; ?>

        <form action="cadastrar.php" method="POST">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required>
            </div>
            <div class="form-group">
                <button type="submit">Cadastrar</button>
            </div>
        </form>
        <p>Já tem uma conta? <a href="login.php">Faça o login</a></p>
    </div>
</body>
</html>