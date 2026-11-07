<?php
declare(strict_types=1);
require dirname(__DIR__) . '/config/bootstrap.php';
require dirname(__DIR__) . '/config/database.php';

// O primeiro administrador só pode ser criado por CLI, para não expor cadastro público.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
if ($argc !== 3 && $argc !== 4) {
    fwrite(STDERR, "Uso: php admin/setup.php \"Nome\" email [senha]; sem senha, ela é lida da entrada padrão.\n");
    exit(1);
}
$name = trim($argv[1]);
$email = filter_var($argv[2], FILTER_VALIDATE_EMAIL);
$password = $argc === 4 ? $argv[3] : trim(stream_get_contents(STDIN));
if ($name === '' || !$email || strlen($password) < 12) {
    fwrite(STDERR, "Informe nome, e-mail válido e senha com pelo menos 12 caracteres.\n");
    exit(1);
}
$db = database();
$check = $db->prepare('SELECT id FROM admin_users WHERE email = ?');
$check->bind_param('s', $email);
$check->execute();
if ($check->get_result()->fetch_assoc()) {
    fwrite(STDERR, "Já existe um administrador com este e-mail.\n");
    exit(1);
}
$hash = password_hash($password, PASSWORD_DEFAULT);
$insert = $db->prepare('INSERT INTO admin_users (name, email, password_hash) VALUES (?, ?, ?)');
$insert->bind_param('sss', $name, $email, $hash);
$insert->execute();
fwrite(STDOUT, "Administrador criado.\n");
