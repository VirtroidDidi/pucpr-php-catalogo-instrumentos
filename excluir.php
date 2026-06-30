<?php
// 1. Trava de segurança
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

require_once 'conexao.php';

// 2. Verifica se o ID foi enviado pela URL (método GET)
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        // Prepara e executa o DELETE no banco
        $sql = "DELETE FROM instrumentos WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
    } catch (PDOException $e) {
        die("Erro ao excluir: " . $e->getMessage());
    }
}

// 3. Redireciona de volta para o painel
header("Location: painel.php");
exit;
?>