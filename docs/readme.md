# ♻️ Sistema de Agendamento de Coletas Recicláveis

Este sistema permite que cidadãos agendem coletas de materiais recicláveis e que administradores visualizem, filtrem e atualizem os agendamentos.

---

## ✅ Como rodar o projeto

### Requisitos:
- PHP 7.4+
- PostgreSQL 12+
- Navegador moderno
- (Opcional) Node.js para testes automatizados

### Instalação:

1. Clone este repositório
2. Crie o banco PostgreSQL `reciclagem`
3. Execute os scripts:
   - `database/init.sql`
   - `database/seeds.sql`
4. Configure a conexão no arquivo `includes/db.php`
5. Inicie o servidor:
   ```bash
   php -S localhost:8000 -t public
   
### Login :

Email: admin@recicla.com  
Senha: admin123