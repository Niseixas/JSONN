// Aqui ele cria a parte de salvar 
function salvar() {

  const nome  = document.getElementById('nome').value.trim();
  const email = document.getElementById('email').value.trim();

  if (!nome || !email) {
    alert('Preencha todos os campos!');
    return;
  }

  // 3. Lê a lista atual do localStorage (ou cria lista vazia)
  let lista = JSON.parse(localStorage.getItem('usuarios')) || [];

  // 4. Cria o novo objeto com ID único
  const novoUsuario = {
    id: Date.now(),
    email: email
  };


  lista.push(novoUsuario);

  // Salva a lista atualizada no localStorage
  localStorage.setItem('usuarios', JSON.stringify(lista));

  alert('Usuário salvo com sucesso!');

  // Limpa os campos para o próximo cadastro
  document.getElementById('nome').value  = '';
  document.getElementById('email').value = '';
}