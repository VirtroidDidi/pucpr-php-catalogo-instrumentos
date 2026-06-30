<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

require_once 'conexao.php';
$mensagem = '';

// 1. Puxar as famílias para o select
try {
    $stmtFamilias = $pdo->query("SELECT * FROM familias ORDER BY nome");
    $familias = $stmtFamilias->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro ao carregar famílias: " . $e->getMessage());
}

// 2. Se o formulário foi enviado (Ação de SALVAR as alterações)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $nome = trim($_POST['nome']);
    $familia_id = $_POST['familia_id'];
    $descricao = trim($_POST['descricao']);

    try {
        $sql = "UPDATE instrumentos SET nome = :nome, descricao = :descricao, familia_id = :familia_id WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':descricao', $descricao);
        $stmt->bindParam(':familia_id', $familia_id);
        $stmt->bindParam(':id', $id);
        
        if ($stmt->execute()) {
            $mensagem = "<div class='alert alert-success'>Instrumento atualizado com sucesso! <a href='painel.php'>Voltar ao painel</a>.</div>";
        }
    } catch (PDOException $e) {
        $mensagem = "<div class='alert alert-danger'>Erro ao atualizar: " . $e->getMessage() . "</div>";
    }
} 
// 3. Se acabou de acessar a página (Ação de CARREGAR os dados atuais)
else if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $sql = "SELECT * FROM instrumentos WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    $instrumento = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Se tentou editar um ID que não existe, volta pro painel
    if (!$instrumento) {
        header("Location: painel.php");
        exit;
    }
} else {
    header("Location: painel.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Instrumento - Acervo</title>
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
                    <h2>Editar Instrumento</h2>
                    <a href="painel.php" class="btn btn-secondary btn-sm">Voltar</a>
                </div>

                <div class="card shadow">
                    <div class="card-body">
                        
                        <?= $mensagem ?>

                        <?php if (isset($instrumento)): ?>
                        <form method="POST" action="editar.php">
                            
                            <input type="hidden" name="id" value="<?= $instrumento['id'] ?>">

                            <div class="mb-3">
                                <label class="form-label">Nome do Instrumento</label>
                                <input type="text" name="nome" class="form-control" value="<?= htmlspecialchars($instrumento['nome']) ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Família</label>
                                <select name="familia_id" class="form-select" required>
                                    <option value="">Selecione uma família...</option>
                                    <?php foreach ($familias as $fam): ?>
                                        <option value="<?= $fam['id'] ?>" <?= ($fam['id'] == $instrumento['familia_id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($fam['nome']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Descrição</label>
                                <textarea name="descricao" class="form-control" rows="3"><?= htmlspecialchars($instrumento['descricao']) ?></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Salvar Alterações</button>
                        </form>
                        <?php endif; ?>
                        
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>