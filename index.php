<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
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

    <div class="header-content">
      <h2>Bem-vinda, Nicoly 👋</h2>
      <p>Visão geral do sistema — acesse os módulos pelo menu lateral.</p>
    </div>

    <section class="container-cards">

      <article>
        <h2><i class="fa-solid fa-users"></i> Módulo de Usuários</h2>
        <p>Gerencie os acessos e permissões do sistema nesta área.</p>
        <a href="usuarios.php" class="btn">Acessar</a>
      </article>

      <article>
        <h2><i class="fa-solid fa-diagram-project"></i> Projetos</h2>
        <p>Cadastre e gerencie os projetos com nome e responsável.</p>
        <a href="projetos.php" class="btn">Acessar</a>
      </article>

      <article>
        <h2><i class="fa-solid fa-server"></i> Configurações de Servidor</h2>
        <p>Ajuste as portas do Apache e o banco de dados.</p>
        <a href="#" class="btn">Acessar</a>
      </article>

    </section>

  </main>

</div>

<footer>
  <p>&copy; <?php echo date('Y'); ?> - Desenvolvido na Aula Web 1</p>
</footer>

</body>
</html>
