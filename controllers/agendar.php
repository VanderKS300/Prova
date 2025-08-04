<?php
session_start();
require_once '../includes/db.php';
require_once '.        'telefone' => $telefone_formatado,
        'email' => $email,
        'protocolo' => $protocolo,
        'status' => $status
    ]);

    if ($result) {
        $_SESSION['protocolo'] = $protocolo;
        $_SESSION['agendamento_sucesso'] = true;
        header("Location: ../public/agendamento_success.php?protocolo=" . urlencode($protocolo));
        exit;
    } else {
        retornarErro("Erro ao salvar agendamento. Tente novamente.", 500);
    }
    
} catch (PDOException $e) {
    error_log("Erro no banco de dados: " . $e->getMessage());
    retornarErro("Erro interno do sistema. Tente novamente mais tarde.", 500);
} catch (Exception $e) {
    error_log("Erro geral: " . $e->getMessage());
    retornarErro("Erro inesperado. Tente novamente.", 500);
}

} else {
    header("Location: ../public/index.php");
    exit;
}nctions.php';

// Função para retornar erro JSON
function retornarErro($mensagem, $codigo = 400) {
    http_response_code($codigo);
    header('Content-Type: application/json');
    echo json_encode(['erro' => $mensagem]);
    exit;
}

// Validação básica
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = limparTexto($_POST['nome'] ?? '');
    $endereco = limparTexto($_POST['endereco'] ?? '');
    $materiais = $_POST['materiais'] ?? [];
    $data_coleta = $_POST['data_coleta'] ?? '';
    $telefone = limparTexto($_POST['telefone'] ?? '');
    $email = limparTexto($_POST['email'] ?? '');

    // Verificação de campos obrigatórios
    if (!$nome || !$endereco || empty($materiais) || !$data_coleta || !$telefone) {
        retornarErro("Preencha todos os campos obrigatórios.");
    }

    // Validação de telefone
    if (!validarTelefone($telefone)) {
        retornarErro("Telefone inválido. Use o formato (00) 00000-0000 ou (00) 0000-0000.");
    }

    // Validação de email (se fornecido)
    if (!empty($email) && !validarEmail($email)) {
        retornarErro("Email inválido.");
    }

    // Validação de data: pelo menos 2 dias úteis após hoje - RN001.2
    try {
        $data_sugerida = new DateTime($data_coleta);
        $hoje = new DateTime();
        $data_minima = clone $hoje;
        
        // Adicionar 2 dias
        $data_minima->add(new DateInterval('P2D'));
        
        // Ajustar para próximo dia útil se necessário
        while ($data_minima->format('N') >= 6) { // 6 = Sábado, 7 = Domingo
            $data_minima->add(new DateInterval('P1D'));
        }
        
        if ($data_sugerida < $data_minima) {
            retornarErro("A data deve ser pelo menos 2 dias úteis após hoje (" . $data_minima->format('d/m/Y') . ").");
        }
    } catch (Exception $e) {
        retornarErro("Data inválida.");
    }

    // Gerar protocolo e preparar inserção
    $protocolo = gerarProtocoloUnico();
    $materiais_str = implode(', ', $materiais);
    $telefone_formatado = formatarTelefone($telefone);
    $status = 'Pendente';

    try {
        $stmt = $pdo->prepare("INSERT INTO agendamentos (nome, endereco, materiais, data_coleta, telefone, email, protocolo, status)
            VALUES (:nome, :endereco, :materiais, :data_coleta, :telefone, :email, :protocolo, :status)");

        $result = $stmt->execute([
            'nome' => $nome,
            'endereco' => $endereco,
            'materiais' => $materiais_str,
            'data_coleta' => $data_coleta,
            'telefone' => $telefone_formatado,
        'email' => $email,
        'protocolo' => $protocolo,
        'status' => $status
    ]);

    $_SESSION['protocolo'] = $protocolo;
    header("Location: ../public/agendamento_success.php?protocolo=" . urlencode($protocolo));
    exit;
} else {
    header("Location: ../public/index.php");
    exit;
}
