<?php
require_once '../includes/header.php';
session_start();
?>

<div class="container">
  <div class="header">
    <h1>🔐 Área Administrativa</h1>
    <p>Acesso restrito para administradores do sistema</p>
  </div>
  
  <div class="form-container">
    <h2 class="form-title">Login do Administrador</h2>
    
    <?php if (isset($_GET['error']) || isset($_SESSION['login_erro'])): ?>
      <div class="message error">
        <?php 
        if (isset($_SESSION['login_erro'])) {
            echo "❌ " . htmlspecialchars($_SESSION['login_erro']);
            unset($_SESSION['login_erro']);
        } elseif (isset($_GET['error'])) {
            switch($_GET['error']) {
                case 'campos_obrigatorios':
                    echo "❌ Preencha todos os campos obrigatórios.";
                    break;
                case 'credenciais_invalidas':
                    echo "❌ Email ou senha incorretos. Tente novamente.";
                    break;
                case 'erro_interno':
                    echo "❌ Erro interno do sistema. Tente novamente mais tarde.";
                    break;
                default:
                    echo "❌ Erro desconhecido. Tente novamente.";
            }
        }
        ?>
      </div>
    <?php endif; ?>
    
    <form action="../controllers/login_process.php" method="POST" id="loginForm">
      <div class="form-grid">
        <div class="form-group">
          <label for="email" class="required">Email</label>
          <input type="email" id="email" name="email" required placeholder="admin@ecoleta.com">
        </div>

        <div class="form-group">
          <label for="senha" class="required">Senha</label>
          <input type="password" id="senha" name="senha" required placeholder="Digite sua senha">
        </div>
      </div>

      <button type="submit" class="submit-btn" id="submitBtn">
        🚀 Entrar no Sistema
      </button>
    </form>
    
    <div style="text-align: center; margin-top: 20px;">
      <a href="index.php">← Voltar para agendamento</a>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const form = document.getElementById('loginForm');
  const submitBtn = document.getElementById('submitBtn');
  
  // Loading state no submit
  form.addEventListener('submit', function(e) {
    submitBtn.classList.add('loading');
    submitBtn.textContent = 'Entrando...';
    submitBtn.disabled = true;
  });
  
  // Animação nos inputs
  const inputs = document.querySelectorAll('input');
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

