<?php
// Script para testar agendamento direto via terminal

// Configuração do banco
$host = getenv("POSTGRES_HOST") ?: "db";
$db   = getenv("POSTGRES_DB") ?: "reciclagem";
$user = getenv("POSTGRES_USER") ?: "reciclagem";
$pass = getenv("POSTGRES_PASSWORD") ?: "reciclagem";
$port = getenv("POSTGRES_PORT") ?: "5432";

try {
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$db", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    
    echo "✅ Conexão estabelecida com sucesso!\n";

    // Testar se as tabelas existem
    $stmt = $pdo->query("SELECT table_name FROM information_schema.tables WHERE table_schema = 'public'");
    $tabelas = $stmt->fetchAll();
    
    echo "🗄️ Tabelas encontradas:\n";
    foreach ($tabelas as $tabela) {
        echo "   - " . $tabela['table_name'] . "\n";
    }

    // Testar inserção de agendamento
    echo "\n📝 Testando inserção de agendamento...\n";
    
    $protocolo = 'TESTE-' . strtoupper(uniqid());
    $stmt = $pdo->prepare("INSERT INTO agendamentos (nome, endereco, materiais, data_coleta, telefone, email, protocolo, status)
        VALUES (:nome, :endereco, :materiais, :data_coleta, :telefone, :email, :protocolo, :status)");

    $result = $stmt->execute([
        'nome' => 'João Silva Teste',
        'endereco' => 'Rua Teste, 123 - Centro',
        'materiais' => 'papel, plástico',
        'data_coleta' => '2025-08-10',
        'telefone' => '(48) 99999-0000',
        'email' => 'teste@email.com',
        'protocolo' => $protocolo,
        'status' => 'Pendente'
    ]);

    if ($result) {
        echo "✅ Agendamento inserido com sucesso!\n";
        echo "📋 Protocolo gerado: $protocolo\n";
        
        // Verificar se foi inserido
        $stmt = $pdo->prepare("SELECT * FROM agendamentos WHERE protocolo = :protocolo");
        $stmt->execute(['protocolo' => $protocolo]);
        $agendamento = $stmt->fetch();
        
        if ($agendamento) {
            echo "✅ Agendamento recuperado do banco:\n";
            echo "   Nome: " . $agendamento['nome'] . "\n";
            echo "   Endereço: " . $agendamento['endereco'] . "\n";
            echo "   Materiais: " . $agendamento['materiais'] . "\n";
            echo "   Data: " . $agendamento['data_coleta'] . "\n";
            echo "   Status: " . $agendamento['status'] . "\n";
        }
    } else {
        echo "❌ Erro ao inserir agendamento\n";
    }

    // Verificar total de agendamentos
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM agendamentos");
    $total = $stmt->fetch();
    echo "\n📊 Total de agendamentos no banco: " . $total['total'] . "\n";

    echo "\n🎉 Teste concluído com sucesso! O sistema está funcionando corretamente.\n";

} catch (Exception $e) {
    echo "❌ Erro: " . $e->getMessage() . "\n";
    exit(1);
}
?>
