<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">

  <title>Nosso Blog</title>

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

<section class="banner">

  <!-- CARROSSEL -->
  <div id="carouselExample"
       class="carousel slide"
       data-bs-ride="carousel">

    <div class="carousel-indicators">

      <button type="button"
              data-bs-target="#carouselExample"
              data-bs-slide-to="0"
              class="active">
      </button>

      <button type="button"
              data-bs-target="#carouselExample"
              data-bs-slide-to="1">
      </button>

      <button type="button"
              data-bs-target="#carouselExample"
              data-bs-slide-to="2">
      </button>

    </div>

    <div class="carousel-inner">

      <div class="carousel-item active">
        <img src="img/imagem1.jpg"
             class="d-block w-100"
             alt="Imagem 1">
      </div>

      <div class="carousel-item">
        <img src="img/imagem2.jpg"
             class="d-block w-100"
             alt="Imagem 2">
      </div>

      <div class="carousel-item">
        <img src="img/imagem3.jpg"
             class="d-block w-100"
             alt="Imagem 3">
      </div>

    </div>

    <!-- CONTROLES -->
    <button class="carousel-control-prev"
            type="button"
            data-bs-target="#carouselExample"
            data-bs-slide="prev">

      <span class="carousel-control-prev-icon"></span>

    </button>

    <button class="carousel-control-next"
            type="button"
            data-bs-target="#carouselExample"
            data-bs-slide="next">

      <span class="carousel-control-next-icon"></span>

    </button>

  </div>

  <!-- OVERLAY ESCURO -->
  <div class="overlay"></div>

  <!-- TEXTO -->
  <div class="banner-content">

    <h2>Bem-vindo ao nosso blog</h2>

    <p>
      Compartilhando experiência de criação de site
      e outras tecnologias
    </p>

  </div>

</section>

<main>
  <div class="posts">

    <article>
      <h2> Nosso primeiro post</h2>
      <p>Aqui é o meio do qual manifestamos nosso progresso no desenvolvimento e anotações acerca dos temas que abordo.</p>
      <a href="/meu-blog/post1.php">Ler mais</a>
    </article>

    <article>
      <h2>Outros</h2>
      <p>Alguma outra coisa</p>
      <a href="/meu-blog/post2.php">Ler mais</a>
    </article>

  </div>

  <aside>
    <h3>Sobre nós</h3>
    <p>Somos estudantes e relataremos o progresso dessa página</p>

    <h3>Categorias</h3>
    <ul>
      <li>Tecnologia</li>
      <li>Programação</li>
      <li>Teste</li>
      
    </ul>
  </aside>
</main>

<footer>
  <p>© 2026 - Nosso Blog</p>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

