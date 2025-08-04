// Exemplo de validação extra (se quiser adicionar melhorias)
document.addEventListener("DOMContentLoaded", () => {
  const form = document.querySelector("form");

  if (form) {
    form.addEventListener("submit", function (e) {
      const dateInput = form.querySelector('input[name="data_coleta"]');
      if (dateInput) {
        const selectedDate = new Date(dateInput.value);
        const now = new Date();
        const twoDaysLater = new Date();
        twoDaysLater.setDate(now.getDate() + 2);

        if (selectedDate < twoDaysLater) {
          alert("A data sugerida deve ser pelo menos 2 dias úteis após a data atual.");
          e.preventDefault();
        }
      }
    });
  }
});
