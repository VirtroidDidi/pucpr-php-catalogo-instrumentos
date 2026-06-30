<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}
require_once 'conexao.php';

try {
    $sql = "SELECT instrumentos.id, instrumentos.nome, instrumentos.descricao, familias.nome AS nome_familia 
            FROM instrumentos 
            JOIN familias ON instrumentos.familia_id = familias.id 
            ORDER BY instrumentos.id DESC";
    $stmt = $pdo->query($sql);
    $instrumentos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel - Acervo Musical</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .card { border-radius: 15px; } /* Bordas arredondadas dão um ar mais moderno */
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary mb-5 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">🎵 Acervo Musical</a>
            <div class="d-flex align-items-center">
                <span class="text-white me-3">Bem-vindo, <strong><?= htmlspecialchars($_SESSION['usuario_nome']) ?></strong></span>
                <a href="logout.php" class="btn btn-outline-light btn-sm"><i class="bi bi-box-arrow-right"></i> Sair</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-secondary"><i class="bi bi-music-note-list"></i> Instrumentos Cadastrados</h2>
            <a href="adicionar.php" class="btn btn-success shadow-sm"><i class="bi bi-plus-circle"></i> Novo Instrumento</a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Instrumento</th>
                            <th>Família</th>
                            <th>Descrição</th>
                            <th class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($instrumentos as $item): ?>
                            <tr>
                                <td>#<?= $item['id'] ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($item['nome']) ?></td>
                                <td><span class="badge bg-info text-dark"><?= htmlspecialchars($item['nome_familia']) ?></span></td>
                                <td class="text-muted"><?= htmlspecialchars($item['descricao']) ?></td>
                                <td class="text-center">
                                    <a href="editar.php?id=<?= $item['id'] ?>" class="btn btn-outline-primary btn-sm me-2"><i class="bi bi-pencil"></i></a>
                                    <a href="excluir.php?id=<?= $item['id'] ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Excluir?');"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>