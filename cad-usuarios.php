<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastrar Usuário</title>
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
    <section class="card-form">
      <div class="form-header">
        <h2 id="form-titulo"><i class="fa-solid fa-user-plus"></i> Novo Usuário</h2>
        <p>Preencha os dados abaixo para registrar um novo acesso.</p>
      </div>

      <form id="form-usuario">
        <div class="form-group">
          <label for="nome">Nome Completo</label>
          <input type="text" id="nome" placeholder="Ex: Eric Freitas" required>
        </div>

        <div class="form-group">
          <label for="email">E-mail</label>
          <input type="email" id="email" placeholder="nome@empresa.com" required>
        </div>

        <div class="form-row">
          <div class="form-group flex-1">
            <label for="senha">Senha</label>
            <input type="password" id="senha" required>
          </div>
          <div class="form-group flex-1">
            <label for="nivel">Nível</label>
            <select id="nivel">
              <option value="1">Usuário</option>
              <option value="2">Administrador</option>
            </select>
          </div>
        </div>

        <div class="form-actions">
          <a href="usuarios.php" class="btn-voltar"><i class="fa-solid fa-arrow-left"></i> Voltar</a>
          <button type="submit" class="btn-save"><i class="fa-solid fa-check"></i> Finalizar Cadastro</button>
        </div>
      </form>
    </section>
  </main>

</div>

<footer>
  <p>&copy; <?php echo date('Y'); ?> - Desenvolvido na Aula Web 1</p>
</footer>

<script>
  const edit = JSON.parse(sessionStorage.getItem('editUsuario'));

  if (edit) {
    document.getElementById('form-titulo').innerHTML = '<i class="fa-solid fa-user-pen"></i> Editar Usuário';
    document.getElementById('nome').value  = edit.dados.nome;
    document.getElementById('email').value = edit.dados.email;
    document.getElementById('senha').value = edit.dados.password || '';
    document.getElementById('nivel').value = edit.dados.nivel;
  }

  document.getElementById('form-usuario').addEventListener('submit', function(e) {
    e.preventDefault();

    const usuario = {
      nome    : document.getElementById('nome').value.trim(),
      email   : document.getElementById('email').value.trim(),
      password: document.getElementById('senha').value.trim(),
      nivel   : document.getElementById('nivel').value
    };

    let lista = JSON.parse(localStorage.getItem('bancoUsuario')) || [];

    if (edit) {
      lista[edit.index] = usuario;
      sessionStorage.removeItem('editUsuario');
    } else {
      lista.push(usuario);
    }

    localStorage.setItem('bancoUsuario', JSON.stringify(lista));
    window.location.href = 'usuarios.php';
  });
</script>

</body>
</html>
