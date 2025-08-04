<?php
session_start();
require_once '../includes/db.php';

$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

if (!$email || !$senha) {
    $_SESSION['login_erro'] = "Preencha todos os campos obrigatórios.";
    header("Location: ../public/login.php?error=campos_obrigatorios");
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM administradores WHERE email = :email");
    $stmt->execute(['email' => $email]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($senha, $admin['senha'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin'] = $admin['email'];
        header("Location: ../public/dashboard.php");
    } else {
        $_SESSION['login_erro'] = "Email ou senha incorretos.";
        header("Location: ../public/login.php?error=credenciais_invalidas");
    }
} catch (Exception $e) {
    error_log("Erro no login: " . $e->getMessage());
    $_SESSION['login_erro'] = "Erro interno do sistema. Tente novamente.";
    header("Location: ../public/login.php?error=erro_interno");
}
exit;
