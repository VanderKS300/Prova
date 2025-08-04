document.getElementById('form-agendamento').addEventListener('submit', async function (e) {
  e.preventDefault();

  const formData = {
    full_name: document.getElementById('nome').value,
    street: document.getElementById('rua').value,
    number: document.getElementById('numero').value,
    neighborhood: document.getElementById('bairro').value,
    city: document.getElementById('cidade').value,
    scheduled_date: document.getElementById('data').value,
    phone: document.getElementById('telefone').value,
    email: document.getElementById('email').value,
    materials: Array.from(document.querySelectorAll('input[name="materiais[]"]:checked')).map(e => parseInt(e.value))
  };

  try {
    const response = await axios.post('https://SEU_BACKEND/api/appointments', formData); // troque a URL

    if (response.status === 201) {
      window.location.href = 'agendamento-confirmado.html';
    } else {
      alert('Erro ao realizar agendamento. Tente novamente.');
    }
  } catch (err) {
    console.error(err);
    alert('Erro no servidor. Verifique os dados e tente novamente.');
  }
});
