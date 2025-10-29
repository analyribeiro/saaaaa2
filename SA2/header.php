<?php
// header.php

// Note que este arquivo NÃO chama 'verifica_login.php'
// porque ele pode ser usado em páginas públicas e privadas.
// A página que o INCLUI é que deve chamar 'verifica_login.php' primeiro.

// (O conexao.php já iniciou a sessão)
include_once 'conexao.php'; 

// Verifica se o usuário está logado para exibir o menu correto
$usuario_logado = isset($_SESSION['user_id']);

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="navbar">
        <div class="container">
            <a href="<?php echo $usuario_logado ? 'dashbord.php' : 'login.php'; ?>" class="logo">SA3 Tarefas</a>
            <nav>
                <ul>
                    <?php if ($usuario_logado): ?>
                        <li><span>Olá, <?php echo htmlspecialchars($_SESSION['user_nome']); ?></span></li>
                        <li><a href="dashbord.php">Minhas Tarefas</a></li>
                        <li><a href="logout.php" class="btn-logout">Sair</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="cadastrar.php">Cadastrar</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    
    <main class="container">
        
<?php
// footer.php
?>
    </main> <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> - Projeto SA3 - Todos os direitos reservados.</p>
        </div>
    </footer>
</body>
</html>