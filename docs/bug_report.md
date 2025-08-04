
---

## 📁 `docs/bug_report.md`  
**(RQNF11 – Bug identificado via teste funcional manual)**

```markdown
# 🐞 Bug Report - Teste Funcional

## ID: BUG-001
**Componente:** Formulário de Agendamento  
**Descrição:** Se o usuário tentar submeter a data com JavaScript desabilitado, a data pode ser anterior a 2 dias úteis.  
**Impacto:** Baixo  
**Status:** Corrigido  
**Correção aplicada:** Validação extra no lado servidor (PHP) para garantir a regra de negócio RN001.2
