<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastrar Projeto</title>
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

    <section class="card-form">

      <div class="form-header">
        <h2 id="form-titulo"><i class="fa-solid fa-diagram-project"></i> Novo Projeto</h2>
        <p>Preencha os dados abaixo para registrar um novo projeto.</p>
      </div>

      <form id="form-projeto">

        <div class="form-group">
          <label for="nome">Nome do Projeto</label>
          <input type="text" id="nome" name="nome" placeholder="Ex: Sistema de Vendas" required>
        </div>

        <div class="form-group">
          <label for="responsavel">Responsável</label>
          <input type="text" id="responsavel" name="responsavel" placeholder="Ex: Nicoly Seixas" required>
        </div>

        <div class="form-group">
          <label for="email">E-mail do Responsável</label>
          <input type="email" id="email" name="email" placeholder="nome@empresa.com" required>
        </div>

        <div class="form-actions">
          <a href="projetos.php" class="btn-voltar">
            <i class="fa-solid fa-arrow-left"></i> Voltar
          </a>
          <button type="submit" class="btn-save">
            <i class="fa-solid fa-check"></i> Finalizar Cadastro
          </button>
        </div>

      </form>

    </section>

  </main>

</div>

<footer>
  <p>&copy; <?php echo date('Y'); ?> - Desenvolvido na Aula Web 1</p>
</footer>

<script>
  // Carrega dados para edição (se vier de um clique em "Editar" na lista)
  const edit = JSON.parse(sessionStorage.getItem('editProjeto'));

  if (edit) {
    document.getElementById('form-titulo').innerHTML =
      '<i class="fa-solid fa-pen-to-square"></i> Editar Projeto';
    document.getElementById('nome').value         = edit.dados.nome;
    document.getElementById('responsavel').value  = edit.dados.responsavel;
    document.getElementById('email').value        = edit.dados.email;
  }

  // Submit: salva ou atualiza no localStorage
  document.getElementById('form-projeto').addEventListener('submit', function(e) {
    e.preventDefault();

    const projeto = {
      id          : edit ? edit.dados.id : Date.now(),
      nome        : document.getElementById('nome').value.trim(),
      responsavel : document.getElementById('responsavel').value.trim(),
      email       : document.getElementById('email').value.trim()
    };

    let lista = JSON.parse(localStorage.getItem('bancoProjetos')) || [];

    if (edit) {
      const index = lista.findIndex(p => p.id === edit.dados.id);
      lista[index] = projeto;
      sessionStorage.removeItem('editProjeto');
    } else {
      lista.push(projeto);
    }

    localStorage.setItem('bancoProjetos', JSON.stringify(lista));
    window.location.href = 'projetos.php';
  });
</script>

</body>
</html>
