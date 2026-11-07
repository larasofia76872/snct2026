<?php
declare(strict_types=1);
require __DIR__ . '/config/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}
verify_csrf();
unset($_SESSION['quiz_result_token']);
redirect('quiz.php');
