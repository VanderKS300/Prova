describe('Fluxo de Agendamento de Coleta', () => {
  it('deve permitir que o cidadão realize um agendamento com sucesso', () => {
    cy.visit('http://localhost:8000');

    cy.get('input[name="nome"]').type('Vander KS');
    cy.get('input[name="endereco"]').type('Rua dos Testes, 123');
    cy.get('select[name="materiais[]"]').select(['papel', 'vidro']);
    
    // Data válida: 3 dias úteis depois de hoje
    const data = new Date();
    data.setDate(data.getDate() + 4);
    const dataStr = data.toISOString().split('T')[0];
    cy.get('input[name="data_coleta"]').type(dataStr);

    cy.get('input[name="telefone"]').type('48999990000');
    cy.get('input[name="email"]').type('teste@teste.com');

    cy.get('form').submit();

    cy.contains('Agendamento realizado com sucesso').should('exist');
    cy.contains('Número de protocolo:').should('exist');
  });
});
