// ─────────────────────────────────────────
// READ — lê e exibe todos os usuários
// ─────────────────────────────────────────
function carregarDados() {
  const ul    = document.getElementById('lista-tela');
  const lista = JSON.parse(localStorage.getItem('usuarios')) || [];

  // Limpa a tela antes de redesenhar
  ul.innerHTML = '';

  // Se a lista estiver vazia, mostra aviso
  if (lista.length === 0) {
    ul.innerHTML = '<p class="vazio">Nenhum usuário cadastrado ainda.</p>';
    return;
  }

  // Percorre a lista e cria um <li> para cada usuário
  lista.forEach(function(usuario) {
    const li = document.createElement('li');
    li.dataset.id = usuario.id; // guarda o ID no elemento HTML

    li.innerHTML = `
      <div class="info">
        <strong>${usuario.nome}</strong>
        <span>${usuario.email}</span>
      </div>
      <div class="acoes">
        <button class="btn-editar"  onclick="iniciarEdicao(${usuario.id})">Editar</button>
        <button class="btn-excluir" onclick="excluir(${usuario.id})">Excluir</button>
      </div>
    `;

    ul.appendChild(li);
  });
}


// ─────────────────────────────────────────
// UPDATE — passo 1: abre os campos de edição
// ─────────────────────────────────────────
function iniciarEdicao(id) {

  // Busca o usuário no localStorage pelo ID
  const lista   = JSON.parse(localStorage.getItem('usuarios')) || [];
  const usuario = lista.find(function(u) { return u.id === id; });
  if (!usuario) return;

  // Encontra o <li> na tela pelo data-id
  const li = document.querySelector(`li[data-id="${id}"]`);
  if (!li) return;

  // Substitui o conteúdo do <li> por inputs preenchidos com os dados atuais
  li.innerHTML = `
    <div class="edit-area">
      <input class="edit-input" id="edit-nome-${id}"  type="text"  value="${usuario.nome}" />
      <input class="edit-input" id="edit-email-${id}" type="email" value="${usuario.email}" />
      <div class="acoes">
        <button class="btn-salvar"   onclick="salvarEdicao(${id})">Salvar</button>
        <button class="btn-cancelar" onclick="carregarDados()">Cancelar</button>
      </div>
    </div>
  `;
}


// ─────────────────────────────────────────
// UPDATE — passo 2: confirma e grava
// ─────────────────────────────────────────
function salvarEdicao(id) {

  // Pega os novos valores digitados
  const novoNome  = document.getElementById(`edit-nome-${id}`).value.trim();
  const novoEmail = document.getElementById(`edit-email-${id}`).value.trim();

  if (!novoNome || !novoEmail) {
    alert('Preencha todos os campos!');
    return;
  }

  // Encontra o índice do usuário no array
  let lista = JSON.parse(localStorage.getItem('usuarios')) || [];
  const index = lista.findIndex(function(u) { return u.id === id; });

  // Atualiza os dados
  lista[index].nome  = novoNome;
  lista[index].email = novoEmail;

  // Salva e recarrega a tela
  localStorage.setItem('usuarios', JSON.stringify(lista));
  carregarDados();
}


// ─────────────────────────────────────────
// DELETE — remove o usuário pelo ID
// ─────────────────────────────────────────
function excluir(id) {
  if (!confirm('Tem certeza que deseja excluir?')) return;

  let lista = JSON.parse(localStorage.getItem('usuarios')) || [];

  // filter devolve uma nova lista sem o usuário com esse ID
  lista = lista.filter(function(u) { return u.id !== id; });

  localStorage.setItem('usuarios', JSON.stringify(lista));
  carregarDados();
}


// Roda assim que a página abre
carregarDados();