<?php
// login.php

// Inclui a conexão (que também inicia a sessão)
include 'conexao.php';

$mensagem_erro = '';

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    if (empty($email) || empty($senha)) {
        $mensagem_erro = "Por favor, preencha ambos os campos.";
    } else {
        // Prepara e executa a query para buscar o usuário pelo email
        $sql = "SELECT id, nome, email, senha FROM usuarios WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);
        
        $usuario = $stmt->fetch();

        // Verifica se o usuário existe E se a senha está correta
        if ($usuario && password_verify($senha, $usuario['senha'])) {
            // Senha correta! Salva os dados do usuário na sessão
            $_SESSION['user_id'] = $usuario['id'];
            $_SESSION['user_nome'] = $usuario['nome'];
            
            // Redireciona o usuário para o dashboard
            header("Location: dashbord.php");
            exit; // Garante que o script pare após o redirecionamento
        } else {
            // Usuário ou senha incorretos
            $mensagem_erro = "E-mail ou senha inválidos.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema de Tarefas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container">
        <h2>Login</h2>
        
        <?php if (!empty($mensagem_erro)): ?>
            <p class="mensagem erro"><?php echo $mensagem_erro; ?></p>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required>
            </div>
            <div class="form-group">
                <button type="submit">Entrar</button>
            </div>
        </form>
        <p>Não tem uma conta? <a href="cadastrar.php">Cadastre-se</a></p>
    </div>
</body>
</html>