<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">

  <title>Contato</title>

  <!-- Bootstrap -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

  <!-- CSS -->
  <link rel="stylesheet" href="/meu-blog/css/style.css">

</head>

<body>

<header>

  <h1>Nosso Blog</h1>

  <nav>
  <a href="/meu-blog/index.php">Home</a>
  <a href="/meu-blog/sobre.php">Sobre</a>
  <a href="/meu-blog/contato.php">Contato</a>
  </nav>

</header>

<!-- BANNER -->
<section class="banner">

  <div class="overlay"></div>

  <div class="banner-content">

    <h2>Contato</h2>

    <p>
      Entre em contato para dúvidas,
      sugestões ou networking.
    </p>

  </div>

</section>

<!-- CONTEÚDO -->
<main>

  <div class="posts">

    <article>

      <h2>Envie uma mensagem</h2>

      <form action="processar_contato.php" method="POST">

  <div class="mb-3">
    <label class="form-label">Nome</label>
    <input
      type="text"
      name="nome"
      class="form-control"
      required>
  </div>

  <div class="mb-3">
    <label class="form-label">Email</label>
    <input
      type="email"
      name="email"
      class="form-control"
      required>
  </div>

  <div class="mb-3">
    <label class="form-label">Mensagem</label>
    <textarea
      name="mensagem"
      class="form-control"
      rows="5"
      required></textarea>
  </div>

  <button type="submit" class="btn btn-success">
    Enviar
  </button>

</form>

    </article>

  </div>

  <!-- SIDEBAR -->
  <aside>

    <h3>Redes</h3>

    <ul>
      <li>GitHub</li>
      <li>Email</li>
    </ul>

  </aside>

</main>

<!-- FOOTER -->
<footer>

  <p>© 2026 - Nosso Blog</p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>