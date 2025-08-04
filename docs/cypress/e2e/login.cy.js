describe('Login do Administrador', () => {
  it('deve permitir login com credenciais válidas', () => {
    cy.visit('http://localhost:8000/login.php');

    cy.get('input[name="email"]').type('admin@recicla.com');
    cy.get('input[name="senha"]').type('admin123');

    cy.get('form').submit();

    cy.url().should('include', '/dashboard.php');
    cy.contains('Painel de Agendamentos');
  });

  it('deve exibir erro com credenciais inválidas', () => {
    cy.visit('http://localhost:8000/login.php');

    cy.get('input[name="email"]').type('admin@recicla.com');
    cy.get('input[name="senha"]').type('errada');

    cy.get('form').submit();

    cy.contains('Credenciais inválidas');
  });
});
