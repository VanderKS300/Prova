document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('form-agendamento');

  if (!form) return;

  form.addEventListener('submit', async function (e) {
    e.preventDefault();

    const formData = {
      full_name: document.getElementById('nome').value.trim(),
      street: document.getElementById('rua').value.trim(),
      number: document.getElementById('numero').value.trim(),
      neighborhood: document.getElementById('bairro').value.trim(),
      city: document.getElementById('cidade').value.trim(),
      scheduled_date: document.getElementById('data').value,
      phone: document.getElementById('telefone').value.trim(),
      email: document.getElementById('email').value.trim(),
      materials: Array.from(document.querySelectorAll('input[name="materiais[]"]:checked')).map(e => parseInt(e.value))
    };

    try {
      const response = await axios.post('https://SEU_BACKEND/api/appointments', formData);

      if (response.status === 201) {
        window.location.href = 'agendamento-confirmado.html';
      } else {
        alert('Erro ao realizar agendamento. Verifique os dados e tente novamente.');
      }
    } catch (err) {
      console.error('Erro ao enviar agendamento:', err);
      alert('Erro ao processar o agendamento. Tente novamente mais tarde.');
    }
  });
});
