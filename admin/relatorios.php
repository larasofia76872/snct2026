<?php
declare(strict_types=1);
require dirname(__DIR__) . '/config/bootstrap.php';
require dirname(__DIR__) . '/config/database.php';
require __DIR__ . '/../config/admin.php';
require_admin();
$db = database();
$dateFrom = (new DateTimeImmutable('-30 days'))->format('Y-m-d');
$dateTo = (new DateTimeImmutable('today'))->format('Y-m-d');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $dateFrom = (string) ($_POST['date_from'] ?? '');
    $dateTo = (string) ($_POST['date_to'] ?? '');
    $fromDate = DateTimeImmutable::createFromFormat('!Y-m-d', $dateFrom);
    $toDate = DateTimeImmutable::createFromFormat('!Y-m-d', $dateTo);
    if (!$fromDate || !$toDate || $fromDate->format('Y-m-d') !== $dateFrom || $toDate->format('Y-m-d') !== $dateTo || $fromDate > $toDate) {
        $error = 'Informe um intervalo de datas válido.';
    } elseif (($_POST['action'] ?? '') === 'export') {
        $stmt = $db->prepare('SELECT s.completed_at, p.name AS personality, r.score FROM quiz_sessions s JOIN quiz_results r ON r.quiz_session_id=s.id JOIN personalities p ON p.id=r.personality_id WHERE s.completed_at >= ? AND s.completed_at < DATE_ADD(?, INTERVAL 1 DAY) ORDER BY s.completed_at DESC');
        $stmt->bind_param('ss', $dateFrom, $dateTo);
        $stmt->execute();
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="relatorio-quizzes-' . $dateFrom . '-a-' . $dateTo . '.csv"');
        $output = fopen('php://output', 'wb');
        fwrite($output, "\xEF\xBB\xBF");
        fputcsv($output, ['Data de conclusão', 'Personalidade apresentada', 'Pontuação'], ';');
        foreach ($stmt->get_result() as $row) {
            fputcsv($output, [$row['completed_at'], $row['personality'], $row['score']], ';');
        }
        fclose($output);
        exit;
    }
}

$total = (int) $db->query('SELECT COUNT(*) AS total FROM quiz_results')->fetch_assoc()['total'];
$daily = $db->query('SELECT DATE(completed_at) AS day, COUNT(*) AS total FROM quiz_sessions WHERE completed_at >= DATE_SUB(CURDATE(), INTERVAL 29 DAY) GROUP BY DATE(completed_at) ORDER BY day DESC')->fetch_all(MYSQLI_ASSOC);
$popular = $db->query('SELECT p.name, COUNT(*) AS total FROM quiz_results r JOIN personalities p ON p.id=r.personality_id GROUP BY p.id ORDER BY total DESC,p.name')->fetch_all(MYSQLI_ASSOC);
$rangeStmt = $db->prepare('SELECT COUNT(*) AS total FROM quiz_sessions WHERE completed_at >= ? AND completed_at < DATE_ADD(?, INTERVAL 1 DAY)');
$rangeStmt->bind_param('ss', $dateFrom, $dateTo);
$rangeStmt->execute();
$rangeTotal = (int) $rangeStmt->get_result()->fetch_assoc()['total'];
?><!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Relatórios — Mulheres que Inspiram</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../assets/css/app.css" rel="stylesheet"></head><body class="admin-page"><header class="site-header"><nav class="navbar container py-3"><a class="navbar-brand" href="../index.php">✳ Mulheres que Inspiram</a><a class="btn btn-outline-dark btn-sm" href="index.php">Voltar ao painel</a></nav></header><main class="container py-5"><p class="eyebrow">Participação e resultados</p><h1 class="h2 mb-4">Relatórios de quizzes</h1><?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?><div class="row g-3 mb-4"><div class="col-md-4"><div class="stat-card"><span>Quizzes concluídos</span><strong><?= $total ?></strong></div></div><div class="col-md-8"><div class="stat-card"><span>Concluídos no período selecionado</span><strong><?= $rangeTotal ?></strong></div></div></div><section class="form-card"><h2 class="h5">Exportar resultados</h2><p class="text-secondary">Baixe um CSV com a data de conclusão, a personalidade apresentada e a pontuação.</p><form method="post" class="row g-3 align-items-end"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="export"><div class="col-sm-4"><label class="form-label" for="date_from">De</label><input class="form-control" id="date_from" type="date" name="date_from" value="<?= e($dateFrom) ?>" required></div><div class="col-sm-4"><label class="form-label" for="date_to">Até</label><input class="form-control" id="date_to" type="date" name="date_to" value="<?= e($dateTo) ?>" required></div><div class="col-sm-4"><button class="btn btn-primary">Baixar CSV</button></div></form></section><div class="row g-4 mt-1"><section class="col-lg-6"><div class="form-card h-100"><h2 class="h5">Resultados por personalidade</h2><?php if ($popular): ?><div class="table-responsive"><table class="table"><thead><tr><th>Personalidade</th><th>Resultados</th></tr></thead><tbody><?php foreach ($popular as $row): ?><tr><td><?= e($row['name']) ?></td><td><?= (int) $row['total'] ?></td></tr><?php endforeach; ?></tbody></table></div><?php else: ?><p class="text-secondary mb-0">Ainda não há resultados registrados.</p><?php endif; ?></div></section><section class="col-lg-6"><div class="form-card h-100"><h2 class="h5">Quizzes por dia (últimos 30 dias)</h2><?php if ($daily): ?><div class="table-responsive"><table class="table"><thead><tr><th>Dia</th><th>Concluídos</th></tr></thead><tbody><?php foreach ($daily as $row): ?><tr><td><?= e($row['day']) ?></td><td><?= (int) $row['total'] ?></td></tr><?php endforeach; ?></tbody></table></div><?php else: ?><p class="text-secondary mb-0">Ainda não há quizzes concluídos neste período.</p><?php endif; ?></div></section></div></main></body></html>
