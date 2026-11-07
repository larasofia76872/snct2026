<?php
declare(strict_types=1);
require __DIR__ . '/config/bootstrap.php';
require __DIR__ . '/config/database.php';
$db = database();
$questions = $db->query('SELECT id, prompt FROM questions WHERE published = 1 ORDER BY display_order, id')->fetch_all(MYSQLI_ASSOC);
foreach ($questions as &$question) {
    $stmt = $db->prepare('SELECT id, label FROM answer_options WHERE question_id = ? ORDER BY display_order, id');
    $stmt->bind_param('i', $question['id']);
    $stmt->execute();
    $question['options'] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
unset($question);
$questions = array_values(array_filter($questions, static fn(array $q): bool => count($q['options']) >= 2));
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (!$questions) {
        $error = 'O quiz ainda não está disponível.';
    } else {
        $submitted = $_POST['answers'] ?? [];
        $valid = is_array($submitted) && count($submitted) === count($questions);
        $answers = [];
        foreach ($questions as $question) {
            $value = $submitted[$question['id']] ?? null;
            $allowed = array_map(static fn(array $o): int => (int) $o['id'], $question['options']);
            if (!is_scalar($value) || !in_array((int) $value, $allowed, true)) {
                $valid = false;
                break;
            }
            $answers[(int) $question['id']] = (int) $value;
        }
        if (!$valid) {
            $error = 'Responda a todas as perguntas para continuar.';
        } else {
            try {
                $db->begin_transaction();
                $token = bin2hex(random_bytes(32));
                $stmt = $db->prepare('INSERT INTO quiz_sessions (session_token, completed_at) VALUES (?, NOW())');
                $stmt->bind_param('s', $token);
                $stmt->execute();
                $sessionId = $db->insert_id;
                $answerInsert = $db->prepare('INSERT INTO quiz_answers (quiz_session_id, question_id, option_id) VALUES (?, ?, ?)');
                foreach ($answers as $questionId => $optionId) {
                    $answerInsert->bind_param('iii', $sessionId, $questionId, $optionId);
                    $answerInsert->execute();
                }
                // Soma os pesos das características escolhidas e das personalidades publicadas.
                $scoreQuery = $db->prepare('SELECT p.id, SUM(ot.weight * pt.weight) AS score FROM personalities p JOIN personality_traits pt ON pt.personality_id = p.id JOIN answer_option_traits ot ON ot.trait_id = pt.trait_id JOIN quiz_answers qa ON qa.option_id = ot.option_id WHERE p.published = 1 AND qa.quiz_session_id = ? GROUP BY p.id ORDER BY score DESC, p.name ASC LIMIT 1');
                $scoreQuery->bind_param('i', $sessionId);
                $scoreQuery->execute();
                $scores = $scoreQuery->get_result()->fetch_assoc();
                if (!$scores) {
                    throw new RuntimeException('Não há personalidades publicadas com características compatíveis.');
                }
                $personalityId = (int) $scores['id'];
                $score = (float) $scores['score'];
                $result = $db->prepare('INSERT INTO quiz_results (quiz_session_id, personality_id, score) VALUES (?, ?, ?)');
                $result->bind_param('iid', $sessionId, $personalityId, $score);
                $result->execute();
                $db->commit();
                $_SESSION['quiz_result_token'] = $token;
                redirect('resultado.php');
            } catch (Throwable $exception) {
                $db->rollback();
                $error = 'Não foi possível calcular o resultado. Confira se há personalidades e características cadastradas.';
            }
        }
    }
}
?><!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Quiz — Mulheres que Inspiram</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="assets/css/app.css" rel="stylesheet"></head><body><header class="site-header"><nav class="navbar container py-3"><a class="navbar-brand" href="index.php">✳ Mulheres que Inspiram</a><a href="index.php" class="btn btn-outline-dark">Início</a></nav></header><main class="container py-5"><div class="quiz-heading"><p class="eyebrow">Sua jornada começa aqui</p><h1 class="display-5">O que mais combina com você?</h1><p class="text-secondary">Escolha uma resposta em cada pergunta. Não há respostas certas ou erradas.</p></div><?php if ($error): ?><div class="alert alert-warning"><?= e($error) ?></div><?php endif; ?><?php if (!$questions): ?><div class="project-note"><strong>Estamos preparando o quiz.</strong><p>As perguntas ainda não foram publicadas. Volte em breve!</p></div><?php else: ?><form method="post" class="quiz-form"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><?php foreach ($questions as $index => $question): ?><fieldset class="question-card"><legend><span class="question-index"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span><?= e($question['prompt']) ?></legend><?php foreach ($question['options'] as $option): ?><label class="answer-option"><input type="radio" name="answers[<?= (int) $question['id'] ?>]" value="<?= (int) $option['id'] ?>" required><span><?= e($option['label']) ?></span></label><?php endforeach; ?></fieldset><?php endforeach; ?><button class="btn btn-primary btn-lg mt-3">Ver meu resultado <span aria-hidden="true">→</span></button></form><?php endif; ?></main><footer class="container py-4">Suas respostas são usadas para calcular o resultado deste quiz.</footer></body></html>
