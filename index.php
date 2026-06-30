<?php
// 1. Inicia a sessão (O "crachá" do usuário)
session_start();

// Se o usuário já estiver logado, manda ele direto pro painel
if (isset($_SESSION['usuario_id'])) {
    header("Location: painel.php");
    exit;
}

require_once 'conexao.php';

$erro = ''; // Variável para mensagens de erro

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    // 2. Busca o usuário no banco usando o e-mail digitado
    $sql = "SELECT * FROM usuarios WHERE email = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    
    // Transforma o resultado em um Array do PHP
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    // 3. Verifica se o e-mail existe E se a senha bate com a criptografia
    if ($usuario && password_verify($senha, $usuario['senha'])) {
        
        // Login aprovado! Guarda os dados na sessão
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        
        // Redireciona para a página segura (CRUD)
        header("Location: painel.php");
        exit;
        
    } else {
        // Login reprovado (Item 8e do Roteiro: "Trata login com usuário ou senha inválidas")
        $erro = "<div class='alert alert-danger'>E-mail ou senha inválidos.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Catálogo de Instrumentos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                
                <div class="text-center mb-4">
                    <h2>Acervo Musical</h2>
                    <p class="text-secondary">Acesso Restrito</p>
                </div>

                <div class="card bg-secondary text-light shadow">
                    <div class="card-body">
                        
                        <?= $erro ?>

                        <form method="POST" action="index.php">
                            <div class="mb-3">
                                <label>E-mail</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-4">
                                <label>Senha</label>
                                <input type="password" name="senha" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Entrar</button>
                        </form>
                        
                    </div>
                </div>

                <div class="text-center mt-3">
                    <a href="cadastro.php" class="text-info text-decoration-none">Ainda não tem conta? Cadastre-se</a>
                </div>

            </div>
        </div>
    </div>

</body>
</html>