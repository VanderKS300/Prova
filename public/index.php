<?php
require_once '../includes/header.php';
session_start();
?>

<div class="container">
  <div class="header">
    <h1>🌱 EcoColeta</h1>
    <p>Sistema inteligente de agendamento de coleta seletiva</p>
    <a href="login.php" class="login-btn">🔐 Login</a>
  </div>
  
  <div class="form-container">
    <h2 class="form-title">Agendar Coleta de Materiais Recicláveis</h2>
    
    <form action="../controllers/agendar.php" method="POST" id="agendamentoForm">
      <div class="form-grid">
        <div class="form-group">
          <label for="nome" class="required">Nome completo</label>
          <input type="text" id="nome" name="nome" required placeholder="Digite seu nome completo">
        </div>

        <div class="form-group">
          <label for="endereco" class="required">Endereço completo</label>
          <input type="text" id="endereco" name="endereco" required placeholder="Rua, número, bairro, cidade">
        </div>

        <div class="form-group">
          <label class="required">Tipos de material reciclável</label>
          <div class="materials-grid">
            <div class="material-option">
              <input type="checkbox" id="papel" name="materiais[]" value="papel">
              <label for="papel" class="material-label">📄 Papel</label>
            </div>
            <div class="material-option">
              <input type="checkbox" id="plastico" name="materiais[]" value="plastico">
              <label for="plastico" class="material-label">🥤 Plástico</label>
            </div>
            <div class="material-option">
              <input type="checkbox" id="vidro" name="materiais[]" value="vidro">
              <label for="vidro" class="material-label">🍶 Vidro</label>
            </div>
            <div class="material-option">
              <input type="checkbox" id="metal" name="materiais[]" value="metal">
              <label for="metal" class="material-label">🥫 Metal</label>
            </div>
            <div class="material-option">
              <input type="checkbox" id="eletronico" name="materiais[]" value="eletronico">
              <label for="eletronico" class="material-label">📱 Eletrônicos</label>
            </div>
          </div>
        </div>

        <div class="form-group">
          <label for="data_coleta" class="required">Data sugerida para coleta</label>
          <input type="date" id="data_coleta" name="data_coleta" required>
        </div>

        <div class="form-group">
          <label for="telefone" class="required">Telefone para contato</label>
          <input type="tel" id="telefone" name="telefone" required placeholder="(00) 00000-0000">
        </div>

        <div class="form-group">
          <label for="email">Email (opcional)</label>
          <input type="email" id="email" name="email" placeholder="seu@email.com">
        </div>
      </div>

      <button type="submit" class="submit-btn" id="submitBtn">
        🚛 Agendar Coleta
      </button>
    </form>
  </div>
</div>

<script>
// Validação e melhorias de UX
document.addEventListener('DOMContentLoaded', function() {
  const form = document.getElementById('agendamentoForm');
  const submitBtn = document.getElementById('submitBtn');
  
  // Definir data mínima como 2 dias úteis após hoje - RN001.2
  const dataInput = document.getElementById('data_coleta');
  const hoje = new Date();
  let dataMinima = new Date(hoje);
  
  // Adicionar 2 dias
  dataMinima.setDate(dataMinima.getDate() + 2);
  
  // Verificar se cai em fim de semana e ajustar para próximo dia útil
  while (dataMinima.getDay() === 0 || dataMinima.getDay() === 6) { // 0 = Domingo, 6 = Sábado
    dataMinima.setDate(dataMinima.getDate() + 1);
  }
  
  dataInput.min = dataMinima.toISOString().split('T')[0];
  
  // Máscara para telefone
  const telefoneInput = document.getElementById('telefone');
  telefoneInput.addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length >= 11) {
      value = value.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
    } else if (value.length >= 7) {
      value = value.replace(/(\d{2})(\d{4})(\d{0,4})/, '($1) $2-$3');
    } else if (value.length >= 3) {
      value = value.replace(/(\d{2})(\d{0,5})/, '($1) $2');
    }
    e.target.value = value;
  });
  
  // Validação de materiais
  const materiaisCheckboxes = document.querySelectorAll('input[name="materiais[]"]');
  
  function validarMateriais() {
    const algumSelecionado = Array.from(materiaisCheckboxes).some(cb => cb.checked);
    materiaisCheckboxes.forEach(cb => {
      if (!algumSelecionado) {
        cb.setCustomValidity('Selecione pelo menos um tipo de material');
      } else {
        cb.setCustomValidity('');
      }
    });
  }
  
  materiaisCheckboxes.forEach(cb => {
    cb.addEventListener('change', validarMateriais);
  });
  
  // Loading state no submit
  form.addEventListener('submit', function(e) {
    validarMateriais();
    
    const algumMaterialSelecionado = Array.from(materiaisCheckboxes).some(cb => cb.checked);
    if (!algumMaterialSelecionado) {
      e.preventDefault();
      alert('Por favor, selecione pelo menos um tipo de material reciclável.');
      return;
    }
    
    submitBtn.classList.add('loading');
    submitBtn.textContent = 'Processando...';
    submitBtn.disabled = true;
  });
  
  // Animação nos inputs
  const inputs = document.querySelectorAll('input, select, textarea');
  inputs.forEach(input => {
    input.addEventListener('focus', function() {
      this.parentElement.style.transform = 'scale(1.02)';
    });
    
    input.addEventListener('blur', function() {
      this.parentElement.style.transform = 'scale(1)';
    });
  });
});
</script>

</body>
</html>

