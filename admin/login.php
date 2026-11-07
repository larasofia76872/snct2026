<?php
declare(strict_types=1);
require dirname(__DIR__) . '/config/bootstrap.php';
require dirname(__DIR__) . '/config/database.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = filter_var(trim((string) ($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);
    $password = (string) ($_POST['password'] ?? '');
    if ($email) {
        $stmt = database()->prepare('SELECT id, name, password_hash FROM admin_users WHERE email = ? AND active = 1 LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();
        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int) $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            redirect('index.php');
        }
    }
    $error = 'E-mail ou senha inválidos.';
}
?><!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Entrar na administração</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../assets/css/app.css" rel="stylesheet"></head><body class="admin-page"><main class="container py-5"><div class="form-card mx-auto"><a href="../index.php" class="text-decoration-none">← Voltar ao site</a><p class="eyebrow mt-4">Área administrativa</p><h1 class="h2">Entrar</h1><p class="text-secondary">Acesse com sua conta administrativa.</p><?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><label class="form-label" for="email">E-mail</label><input class="form-control mb-3" id="email" name="email" type="email" autocomplete="username" required><label class="form-label" for="password">Senha</label><input class="form-control mb-4" id="password" name="password" type="password" autocomplete="current-password" required><button class="btn btn-primary w-100">Entrar</button></form></div></main></body></html>
