<?php
session_start();
// Aqui futuramente pode validar login
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Painel Administrativo</title>
  <link rel="stylesheet" href="style.css">
  <!-- Ícones do Google -->
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <style>
    .admin-header {
      display: flex;
      justify-content: flex-end; /* botão no lado direito */
      align-items: center;
      padding: 10px 20px;
      border-bottom: 1px solid #ddd;
      background: #fff;
    }

    .btn-admin {
      display: flex;
      align-items: center;
      justify-content: center;
      background: #0d47a1;
      color: #fff;
      width: 42px;
      height: 42px;
      border-radius: 8px;
      text-decoration: none;
      transition: background 0.3s;
    }

    .btn-admin:hover {
      background: #06337c;
    }

    .editar-icone {
      cursor: pointer;
      font-size: 20px;
      color: #2563eb;
      margin-left: 8px;
      transition: color 0.3s;
    }
    .editar-icone:hover {
      color: #0d47a1;
    }
  </style>
</head>
<body>
  <!-- Cabeçalho do ADM -->
  <header>
    <div class="admin-header">
      <!-- Ícone que leva para publicar.php -->
      <a href="publicar.php" class="btn-admin" title="Publicar Notícia">
        <span class="material-icons">edit_note</span>
      </a>
    </div>
  </header>

  <!-- Conteúdo do painel (Notícias, Eventos, Newsletter, Rodapé etc.) -->
  <section class="noticias">
    <h2>
      Gerenciar Notícias
      <span class="material-icons editar-icone" title="Editar todas as notícias">edit</span>
    </h2>
    <div class="cards">
      <div class="card">
        <img src="https://static.todamateria.com.br/upload/fe/ir/feira-de-ciencias-og.jpg" alt="Notícia 1">
        <span class="categoria">Categoria</span>
        <h3>Título da Notícia 1</h3>
        <p>Resumo curto da notícia...</p>
        <a href="noticia1.php">Ler mais</a>
        <span class="material-icons editar-icone" title="Editar esta notícia">edit</span>
      </div>

      <div class="card">
        <img src="https://st4.depositphotos.com/5524162/20319/v/1600/depositphotos_203197592-stock-illustration-vector-paper-cut-theater-festival.jpg" alt="Notícia 2">
        <span class="categoria">Categoria</span>
        <h3>Título da Notícia 2</h3>
        <p>Resumo curto da notícia...</p>
        <a href="noticia2.php">Ler mais</a>
        <span class="material-icons editar-icone" title="Editar esta notícia">edit</span>
      </div>

      <div class="card">
        <img src="img/noticia3.jpg" alt="Notícia 3">
        <span class="categoria">Categoria</span>
        <h3>Título da Notícia 3</h3>
        <p>Resumo curto da notícia...</p>
        <a href="noticia3.php">Ler mais</a>
        <span class="material-icons editar-icone" title="Editar esta notícia">edit</span>
      </div>
    </div>
  </section>

  <section class="eventos">
    <h2>
      Gerenciar Eventos
      <span class="material-icons editar-icone" title="Editar todos os eventos">edit</span>
    </h2>
    <div class="lista-eventos">
      <div class="evento">
        <div class="icone"><span class="material-icons">event</span></div>
        <div class="evento-info">
          <h3>Evento 1</h3>
          <p>Descrição rápida do evento</p>
        </div>
        <span class="material-icons editar-icone" title="Editar este evento">edit</span>
      </div>
      <div class="evento">
        <div class="icone"><span class="material-icons">event</span></div>
        <div class="evento-info">
          <h3>Evento 2</h3>
          <p>Descrição rápida do evento</p>
        </div>
        <span class="material-icons editar-icone" title="Editar este evento">edit</span>
      </div>
      <div class="evento">
        <div class="icone"><span class="material-icons">event</span></div>
        <div class="evento-info">
          <h3>Evento 3</h3>
          <p>Descrição rápida do evento</p>
        </div>
        <span class="material-icons editar-icone" title="Editar este evento">edit</span>
      </div>
      <div class="evento">
        <div class="icone"><span class="material-icons">event</span></div>
        <div class="evento-info">
          <h3>Evento 4</h3>
          <p>Descrição rápida do evento</p>
        </div>
        <span class="material-icons editar-icone" title="Editar este evento">edit</span>
      </div>
    </div>
  </section>

  <section class="newsletter">
    <h2>
      Gerenciar Newsletter
      <span class="material-icons editar-icone" title="Editar newsletter">edit</span>
    </h2>
    <p>Fique por dentro das últimas notícias e eventos!</p>
    <form>
      <input type="email" placeholder="Digite seu e-mail" required>
      <button type="submit">Inscrever</button>
    </form>
  </section>

  <footer>
    <div class="footer-container">
      <div>
        <h3>
          Sobre nós
          <span class="material-icons editar-icone" title="Editar sobre nós">edit</span>
        </h3>
        <p>Texto sobre a empresa/organização...</p>
      </div>
      <div>
        <h4>
          Contato
          <span class="material-icons editar-icone" title="Editar contato">edit</span>
        </h4>
        <p>Email: contato@exemplo.com</p>
        <p>Telefone: (11) 9999-9999</p>
      </div>
      <div>
        <h4>
          Links Úteis
          <span class="material-icons editar-icone" title="Editar links úteis">edit</span>
        </h4>
        <p><a href="index.php">Página inicial</a></p>
        <p><a href="login.php">Login</a></p>
      </div>
    </div>
  </footer>

  <div style="text-align:center; margin:40px;">
    <a href="index.php" class="btn-voltar">Sair do painel</a>
  </div>
</body>
</html>
