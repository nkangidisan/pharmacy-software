describe('Pharmacy Project Basic Test', () => {
  it('Visits the home page and checks for the title', () => {
    cy.visit('/');
    cy.title().should('include', 'Pharmacy');
  });

  it('Checks if the main page contains expected content', () => {
    cy.visit('/');
    cy.contains('Pharmacy').should('exist');
  });
});
