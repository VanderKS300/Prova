// Sistema simples de tratamento de erros frontend
// RQNF4 - O frontend deve tratar todos os erros retornados pelo backend

document.addEventListener('DOMContentLoaded', function() {
    // Interceptar envio de formulários
    const forms = document.querySelectorAll('form');
    
    forms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            const submitBtn = form.querySelector('button[type="submit"]');
            
            // Mostrar loading
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.classList.add('loading');
                const originalText = submitBtn.textContent;
                submitBtn.textContent = 'Processando...';
                
                // Restaurar botão após timeout (fallback)
                setTimeout(function() {
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('loading');
                    submitBtn.textContent = originalText;
                }, 10000);
            }
        });
    });
});

// Função para mostrar mensagens de erro
function showErrorMessage(message, container) {
    // Remover mensagens existentes
    const existingMessages = container.querySelectorAll('.message');
    existingMessages.forEach(function(msg) {
        msg.remove();
    });
    
    // Criar nova mensagem de erro
    const messageDiv = document.createElement('div');
    messageDiv.className = 'message error';
    messageDiv.innerHTML = '❌ ' + message;
    
    // Inserir antes do formulário
    const form = container.querySelector('form');
    if (form) {
        container.insertBefore(messageDiv, form);
    } else {
        container.insertBefore(messageDiv, container.firstChild);
    }
    
    // Auto-remover após 8 segundos
    setTimeout(function() {
        if (messageDiv.parentNode) {
            messageDiv.remove();
        }
    }, 8000);
}

// Função para mostrar mensagens de sucesso
function showSuccessMessage(message, container) {
    // Remover mensagens existentes
    const existingMessages = container.querySelectorAll('.message');
    existingMessages.forEach(function(msg) {
        msg.remove();
    });
    
    // Criar nova mensagem de sucesso
    const messageDiv = document.createElement('div');
    messageDiv.className = 'message success';
    messageDiv.innerHTML = '✅ ' + message;
    
    // Inserir antes do formulário
    const form = container.querySelector('form');
    if (form) {
        container.insertBefore(messageDiv, form);
    } else {
        container.insertBefore(messageDiv, container.firstChild);
    }
    
    // Auto-remover após 5 segundos
    setTimeout(function() {
        if (messageDiv.parentNode) {
            messageDiv.remove();
        }
    }, 5000);
}

