<?php
require_once '../includes/header.php';
session_start();
require_once '../includes/auth.php';
require_once '../includes/db.php';

// Filtros
$filtro_data = $_GET['data'] ?? '';
$filtro_status = $_GET['status'] ?? '';

// Construir query com filtros
$where_conditions = [];
$params = [];

if ($filtro_data) {
    $where_conditions[] = "data_coleta = :data";
    $params['data'] = $filtro_data;
}

if ($filtro_status) {
    $where_conditions[] = "status = :status";
    $params['status'] = $filtro_status;
}

$where_clause = '';
if (!empty($where_conditions)) {
    $where_clause = 'WHERE ' . implode(' AND ', $where_conditions);
}

$query = "SELECT * FROM agendamentos $where_clause ORDER BY data_coleta ASC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$agendamentos = $stmt->fetchAll();

// Estatísticas
$totalAgendamentos = count($agendamentos);
$pendentes = count(array_filter($agendamentos, fn($ag) => $ag['status'] === 'Pendente'));
$concluidos = count(array_filter($agendamentos, fn($ag) => $ag['status'] === 'Concluído'));
$cancelados = count(array_filter($agendamentos, fn($ag) => $ag['status'] === 'Cancelado'));
?>

<div class="container">
  <div class="header">
    <h1>📊 Painel Administrativo</h1>
    <p>Gerenciamento de agendamentos de coleta seletiva</p>
  </div>
  
  <div class="form-container">
    <!-- Estatísticas -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
      <div style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; padding: 20px; border-radius: 12px; text-align: center;">
        <h3 style="margin: 0; font-size: 2rem;"><?php echo $totalAgendamentos; ?></h3>
        <p style="margin: 5px 0 0 0; opacity: 0.9;">Total de Agendamentos</p>
      </div>
      <div style="background: linear-gradient(135deg, #ffeaa7 0%, #fab1a0 100%); color: #2d3436; padding: 20px; border-radius: 12px; text-align: center;">
        <h3 style="margin: 0; font-size: 2rem;"><?php echo $pendentes; ?></h3>
        <p style="margin: 5px 0 0 0; opacity: 0.8;">Pendentes</p>
      </div>
      <div style="background: linear-gradient(135deg, #55efc4 0%, #81ecec 100%); color: #2d3436; padding: 20px; border-radius: 12px; text-align: center;">
        <h3 style="margin: 0; font-size: 2rem;"><?php echo $concluidos; ?></h3>
        <p style="margin: 5px 0 0 0; opacity: 0.8;">Concluídos</p>
      </div>
      <div style="background: linear-gradient(135deg, #fd79a8 0%, #fdcb6e 100%); color: #2d3436; padding: 20px; border-radius: 12px; text-align: center;">
        <h3 style="margin: 0; font-size: 2rem;"><?php echo $cancelados; ?></h3>
        <p style="margin: 5px 0 0 0; opacity: 0.8;">Cancelados</p>
      </div>
    </div>

    <!-- Filtros - RN003.3 -->
    <div style="background: rgba(79, 172, 254, 0.05); border: 2px solid rgba(79, 172, 254, 0.2); border-radius: 12px; padding: 20px; margin-bottom: 30px;">
      <h3 style="color: #4facfe; margin-bottom: 15px;">🔍 Filtros de Busca</h3>
      
      <form method="GET" action="dashboard.php" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; align-items: end;">
        <div class="form-group" style="margin: 0;">
          <label for="data">📅 Data da Coleta</label>
          <input type="date" id="data" name="data" value="<?php echo htmlspecialchars($filtro_data); ?>" style="margin-top: 5px;">
        </div>
        
        <div class="form-group" style="margin: 0;">
          <label for="status">📋 Status</label>
          <select id="status" name="status" style="margin-top: 5px;">
            <option value="">Todos os status</option>
            <option value="Pendente" <?php echo $filtro_status === 'Pendente' ? 'selected' : ''; ?>>Pendente</option>
            <option value="Agendado" <?php echo $filtro_status === 'Agendado' ? 'selected' : ''; ?>>Agendado</option>
            <option value="Concluído" <?php echo $filtro_status === 'Concluído' ? 'selected' : ''; ?>>Concluído</option>
            <option value="Cancelado" <?php echo $filtro_status === 'Cancelado' ? 'selected' : ''; ?>>Cancelado</option>
          </select>
        </div>
        
        <div style="display: flex; gap: 10px;">
          <button type="submit" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; border: none; padding: 12px 20px; border-radius: 8px; cursor: pointer; font-weight: 500;">
            🔍 Filtrar
          </button>
          <a href="dashboard.php" style="background: #6c757d; color: white; padding: 12px 20px; border-radius: 8px; text-decoration: none; font-weight: 500; display: inline-block;">
            🔄 Limpar
          </a>
        </div>
      </form>
      
      <?php if ($filtro_data || $filtro_status): ?>
        <div style="margin-top: 15px; padding: 10px; background: rgba(79, 172, 254, 0.1); border-radius: 8px; font-size: 0.9rem;">
          <strong>Filtros ativos:</strong>
          <?php if ($filtro_data): ?>
            <span style="background: #4facfe; color: white; padding: 2px 8px; border-radius: 4px; margin-left: 5px;">
              Data: <?php echo date('d/m/Y', strtotime($filtro_data)); ?>
            </span>
          <?php endif; ?>
          <?php if ($filtro_status): ?>
            <span style="background: #4facfe; color: white; padding: 2px 8px; border-radius: 4px; margin-left: 5px;">
              Status: <?php echo htmlspecialchars($filtro_status); ?>
            </span>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
      <h2 class="form-title" style="margin: 0;">Lista de Agendamentos</h2>
      <a href="index.php" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 500;">
        ➕ Novo Agendamento
      </a>
    </div>

    <?php if (empty($agendamentos)): ?>
      <div class="message" style="text-align: center; padding: 40px; background: rgba(108, 117, 125, 0.1); border: 2px solid #6c757d; color: #6c757d;">
        <h3>📭 Nenhum agendamento encontrado</h3>
        <p>
          <?php if ($filtro_data || $filtro_status): ?>
            Nenhum agendamento corresponde aos filtros aplicados.
          <?php else: ?>
            Ainda não há agendamentos no sistema.
          <?php endif; ?>
        </p>
      </div>
    <?php else: ?>
      <div style="overflow-x: auto;">
        <table>
          <thead>
            <tr>
              <th>👤 Nome</th>
              <th>📅 Data</th>
              <th>♻️ Materiais</th>
              <th>📋 Status</th>
              <th>📞 Contato</th>
              <th>⚙️ Ações</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($agendamentos as $ag): ?>
              <tr>
                <td style="font-weight: 500;"><?= htmlspecialchars($ag['nome']) ?></td>
                <td><?= date('d/m/Y', strtotime($ag['data_coleta'])) ?></td>
                <td>
                  <span style="background: rgba(79, 172, 254, 0.1); color: #4facfe; padding: 4px 8px; border-radius: 6px; font-size: 0.85rem;">
                    <?= htmlspecialchars($ag['materiais']) ?>
                  </span>
                </td>
                <td>
                  <?php
                  $statusColors = [
                    'Pendente' => 'background: rgba(255, 193, 7, 0.1); color: #f39c12;',
                    'Agendado' => 'background: rgba(23, 162, 184, 0.1); color: #17a2b8;',
                    'Concluído' => 'background: rgba(40, 167, 69, 0.1); color: #28a745;',
                    'Cancelado' => 'background: rgba(220, 53, 69, 0.1); color: #dc3545;'
                  ];
                  $statusStyle = $statusColors[$ag['status']] ?? 'background: rgba(108, 117, 125, 0.1); color: #6c757d;';
                  ?>
                  <span style="<?= $statusStyle ?> padding: 4px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 500;">
                    <?= htmlspecialchars($ag['status']) ?>
                  </span>
                </td>
                <td>
                  <div style="font-size: 0.9rem;">
                    📞 <?= htmlspecialchars($ag['telefone']) ?><br>
                    <?php if ($ag['email']): ?>
                      📧 <?= htmlspecialchars($ag['email']) ?>
                    <?php endif; ?>
                  </div>
                </td>
                <td>
                  <div style="display: flex; gap: 8px; align-items: center;">
                    <a href="detalhe.php?id=<?= $ag['id'] ?>" 
                       style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; padding: 8px 12px; border-radius: 6px; text-decoration: none; font-size: 0.85rem; font-weight: 500; display: flex; align-items: center; gap: 5px;"
                       title="Ver detalhes do agendamento">
                      📋 Detalhes
                    </a>
                    <a href="detalhe.php?id=<?= $ag['id'] ?>&action=edit" 
                       style="background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%); color: white; padding: 8px 10px; border-radius: 6px; text-decoration: none; font-size: 0.85rem; display: flex; align-items: center;"
                       title="Editar status do agendamento">
                      ✏️
                    </a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
    
    <div style="text-align: center; margin-top: 30px;">
      <a href="../controllers/logout.php" style="color: #dc3545; text-decoration: none; font-weight: 500;">
        🚪 Sair do Sistema
      </a>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // Adicionar efeito hover nas linhas da tabela
  const rows = document.querySelectorAll('tbody tr');
  rows.forEach(row => {
    row.addEventListener('mouseenter', function() {
      this.style.transform = 'scale(1.01)';
      this.style.transition = 'transform 0.2s ease';
    });
    
    row.addEventListener('mouseleave', function() {
      this.style.transform = 'scale(1)';
    });
  });
});
</script>

</body>
</html>

