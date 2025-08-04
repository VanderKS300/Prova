<?php
require_once '../includes/header.php';
session_start();
require_once '../includes/auth.php';
require_once '../includes/db.php';

$id = $_GET['id'] ?? 0;
$protocolo = $_GET['protocolo'] ?? '';

if ($protocolo) {
  $stmt = $pdo->prepare("SELECT * FROM agendamentos WHERE protocolo = :protocolo");
  $stmt->execute(['protocolo' => $protocolo]);
} else {
  $stmt = $pdo->prepare("SELECT * FROM agendamentos WHERE id = :id");
  $stmt->execute(['id' => $id]);
}

$agendamento = $stmt->fetch();
?>

<div class="container">
  <div class="header">
    <h1>📋 Detalhes do Agendamento</h1>
    <p>Informações completas e gerenciamento de status</p>
  </div>
  
  <div class="form-container">
    <?php if ($agendamento): ?>
      <!-- Informações do Agendamento -->
      <div style="background: rgba(79, 172, 254, 0.05); border: 2px solid rgba(79, 172, 254, 0.2); border-radius: 12px; padding: 25px; margin-bottom: 30px;">
        <h3 style="color: #4facfe; margin-bottom: 20px; display: flex; align-items: center;">
          📄 Informações do Agendamento
        </h3>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
          <div>
            <p style="margin-bottom: 15px;"><strong>👤 Nome:</strong><br>
            <span style="color: #666; font-size: 1.1rem;"><?= htmlspecialchars($agendamento['nome']) ?></span></p>
            
            <p style="margin-bottom: 15px;"><strong>📍 Endereço:</strong><br>
            <span style="color: #666; font-size: 1.1rem;"><?= htmlspecialchars($agendamento['endereco']) ?></span></p>
            
            <p style="margin-bottom: 15px;"><strong>📞 Telefone:</strong><br>
            <span style="color: #666; font-size: 1.1rem;"><?= htmlspecialchars($agendamento['telefone']) ?></span></p>
            
            <?php if ($agendamento['email']): ?>
            <p style="margin-bottom: 15px;"><strong>📧 Email:</strong><br>
            <span style="color: #666; font-size: 1.1rem;"><?= htmlspecialchars($agendamento['email']) ?></span></p>
            <?php endif; ?>
          </div>
          
          <div>
            <p style="margin-bottom: 15px;"><strong>📅 Data da Coleta:</strong><br>
            <span style="color: #666; font-size: 1.1rem;"><?= date('d/m/Y', strtotime($agendamento['data_coleta'])) ?></span></p>
            
            <p style="margin-bottom: 15px;"><strong>♻️ Materiais:</strong><br>
            <span style="background: rgba(79, 172, 254, 0.1); color: #4facfe; padding: 8px 12px; border-radius: 8px; font-size: 1rem;">
              <?= htmlspecialchars($agendamento['materiais']) ?>
            </span></p>
            
            <p style="margin-bottom: 15px;"><strong>🔢 Protocolo:</strong><br>
            <span style="font-family: monospace; background: rgba(108, 117, 125, 0.1); padding: 8px 12px; border-radius: 8px; font-size: 1.1rem; color: #495057;">
              <?= htmlspecialchars($agendamento['protocolo']) ?>
            </span></p>
            
            <p style="margin-bottom: 15px;"><strong>📊 Status Atual:</strong><br>
            <?php
            $statusColors = [
              'Pendente' => 'background: rgba(255, 193, 7, 0.1); color: #f39c12; border: 2px solid rgba(255, 193, 7, 0.3);',
              'Agendado' => 'background: rgba(23, 162, 184, 0.1); color: #17a2b8; border: 2px solid rgba(23, 162, 184, 0.3);',
              'Concluído' => 'background: rgba(40, 167, 69, 0.1); color: #28a745; border: 2px solid rgba(40, 167, 69, 0.3);',
              'Cancelado' => 'background: rgba(220, 53, 69, 0.1); color: #dc3545; border: 2px solid rgba(220, 53, 69, 0.3);'
            ];
            $statusStyle = $statusColors[$agendamento['status']] ?? 'background: rgba(108, 117, 125, 0.1); color: #6c757d; border: 2px solid rgba(108, 117, 125, 0.3);';
            ?>
            <span style="<?= $statusStyle ?> padding: 8px 16px; border-radius: 20px; font-size: 1rem; font-weight: 600; display: inline-block;">
              <?= htmlspecialchars($agendamento['status']) ?>
            </span></p>
          </div>
        </div>
        
        <?php if ($agendamento['justificativa']): ?>
        <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid rgba(79, 172, 254, 0.2);">
          <p style="margin-bottom: 10px;"><strong>📝 Última Observação:</strong></p>
          <div style="background: rgba(108, 117, 125, 0.05); padding: 15px; border-radius: 8px; border-left: 4px solid #4facfe;">
            <?= nl2br(htmlspecialchars($agendamento['justificativa'])) ?>
          </div>
          <?php if ($agendamento['atualizado_em']): ?>
          <p style="font-size: 0.9rem; color: #666; margin-top: 10px;">
            🕒 Atualizado em: <?= date('d/m/Y H:i', strtotime($agendamento['atualizado_em'])) ?>
          </p>
          <?php endif; ?>
        </div>
        <?php endif; ?>
      </div>

      <!-- Formulário de Atualização (apenas para admins logados) -->
      <?php if (isset($_SESSION['admin_id'])): ?>
      <div style="background: rgba(255, 255, 255, 0.8); border: 2px solid #e1e8ed; border-radius: 12px; padding: 25px;">
        <h3 style="color: #333; margin-bottom: 20px; display: flex; align-items: center;">
          ⚙️ Atualizar Status do Agendamento
        </h3>
        
        <form method="POST" action="../controllers/atualizar_status.php" id="updateForm">
          <input type="hidden" name="id" value="<?= $agendamento['id'] ?>">
          
          <div class="form-group">
            <label for="status" class="required">Novo Status</label>
            <select name="status" id="status" required>
              <option value="">-- Selecione o novo status --</option>
              <option value="Agendado" <?= $agendamento['status'] === 'Agendado' ? 'selected' : '' ?>>📅 Agendado</option>
              <option value="Concluído" <?= $agendamento['status'] === 'Concluído' ? 'selected' : '' ?>>✅ Concluído</option>
              <option value="Cancelado" <?= $agendamento['status'] === 'Cancelado' ? 'selected' : '' ?>>❌ Cancelado</option>
            </select>
          </div>
          
          <div class="form-group">
            <label for="justificativa" class="required">Justificativa / Observação</label>
            <textarea name="justificativa" id="justificativa" required 
                      placeholder="Descreva o motivo da alteração ou observações importantes..."
                      style="min-height: 100px; resize: vertical;"></textarea>
          </div>
          
          <button type="submit" class="submit-btn" id="updateBtn">
            💾 Atualizar Status
          </button>
        </form>
      </div>
      <?php endif; ?>
      
    <?php else: ?>
      <div class="message error" style="text-align: center; padding: 40px;">
        <h3>❌ Agendamento não encontrado</h3>
        <p>O agendamento solicitado não existe ou foi removido do sistema.</p>
      </div>
    <?php endif; ?>
    
    <div style="text-align: center; margin-top: 30px;">
      <?php if (isset($_SESSION['admin_id'])): ?>
        <a href="dashboard.php" class="submit-btn" style="display: inline-block; text-decoration: none; margin-right: 15px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
          📊 Voltar ao Dashboard
        </a>
      <?php endif; ?>
      <a href="index.php" class="submit-btn" style="display: inline-block; text-decoration: none;">
        🏠 Nova Coleta
      </a>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const form = document.getElementById('updateForm');
  const updateBtn = document.getElementById('updateBtn');
  
  if (form) {
    // Loading state no submit
    form.addEventListener('submit', function(e) {
      updateBtn.classList.add('loading');
      updateBtn.textContent = 'Atualizando...';
      updateBtn.disabled = true;
    });
    
    // Validação do formulário
    const statusSelect = document.getElementById('status');
    const justificativaTextarea = document.getElementById('justificativa');
    
    statusSelect.addEventListener('change', function() {
      if (this.value === 'Cancelado') {
        justificativaTextarea.placeholder = 'Informe o motivo do cancelamento...';
      } else if (this.value === 'Concluído') {
        justificativaTextarea.placeholder = 'Descreva como foi realizada a coleta...';
      } else {
        justificativaTextarea.placeholder = 'Descreva o motivo da alteração ou observações importantes...';
      }
    });
  }
  
  // Copiar protocolo ao clicar
  const protocoloElement = document.querySelector('span[style*="monospace"]');
  if (protocoloElement) {
    protocoloElement.style.cursor = 'pointer';
    protocoloElement.title = 'Clique para copiar o protocolo';
    
    protocoloElement.addEventListener('click', function() {
      navigator.clipboard.writeText(this.textContent.trim()).then(function() {
        const originalText = protocoloElement.textContent;
        protocoloElement.textContent = '📋 Copiado!';
        setTimeout(() => {
          protocoloElement.textContent = originalText;
        }, 2000);
      });
    });
  }
});
</script>

</body>
</html>

