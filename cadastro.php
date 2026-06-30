<?php
// 1. Inicia a sessão no topo para podermos logar o usuário automaticamente
session_start();
require_once 'conexao.php';

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);

    if (empty($nome) || empty($email) || empty($senha)) {
        $mensagem = "<div class='alert alert-warning'>Todos os campos são obrigatórios.</div>";
    } else {
        try {
            $senhaCriptografada = password_hash($senha, PASSWORD_DEFAULT);

            $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)";
            $stmt = $pdo->prepare($sql);
            
            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':senha', $senhaCriptografada);
            
            // Se o cadastro der certo...
            if ($stmt->execute()) {
                
                // AUTO-LOGIN: Pega o ID do usuário que o MySQL acabou de criar
                $novo_id = $pdo->lastInsertId();
                
                // Cria os "crachás" de sessão dele
                $_SESSION['usuario_id'] = $novo_id;
                $_SESSION['usuario_nome'] = $nome;
                
                // Redireciona imediatamente para a área segura (Painel)
                header("Location: painel.php");
                exit;
            }
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $mensagem = "<div class='alert alert-danger'>Este e-mail já está cadastrado.</div>";
            } else {
                $mensagem = "<div class='alert alert-danger'>Erro ao cadastrar: " . $e->getMessage() . "</div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro - Catálogo de Instrumentos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                
                <div class="card bg-secondary text-light shadow">
                    <div class="card-body">
                        <h3 class="text-center mb-4">Novo Usuário</h3>
                        
                        <?= $mensagem ?>

                        <form method="POST" action="cadastro.php">
                            <div class="mb-3">
                                <label>Nome</label>
                                <input type="text" name="nome" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>E-mail</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Senha</label>
                                <input type="password" name="senha" class="form-control" required>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 mb-3">Criar Conta</button>
                            
                            <a href="index.php" class="btn btn-outline-light w-100">Voltar para o Login</a>
                        </form>
                        
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>