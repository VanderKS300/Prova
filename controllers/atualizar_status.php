<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/auth.php';

$id = $_POST['id'] ?? null;
$status = $_POST['status'] ?? '';
$justificativa = $_POST['justificativa'] ?? '';

if (!$id || !$status || !$justificativa) {
    die("Todos os campos são obrigatórios.");
}

$data_atualizacao = date('Y-m-d H:i:s');

$stmt = $pdo->prepare("UPDATE agendamentos
    SET status = :status, justificativa = :justificativa, atualizado_em = :data
    WHERE id = :id");

$stmt->execute([
    'status' => $status,
    'justificativa' => $justificativa,
    'data' => $data_atualizacao,
    'id' => $id
]);

header("Location: ../public/dashboard.php");
exit;
