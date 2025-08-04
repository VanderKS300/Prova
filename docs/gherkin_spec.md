# ✍️ Especificações Gherkin

## Funcionalidade: Agendamento de coleta

```gherkin
Cenário: Usuário realiza um agendamento com sucesso
  Dado que estou na página de agendamento
  Quando preencho todos os campos obrigatórios corretamente
  E seleciono uma data futura válida
  E clico em "Agendar"
  Então devo ver a mensagem "Agendamento realizado com sucesso"
  E um número de protocolo deve ser exibido
