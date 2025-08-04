<?php
require_once '../includes/header.php';
session_start();

$protocolo = $_GET['protocolo'] ?? 'N/A';
?>

<div class="container">
  <div class="header">
    <h1>✅ Agendamento Realizado!</h1>
    <p>Sua solicitação foi processada com sucesso</p>
  </div>
  
  <div class="form-container">
    <div class="message success" style="text-align: center; padding: 30px;">
      <h2 style="margin-bottom: 20px; color: #27ae60;">🎉 Parabéns!</h2>
      <p style="font-size: 1.2rem; margin-bottom: 15px;">
        Seu agendamento de coleta foi realizado com sucesso!
      </p>
      <div style="background: rgba(46, 204, 113, 0.1); padding: 20px; border-radius: 12px; margin: 20px 0;">
        <p style="font-size: 1.1rem; margin-bottom: 10px;">
          <strong>Número de protocolo:</strong>
        </p>
        <p style="font-size: 1.5rem; font-weight: bold; color: #27ae60; font-family: monospace;">
          <?php echo htmlspecialchars($protocolo); ?>
        </p>
      </div>
      <p style="color: #666; margin-bottom: 20px;">
        📝 Anote este número para acompanhar o status da sua coleta
      </p>
      <p style="color: #666; margin-bottom: 30px;">
        📞 Em caso de dúvidas, entre em contato conosco informando o protocolo
      </p>
    </div>
    
    <div style="text-align: center; margin-top: 30px;">
      <a href="index.php" class="submit-btn" style="display: inline-block; text-decoration: none; margin-right: 15px;">
        🏠 Nova Coleta
      </a>
      <a href="detalhe.php?protocolo=<?php echo urlencode($protocolo); ?>" class="submit-btn" style="display: inline-block; text-decoration: none; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        📋 Ver Detalhes
      </a>
    </div>
  </div>
</div>

<script>
// Animação de confete (opcional)
document.addEventListener('DOMContentLoaded', function() {
  // Adicionar efeito de celebração
  const container = document.querySelector('.container');
  container.style.animation = 'fadeInUp 0.8s ease-out';
  
  // Copiar protocolo ao clicar
  const protocoloElement = document.querySelector('p[style*="monospace"]');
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

