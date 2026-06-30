<?php
// 1. Trava de Segurança (Só logado entra)
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

require_once 'conexao.php';
$mensagem = '';

// 2. Busca as famílias no banco para preencher o campo <select>
try {
    $stmtFamilias = $pdo->query("SELECT * FROM familias ORDER BY nome");
    $familias = $stmtFamilias->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro ao carregar famílias: " . $e->getMessage());
}

// 3. Verifica se o formulário foi enviado (INSERT)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = trim($_POST['nome']);
    $familia_id = $_POST['familia_id'];
    $descricao = trim($_POST['descricao']);

    if (empty($nome) || empty($familia_id)) {
        $mensagem = "<div class='alert alert-warning'>O nome e a família são obrigatórios.</div>";
    } else {
        try {
            // Prepara a query SQL de Inserção
            $sql = "INSERT INTO instrumentos (nome, descricao, familia_id) VALUES (:nome, :descricao, :familia_id)";
            $stmt = $pdo->prepare($sql);
            
            // Substitui os links de segurança pelos dados digitados
            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':descricao', $descricao);
            $stmt->bindParam(':familia_id', $familia_id);
            
            // Executa a query
            if ($stmt->execute()) {
                $mensagem = "<div class='alert alert-success'>Instrumento adicionado com sucesso! <a href='painel.php'>Voltar ao painel</a>.</div>";
            }
        } catch (PDOException $e) {
            $mensagem = "<div class='alert alert-danger'>Erro ao salvar: " . $e->getMessage() . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Novo Instrumento - Acervo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="painel.php">Acervo Musical</a>
            <span class="navbar-text">Usuário: <?= htmlspecialchars($_SESSION['usuario_nome']) ?></span>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2>Cadastrar Instrumento</h2>
                    <a href="painel.php" class="btn btn-secondary btn-sm">Voltar</a>
                </div>

                <div class="card shadow">
                    <div class="card-body">
                        
                        <?= $mensagem ?>

                        <form method="POST" action="adicionar.php">
                            <div class="mb-3">
                                <label class="form-label">Nome do Instrumento</label>
                                <input type="text" name="nome" class="form-control" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Família</label>
                                <select name="familia_id" class="form-select" required>
                                    <option value="">Selecione uma família...</option>
                                    <?php foreach ($familias as $fam): ?>
                                        <option value="<?= $fam['id'] ?>"><?= htmlspecialchars($fam['nome']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Descrição</label>
                                <textarea name="descricao" class="form-control" rows="3"></textarea>
                            </div>

                            <button type="submit" class="btn btn-success w-100">Salvar Instrumento</button>
                        </form>
                        
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>