<?php
// 1. Inicia a sessão
session_start();

// 2. Limpa todas as variáveis da sessão
$_SESSION = array();

// 3. Destrói a sessão no servidor
session_destroy();

// 4. Redireciona de volta para a tela de login (index.php)
header("Location: index.php");
exit; // O exit garante que o script pare de rodar imediatamente após o redirecionamento