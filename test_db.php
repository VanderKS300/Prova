<?php
// Script de teste da conexão com o banco de dados
require_once 'includes/db.php';

echo "🔍 Testando conexão com o banco de dados...\n";

try {
    // Testar conexão
    $stmt = $pdo->query("SELECT NOW() as data_atual");
    $resultado = $stmt->fetch();
    echo "✅ Conexão estabelecida com sucesso!\n";
    echo "📅 Data/hora do servidor: " . $resultado['data_atual'] . "\n\n";

    // Testar se as tabelas existem
    echo "🗄️ Verificando tabelas...\n";
    
    $stmt = $pdo->query("SELECT table_name FROM information_schema.tables WHERE table_schema = 'public'");
    $tabelas = $stmt->fetchAll();
    
    if (empty($tabelas)) {
        echo "❌ Nenhuma tabela encontrada. Execute o script de inicialização do banco.\n";
    } else {
        echo "✅ Tabelas encontradas:\n";
        foreach ($tabelas as $tabela) {
            echo "   - " . $tabela['table_name'] . "\n";
        }
    }
    
    // Testar tabela de agendamentos
    echo "\n📊 Testando tabela de agendamentos...\n";
    try {
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM agendamentos");
        $resultado = $stmt->fetch();
        echo "✅ Tabela 'agendamentos' OK - Total de registros: " . $resultado['total'] . "\n";
    } catch (Exception $e) {
        echo "❌ Erro na tabela 'agendamentos': " . $e->getMessage() . "\n";
    }
    
    // Testar tabela de administradores
    echo "\n👤 Testando tabela de administradores...\n";
    try {
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM administradores");
        $resultado = $stmt->fetch();
        echo "✅ Tabela 'administradores' OK - Total de registros: " . $resultado['total'] . "\n";
    } catch (Exception $e) {
        echo "❌ Erro na tabela 'administradores': " . $e->getMessage() . "\n";
    }
    
    echo "\n🎉 Teste concluído com sucesso!\n";
    
} catch (Exception $e) {
    echo "❌ Erro durante o teste: " . $e->getMessage() . "\n";
    exit(1);
}
?>
