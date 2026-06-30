
<?php
// Configurações do Banco de Dados
$host = 'localhost';
$dbname = 'catalogo_instrumentos';
$usuario = 'root'; // O usuário padrão do XAMPP
$senha = '';       // A senha padrão do XAMPP é vazia

try {
    // Cria a conexão usando PDO (PHP Data Objects)
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $usuario, $senha);
    
    // Configura o PDO para lançar exceções em caso de erro (ajuda muito a debugar)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch (PDOException $e) {
    // Se der erro, para tudo e mostra a mensagem
    die("Erro de conexão com o banco de dados: " . $e->getMessage());
}
?>