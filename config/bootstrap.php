<?php
declare(strict_types=1);

/** Carrega variáveis locais sem dependência adicional e define padrões do PHP. */
$projectRoot = dirname(__DIR__);
$envFile = $projectRoot . '/.env';
if (is_file($envFile) && is_readable($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$name, $value] = explode('=', $line, 2);
        $name = trim($name);
        $value = trim(trim($value), "\"'");
        if ($name !== '' && getenv($name) === false) {
            putenv($name . '=' . $value);
            $_ENV[$name] = $value;
        }
    }
}

$app = require __DIR__ . '/app.php';
date_default_timezone_set($app['timezone']);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
    ]);
    session_start();
}

/** Escapa conteúdo dinâmico antes de inseri-lo no HTML. */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Gera e valida token contra requisições cross-site em operações POST. */
function csrf_token(): string
{
    return $_SESSION['_csrf'] ??= bin2hex(random_bytes(32));
}

function verify_csrf(): void
{
    $sent = $_POST['_csrf'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(400);
        exit('Solicitação inválida. Atualize a página e tente novamente.');
    }
}

function redirect(string $path): never
{
    header('Location: ' . $path, true, 303);
    exit;
}

/** Exibe fontes como links HTTP(S) seguros, mantendo o texto escapado. */
function references_html(?string $references): string
{
    if ($references === null || $references === '') {
        return '';
    }
    $lines = preg_split('/\R/', $references) ?: [];
    $html = [];
    foreach ($lines as $line) {
        $line = trim($line);
        if (preg_match('~^https?://\S+$~i', $line) && filter_var($line, FILTER_VALIDATE_URL)) {
            $escaped = e($line);
            $html[] = '<a href="' . $escaped . '" target="_blank" rel="noopener noreferrer">' . $escaped . '</a>';
        } else {
            $html[] = e($line);
        }
    }
    return implode('<br>', $html);
}
