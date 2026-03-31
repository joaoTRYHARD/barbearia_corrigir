<?php
session_start();
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

$email = $_POST['email'];
$senha = $_POST['senha'];

// Buscar usuário no banco
$sql = "SELECT * FROM usuarios WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 1) {
$user = $result->fetch_assoc();

// Verifica senha (criptografada)
if (password_verify($senha, $user['senha'])) {

$_SESSION['user_id'] = $user['id'];
$_SESSION['user_email'] = $user['email'];

header("Location: dashboard.php");
exit;

} else {
echo "Senha incorreta";
}

} else {
echo "Usuário não encontrado";
}
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Login - Barbearia Elite</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
  <h1>💈 Barbearia Elite</h1>
  <p>Entrar</p>
</header>

<main>
  <form id="formLogin">
    <h2>Login</h2>

    <input type="email" id="email" placeholder="Email" required>
    <input type="password" id="senha" placeholder="Senha" required>

    <button type="submit">Entrar</button>

    <p>Não tem conta? <a href="cadastro.php">Cadastrar</a></p>
  </form>
</main>

<div id="toast"></div>

<script src="jss/script.js"></script>
</body>
</html>
