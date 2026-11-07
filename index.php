<?php
declare(strict_types=1);
require __DIR__ . '/config/bootstrap.php';
$app = require __DIR__ . '/config/app.php';
require __DIR__ . '/config/database.php';
$featured = [];
try {
  $featured = database()->query('SELECT name, image_path, field_of_work, biography FROM personalities WHERE published = 1 ORDER BY name LIMIT 5')->fetch_all(MYSQLI_ASSOC);
} catch (Throwable $exception) {
  // A página inicial continua acessível enquanto o banco está sendo configurado.
}
?><!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Descubra uma mulher inspiradora da história com quem você compartilha valores e características.">
  <title><?= e($app['name']) ?> — mulheres que inspiram</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/app.css" rel="stylesheet">
</head>
<body>
  <header class="site-header">
    <nav class="navbar navbar-expand-lg container py-3" aria-label="Navegação principal">
      <a class="navbar-brand" href="index.php"><span class="brand-mark" aria-hidden="true">✳</span> <?= e($app['name']) ?></a>
      <a class="btn btn-outline-dark ms-auto" href="#como-funciona">Como funciona</a>
    </nav>
  </header>
  <main>
    <section class="hero container py-5 py-lg-6">
      <div class="row align-items-center g-5">
        <div class="col-lg-7">
          <p class="eyebrow">Histórias que atravessam o tempo</p>
          <h1>Que mulher da história tem algo <em>em comum com você?</em></h1>
          <p class="hero-copy">Responda a algumas perguntas sobre seus valores e interesses. No final, conheça uma mulher extraordinária cuja trajetória pode inspirar a sua.</p>
          <a class="btn btn-primary btn-lg" href="quiz.php">Iniciar o quiz <span aria-hidden="true">→</span></a>
          <p class="small text-secondary mt-3 mb-0">Sem cadastro. Uma experiência rápida para descobrir e aprender.</p>
        </div>
        <div class="col-lg-5">
          <div class="quote-card" aria-label="Mensagem do projeto">
            <span class="quote-symbol" aria-hidden="true">“</span>
            <p>Cada grande história começa com alguém que escolheu seguir em frente.</p>
            <span class="quote-caption">Uma jornada de descoberta e inspiração</span>
            <div class="orbit orbit-one" aria-hidden="true"></div><div class="orbit orbit-two" aria-hidden="true"></div>
          </div>
        </div>
      </div>
    </section>
    <?php if ($featured): ?>
    <section class="profiles-section py-5" id="personalidades">
      <div class="container py-3">
        <div class="text-center mb-5"><p class="eyebrow">Conheça algumas trajetórias</p><h2>Mulheres que abriram caminhos</h2></div>
        <div class="row g-4">
          <?php foreach ($featured as $person): ?>
          <article class="col-sm-6 col-lg-4"><div class="profile-card">
            <?php if ($person['image_path']): ?><img class="profile-image" src="<?= e($person['image_path']) ?>" alt="Ilustração representativa de <?= e($person['name']) ?>"><?php endif; ?>
            <div class="p-4"><p class="eyebrow mb-2"><?= e($person['field_of_work']) ?></p><h3><?= e($person['name']) ?></h3><p class="profile-bio"><?= e($person['biography']) ?></p></div>
          </div></article>
          <?php endforeach; ?>
        </div>
        <div class="text-center mt-4"><a class="btn btn-primary" href="quiz.php">Descobrir minha afinidade</a></div>
      </div>
    </section>
    <?php endif; ?>
    <section class="how-section py-5" id="como-funciona">
      <div class="container py-3">
        <div class="text-center mb-5"><p class="eyebrow">Simples assim</p><h2>Uma descoberta em três passos</h2></div>
        <div class="row g-4">
          <article class="col-md-4"><div class="step-card"><span class="step-number">01</span><h3>Responda</h3><p>Conte um pouco sobre o que importa para você e como gosta de explorar o mundo.</p></div></article>
          <article class="col-md-4"><div class="step-card"><span class="step-number">02</span><h3>Descubra</h3><p>Suas respostas revelam afinidades com mulheres que transformaram a história.</p></div></article>
          <article class="col-md-4"><div class="step-card"><span class="step-number">03</span><h3>Inspire-se</h3><p>Conheça uma trajetória marcante e leve uma nova história com você.</p></div></article>
        </div>
        <div class="project-note mt-5"><strong>Por que este projeto existe?</strong><p class="mb-0">Para celebrar mulheres que abriram caminhos na ciência, tecnologia, arte, educação, política e em tantos outros campos — e aproximar suas histórias de novas gerações.</p></div>
      </div>
    </section>
  </main>
  <footer class="container py-4 d-flex flex-wrap justify-content-between gap-2"><span><?= e($app['name']) ?></span><span>Histórias inspiradoras merecem ser conhecidas.</span></footer>
</body>
</html>
