<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Projetos</title>
  <link rel="stylesheet" href="dash.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="dashboard-container">

  <nav>
    <ul>
      <li><a href="index.php"><i class="fa-solid fa-house"></i> Início</a></li>
      <li><a href="projetos.php" class="nav-ativo"><i class="fa-solid fa-diagram-project"></i> Projetos</a></li>
      <li><a href="#"><i class="fa-solid fa-chart-bar"></i> Relatórios</a></li>
      <li><a href="#"><i class="fa-solid fa-gear"></i> Configurações</a></li>
    </ul>

    <div class="perfil-usuario">
      <img src="https://ui-avatars.com/api/?name=Nicoly+Seixas&background=060273&color=52FCFF" alt="avatar">
      <span>Nicoly</span>
    </div>
  </nav>

  <main>

    <div class="header-content" style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px;">
      <div>
        <h2><i class="fa-solid fa-diagram-project"></i> Projetos</h2>
        <p>Cadastre, edite e exclua os projetos do sistema.</p>
      </div>
      <a href="cad-projetos.php" class="btn" style="margin-top:4px;">
        <i class="fa-solid fa-plus"></i> Novo Projeto
      </a>
    </div>

    <!-- TABELA DE PROJETOS -->
    <div class="table-responsive">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Nome do Projeto</th>
            <th>Responsável</th>
            <th>E-mail</th>
            <th>Status</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody id="corpo-tabela"></tbody>
        <tbody>
          <tr>
            <td colspan="6" align="right" id="info-registros" style="color:#888; font-size:13px;">
              Total: 0 registro(s)
            </td>
          </tr>
        </tbody>
      </table>
    </div>

  </main>

</div>

<footer>
  <p>&copy; <?php echo date('Y'); ?> - Desenvolvido na Aula Web 1</p>
</footer>

<script>
  // ─── READ: lê e renderiza projetos do localStorage ───
  function renderProjetos() {
    const lista = JSON.parse(localStorage.getItem('bancoProjetos')) || [];
    const tbody = document.getElementById('corpo-tabela');
    const info  = document.getElementById('info-registros');

    if (lista.length === 0) {
      tbody.innerHTML = '<tr><td colspan="6" align="center" style="padding:30px; color:#999;">Nenhum projeto cadastrado ainda.</td></tr>';
      info.textContent = 'Total: 0 registro(s)';
      return;
    }

    tbody.innerHTML = lista.map((p, i) => `
      <tr id="linha-${p.id}">
        <td>${String(i + 1).padStart(2, '0')}</td>
        <td><strong>${p.nome}</strong></td>
        <td>${p.responsavel}</td>
        <td>${p.email}</td>
        <td><span class="badge ativo">Ativo</span></td>
        <td>
          <button class="btn-icon" title="Editar" onclick="abrirEdicao(${p.id})">
            <i class="fa-solid fa-pen"></i>
          </button>
          <button class="btn-icon" title="Excluir" style="color:#c0392b;" onclick="excluir(${p.id})">
            <i class="fa-solid fa-trash-can"></i>
          </button>
        </td>
      </tr>
    `).join('');

    info.textContent = `Total: ${lista.length} registro(s)`;
  }

  // ─── UPDATE passo 1: abre edição inline na linha da tabela ───
  function abrirEdicao(id) {
    const lista   = JSON.parse(localStorage.getItem('bancoProjetos')) || [];
    const projeto = lista.find(p => p.id === id);
    if (!projeto) return;

    const linha = document.getElementById(`linha-${id}`);
    if (!linha) return;

    linha.innerHTML = `
      <td colspan="6">
        <div class="edit-area-tabela">
          <div class="edit-row">
            <div class="form-group-inline">
              <label>Nome do Projeto</label>
              <input class="edit-input-tabela" id="edit-nome-${id}"        type="text"  value="${projeto.nome}" />
            </div>
            <div class="form-group-inline">
              <label>Responsável</label>
              <input class="edit-input-tabela" id="edit-responsavel-${id}" type="text"  value="${projeto.responsavel}" />
            </div>
            <div class="form-group-inline">
              <label>E-mail</label>
              <input class="edit-input-tabela" id="edit-email-${id}"       type="email" value="${projeto.email}" />
            </div>
          </div>
          <div class="edit-acoes">
            <button class="btn-save"   onclick="salvarEdicao(${id})"><i class="fa-solid fa-check"></i> Salvar</button>
            <button class="btn-voltar" onclick="renderProjetos()"><i class="fa-solid fa-xmark"></i> Cancelar</button>
          </div>
        </div>
      </td>
    `;
  }

  // ─── UPDATE passo 2: grava alterações ───
  function salvarEdicao(id) {
    const novoNome        = document.getElementById(`edit-nome-${id}`).value.trim();
    const novoResponsavel = document.getElementById(`edit-responsavel-${id}`).value.trim();
    const novoEmail       = document.getElementById(`edit-email-${id}`).value.trim();

    if (!novoNome || !novoResponsavel || !novoEmail) {
      alert('Preencha todos os campos!');
      return;
    }

    let lista = JSON.parse(localStorage.getItem('bancoProjetos')) || [];
    const index = lista.findIndex(p => p.id === id);

    lista[index].nome        = novoNome;
    lista[index].responsavel = novoResponsavel;
    lista[index].email       = novoEmail;

    localStorage.setItem('bancoProjetos', JSON.stringify(lista));
    renderProjetos();
  }

  // ─── DELETE ───
  function excluir(id) {
    if (!confirm('Deseja excluir este projeto?')) return;

    let lista = JSON.parse(localStorage.getItem('bancoProjetos')) || [];
    lista = lista.filter(p => p.id !== id);

    localStorage.setItem('bancoProjetos', JSON.stringify(lista));
    renderProjetos();
  }

  // Roda ao abrir a página
  renderProjetos();
</script>

</body>
</html>
