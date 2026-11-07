<?php
declare(strict_types=1);
require __DIR__ . '/config/bootstrap.php';
require __DIR__ . '/config/database.php';
$token = $_GET['id'] ?? ($_SESSION['quiz_result_token'] ?? '');
if (!is_string($token) || !preg_match('/^[a-f0-9]{64}$/', $token)) {
    redirect('quiz.php');
}
$stmt = database()->prepare('SELECT p.name, p.image_path, p.field_of_work, p.birth_date, p.death_date, p.biography, p.achievements, p.curiosities, p.references_text, p.inspirational_message FROM quiz_sessions s JOIN quiz_results r ON r.quiz_session_id = s.id JOIN personalities p ON p.id = r.personality_id WHERE s.session_token = ? AND p.published = 1 LIMIT 1');
$stmt->bind_param('s', $token);
$stmt->execute();
$personality = $stmt->get_result()->fetch_assoc();
if (!$personality) {
    redirect('quiz.php');
}
$stmt = database()->prepare('SELECT DISTINCT t.name FROM quiz_sessions s JOIN quiz_answers qa ON qa.quiz_session_id = s.id JOIN answer_option_traits ot ON ot.option_id = qa.option_id JOIN traits t ON t.id = ot.trait_id JOIN personality_traits pt ON pt.trait_id = t.id JOIN quiz_results r ON r.quiz_session_id = s.id AND r.personality_id = pt.personality_id WHERE s.session_token = ? ORDER BY t.name');
$stmt->bind_param('s', $token);
$stmt->execute();
$sharedTraits = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?><!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="referrer" content="no-referrer"><title>Seu resultado — Mulheres que Inspiram</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="assets/css/app.css" rel="stylesheet"></head><body><header class="site-header"><nav class="navbar container py-3"><a class="navbar-brand" href="index.php">✳ Mulheres que Inspiram</a></nav></header><main class="container py-5"><p class="eyebrow">Sua mulher inspiradora é</p><div class="result-card row g-0 align-items-stretch"><?php if ($personality['image_path']): ?><div class="col-md-5"><img class="result-image" src="<?= e($personality['image_path']) ?>" alt="Imagem representativa de <?= e($personality['name']) ?>"></div><?php endif; ?><div class="col p-4 p-lg-5"><h1><?= e($personality['name']) ?></h1><p class="result-field"><?= e($personality['field_of_work']) ?></p><?php if ($personality['birth_date']): ?><p class="small text-secondary"><?= e(date('Y', strtotime($personality['birth_date']))) ?><?= $personality['death_date'] ? '–' . e(date('Y', strtotime($personality['death_date']))) : '' ?></p><?php endif; ?><h2 class="h5 mt-4">Uma história para conhecer</h2><p><?= nl2br(e($personality['biography'])) ?></p><?php if ($personality['achievements']): ?><h2 class="h5 mt-4">Contribuições</h2><p><?= nl2br(e($personality['achievements'])) ?></p><?php endif; ?><?php if ($sharedTraits): ?><h2 class="h5 mt-4">Características que vocês compartilham</h2><div class="d-flex flex-wrap gap-2"><?php foreach ($sharedTraits as $trait): ?><span class="trait-pill"><?= e($trait['name']) ?></span><?php endforeach; ?></div><?php endif; ?><?php if ($personality['curiosities']): ?><h2 class="h5 mt-4">Curiosidades</h2><p><?= nl2br(e($personality['curiosities'])) ?></p><?php endif; ?><?php if ($personality['references_text']): ?><h2 class="h5 mt-4">Fontes e refer?ncias</h2><p><?= references_html($personality['references_text']) ?></p><?php endif; ?><?php if ($personality['inspirational_message']): ?><blockquote class="inspiration mt-4"><?= e($personality['inspirational_message']) ?></blockquote><?php endif; ?><form method="post" action="novo-quiz.php" class="mt-4"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><button class="btn btn-primary">Fazer o quiz novamente</button></form><button type="button" class="btn btn-outline-dark mt-2" id="share-result" data-share-url="resultado.php?id=<?= e($token) ?>">Compartilhar resultado</button><span id="share-status" class="small text-secondary ms-2" aria-live="polite"></span></div></div><p class="small text-secondary mt-4">Conheça as fontes históricas desta personalidade consultando referências confiáveis sobre sua trajetória.</p></main><script>
const shareButton = document.getElementById('share-result');
shareButton.addEventListener('click', async () => {
  const shareUrl = new URL(shareButton.dataset.shareUrl, window.location.href).href;
  const shareData = {title: document.title, text: 'Conheci uma mulher inspiradora da hist?ria. Veja meu resultado:', url: shareUrl};
  const status = document.getElementById('share-status');
  try {
    if (navigator.share) await navigator.share(shareData);
    else if (navigator.clipboard) { await navigator.clipboard.writeText(shareUrl); status.textContent = 'Link copiado.'; }
    else { const field = document.createElement('textarea'); field.value = shareUrl; document.body.append(field); field.select(); document.execCommand('copy'); field.remove(); status.textContent = 'Link copiado.'; }
  } catch (error) {
    if (error.name !== 'AbortError') status.textContent = 'N?o foi poss?vel compartilhar neste navegador.';
  }
});
</script></body></html>
