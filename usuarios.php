<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Usuários</title>
  <link rel="stylesheet" href="dash.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="dashboard-container">

  <nav>
    <ul>
      <li><a href="index.php"><i class="fa-solid fa-house"></i> Início</a></li>
      <li><a href="projetos.php"><i class="fa-solid fa-diagram-project"></i> Projetos</a></li>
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
        <h2>Gestão de Usuários</h2>
        <p>Visualize e gerencie as permissões dos usuários do sistema.</p>
      </div>
      <a href="cad-usuarios.php" class="btn" style="margin-top:4px;">
        <i class="fa-solid fa-user-plus"></i> Adicionar Usuário
      </a>
    </div>

    <div class="table-responsive">
      <table>
        <thead>
          <tr>
            <th>ID</th><th>Nome</th><th>E-mail</th><th>Acesso</th><th>Status</th><th>Ações</th>
          </tr>
        </thead>
        <tbody id="corpo-tabela"></tbody>
        <tbody>
          <tr>
            <td colspan="6" align="right" id="info-registros" style="color:#888;font-size:13px;">Total: 0 registro(s)</td>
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
  function renderUsuarios() {
    const lista = JSON.parse(localStorage.getItem('bancoUsuario')) || [];
    const tbody = document.getElementById('corpo-tabela');
    const info  = document.getElementById('info-registros');

    if (lista.length === 0) {
      tbody.innerHTML = '<tr><td colspan="6" align="center" style="padding:30px;color:#999;">Nenhum usuário cadastrado ainda.</td></tr>';
      info.textContent = 'Total: 0 registro(s)';
      return;
    }

    tbody.innerHTML = lista.map((u, i) => {
      const nivel = u.nivel == 2 ? 'Administrador' : 'Usuário';
      return `
        <tr>
          <td>${String(i+1).padStart(2,'0')}</td>
          <td>${u.nome}</td>
          <td>${u.email}</td>
          <td>${nivel}</td>
          <td><span class="badge ativo">Ativo</span></td>
          <td>
            <button class="btn-icon" onclick="editar(${i})"><i class="fa-solid fa-pen"></i></button>
            <button class="btn-icon" style="color:#c0392b;" onclick="excluir(${i})"><i class="fa-solid fa-trash-can"></i></button>
          </td>
        </tr>`;
    }).join('');

    info.textContent = `Total: ${lista.length} registro(s)`;
  }

  function editar(index) {
    const lista = JSON.parse(localStorage.getItem('bancoUsuario')) || [];
    sessionStorage.setItem('editUsuario', JSON.stringify({ index, dados: lista[index] }));
    window.location.href = 'cad-usuarios.php';
  }

  function excluir(index) {
    if (!confirm('Deseja excluir este usuário?')) return;
    const lista = JSON.parse(localStorage.getItem('bancoUsuario')) || [];
    lista.splice(index, 1);
    localStorage.setItem('bancoUsuario', JSON.stringify(lista));
    renderUsuarios();
  }

  renderUsuarios();
</script>

</body>
</html>
