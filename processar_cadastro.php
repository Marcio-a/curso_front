<?php
// Recebe os dados do formulário
$nome = $_POST['nome'] ?? '';
$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

// Exibe os dados recebidos (apenas para teste)
echo "<h1>Cadastro Recebido!</h1>";
echo "<p>Nome: " . htmlspecialchars($nome) . "</p>";
echo "<p>Email: " . htmlspecialchars($email) . "</p>";
echo "<p>Senha: " . htmlspecialchars($senha) . "</p>";
?>
