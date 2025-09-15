<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <section class="login">
    <div class="login-box">
      <h2>Área Restrita</h2>
      <p>Faça login para acessar o painel administrativo</p>
      
      <!-- Formulário que redireciona para admin.php -->
      <form action="admin.php" method="post">
        <label for="usuario">Usuário</label>
        <input type="text" id="usuario" name="usuario" required>

        <label for="senha">Senha</label>
        <input type="password" id="senha" name="senha" required>

        <button type="submit">Entrar</button>
      </form>

      <a href="index.php" class="btn-voltar">Voltar ao site</a>
    </div>
  </section>
</body>
</html>
