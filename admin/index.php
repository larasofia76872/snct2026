<?php
declare(strict_types=1);
require dirname(__DIR__) . '/config/bootstrap.php';
require dirname(__DIR__) . '/config/database.php';
require __DIR__ . '/../config/admin.php';
require_admin();
$db = database();
$page = $_GET['page'] ?? 'dashboard';
$allowedPages = ['dashboard', 'personalidades', 'caracteristicas', 'perguntas', 'usuarios'];
if (!in_array($page, $allowedPages, true)) $page = 'dashboard';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = (string) ($_POST['action'] ?? '');
    try {
        $db->begin_transaction();
        if ($action === 'user_save') {
            $id = (int) ($_POST['id'] ?? 0);
            $name = trim((string) ($_POST['name'] ?? ''));
            $email = filter_var(trim((string) ($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);
            $password = (string) ($_POST['password'] ?? '');
            if ($name === '' || !$email) throw new InvalidArgumentException('Informe um nome e e-mail vÃ¡lidos.');
            if ($password !== '' && strlen($password) < 12) throw new InvalidArgumentException('A senha precisa ter pelo menos 12 caracteres.');
            if ($id && $password !== '') {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $db->prepare('UPDATE admin_users SET name=?,email=?,password_hash=? WHERE id=?'); $stmt->bind_param('sssi', $name, $email, $hash, $id);
            } elseif ($id) {
                $stmt = $db->prepare('UPDATE admin_users SET name=?,email=? WHERE id=?'); $stmt->bind_param('ssi', $name, $email, $id);
            } else {
                if ($password === '') throw new InvalidArgumentException('Defina uma senha com pelo menos 12 caracteres.');
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $db->prepare('INSERT INTO admin_users (name,email,password_hash) VALUES (?,?,?)'); $stmt->bind_param('sss', $name, $email, $hash);
            }
            $stmt->execute(); $page = 'usuarios'; $success = 'Conta administrativa salva.';
        } elseif ($action === 'user_toggle') {
            $id = (int) ($_POST['id'] ?? 0);
            if ($id === (int) $_SESSION['admin_id']) throw new InvalidArgumentException('NÃ£o Ã© possÃ­vel desativar a prÃ³pria conta.');
            $stmt = $db->prepare('UPDATE admin_users SET active = 1 - active WHERE id = ?'); $stmt->bind_param('i', $id); $stmt->execute();
            $page = 'usuarios'; $success = 'Acesso atualizado.';
        } elseif ($action === 'trait_save') {
            $id = (int) ($_POST['id'] ?? 0);
            $name = trim((string) ($_POST['name'] ?? ''));
            $description = trim((string) ($_POST['description'] ?? ''));
            if ($name === '' || strlen($name) > 400) throw new InvalidArgumentException('Informe o nome da característica (atÃ© 100 caracteres).');
            if ($id) {
                $stmt = $db->prepare('UPDATE traits SET name = ?, description = ? WHERE id = ?');
                $stmt->bind_param('ssi', $name, $description, $id);
            } else {
                $stmt = $db->prepare('INSERT INTO traits (name, description) VALUES (?, ?)');
                $stmt->bind_param('ss', $name, $description);
            }
            $stmt->execute(); $page = 'caracteristicas'; $success = 'Característica salva.';
        } elseif ($action === 'trait_delete') {
            $id = (int) ($_POST['id'] ?? 0);
            $stmt = $db->prepare('DELETE FROM traits WHERE id = ?'); $stmt->bind_param('i', $id); $stmt->execute();
            $page = 'caracteristicas'; $success = 'Característica excluída.';
        } elseif ($action === 'personality_save') {
            $id = (int) ($_POST['id'] ?? 0);
            $name = trim((string) ($_POST['name'] ?? ''));
            $field = trim((string) ($_POST['field_of_work'] ?? ''));
            $birth = trim((string) ($_POST['birth_date'] ?? '')) ?: null;
            $death = trim((string) ($_POST['death_date'] ?? '')) ?: null;
            $image = trim((string) ($_POST['image_path'] ?? '')) ?: null;
            $bio = trim((string) ($_POST['biography'] ?? ''));
            $achievements = trim((string) ($_POST['achievements'] ?? ''));
            $curiosities = trim((string) ($_POST['curiosities'] ?? ''));
            $references = trim((string) ($_POST['references_text'] ?? '')); 
            $message = trim((string) ($_POST['inspirational_message'] ?? ''));
            $published = isset($_POST['published']) ? 1 : 0;
            $adminId = (int) $_SESSION['admin_id'];
            if ($name === '' || $field === '' || $bio === '') throw new InvalidArgumentException('Nome, Ã¡rea de atuaÃ§Ã£o e biografia sÃ£o obrigatÃ³rios.');
            if ($id) {
                $stmt = $db->prepare('UPDATE personalities SET name=?, image_path=?, field_of_work=?, birth_date=NULLIF(?, \'\'), death_date=NULLIF(?, \'\'), biography=?, achievements=?, curiosities=?, references_text=?, inspirational_message=?, published=?, updated_by=? WHERE id=?');
                $stmt->bind_param('ssssssssssiii', $name, $image, $field, $birth, $death, $bio, $achievements, $curiosities, $references, $message, $published, $adminId, $id);
                $personalityId = $id;
            } else {
                $stmt = $db->prepare('INSERT INTO personalities (name,image_path,field_of_work,birth_date,death_date,biography,achievements,curiosities,references_text,inspirational_message,published,created_by,updated_by) VALUES (?,?,?,NULLIF(?, \'\'),NULLIF(?, \'\'),?,?,?,?,?,?,?,?)');
                $stmt->bind_param('ssssssssssiii', $name, $image, $field, $birth, $death, $bio, $achievements, $curiosities, $references, $message, $published, $adminId, $adminId);
                $personalityId = null;
            }
            $stmt->execute(); if (!$id) $personalityId = $db->insert_id;
            $delete = $db->prepare('DELETE FROM personality_traits WHERE personality_id = ?'); $delete->bind_param('i', $personalityId); $delete->execute();
            $link = $db->prepare('INSERT INTO personality_traits (personality_id, trait_id, weight) VALUES (?, ?, 1)');
            foreach (array_unique(array_filter(array_map('intval', (array) ($_POST['traits'] ?? [])))) as $traitId) { $link->bind_param('ii', $personalityId, $traitId); $link->execute(); }
            $page = 'personalidades'; $success = 'Personalidade salva.';
        } elseif ($action === 'personality_delete') {
            $id = (int) ($_POST['id'] ?? 0); $stmt = $db->prepare('DELETE FROM personalities WHERE id = ?'); $stmt->bind_param('i', $id); $stmt->execute();
            $page = 'personalidades'; $success = 'Personalidade excluÃ­da.';
        } elseif ($action === 'question_save') {
            $id = (int) ($_POST['id'] ?? 0); $prompt = trim((string) ($_POST['prompt'] ?? ''));
            $order = max(0, (int) ($_POST['display_order'] ?? 0)); $published = isset($_POST['published']) ? 1 : 0; $adminId = (int) $_SESSION['admin_id'];
            $labels = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) ($_POST['options'] ?? '')) ?: []), static fn(string $v): bool => $v !== ''));
            $mappingLines = preg_split('/\R/', (string) ($_POST['option_traits'] ?? '')) ?: [];
            if ($prompt === '' || count($labels) < 2) throw new InvalidArgumentException('A pergunta precisa de enunciado e pelo menos duas alternativas (uma por linha).');
            if ($id) {
                $stmt = $db->prepare('UPDATE questions SET prompt=?,display_order=?,published=?,updated_by=? WHERE id=?'); $stmt->bind_param('siiii', $prompt, $order, $published, $adminId, $id); $stmt->execute(); $questionId = $id;
                $del = $db->prepare('DELETE FROM answer_options WHERE question_id=?'); $del->bind_param('i', $id); $del->execute();
            } else {
                $stmt = $db->prepare('INSERT INTO questions (prompt,display_order,published,created_by,updated_by) VALUES (?,?,?,?,?)'); $stmt->bind_param('siiii', $prompt, $order, $published, $adminId, $adminId); $stmt->execute(); $questionId = $db->insert_id;
            }
            $optionInsert = $db->prepare('INSERT INTO answer_options (question_id,label,display_order) VALUES (?,?,?)');
            $traitInsert = $db->prepare('INSERT IGNORE INTO answer_option_traits (option_id,trait_id,weight) VALUES (?,?,1)');
            foreach ($labels as $index => $label) {
                $optionOrder = $index + 1; $optionInsert->bind_param('isi', $questionId, $label, $optionOrder); $optionInsert->execute(); $optionId = $db->insert_id;
                $traitIds = preg_split('/[,;\s]+/', trim((string) ($mappingLines[$index] ?? '')), -1, PREG_SPLIT_NO_EMPTY) ?: [];
                foreach (array_unique(array_filter(array_map('intval', $traitIds))) as $traitId) { $traitInsert->bind_param('ii', $optionId, $traitId); $traitInsert->execute(); }
            }
            $page = 'perguntas'; $success = 'Pergunta e alternativas salvas.';
        } elseif ($action === 'question_delete') {
            $id = (int) ($_POST['id'] ?? 0); $stmt = $db->prepare('DELETE FROM questions WHERE id=?'); $stmt->bind_param('i', $id); $stmt->execute(); $page = 'perguntas'; $success = 'Pergunta excluÃ­da.';
        }
        $db->commit();
    } catch (Throwable $exception) {
        $db->rollback();
        $error = $exception instanceof InvalidArgumentException ? $exception->getMessage() : 'NÃ£o foi possÃ­vel salvar. Verifique valores duplicados e se registros relacionados permitem esta alteraÃ§Ã£o.';
    }
}

$editId = max(0, (int) ($_GET['edit'] ?? 0));
$edit = null;
if ($page === 'personalidades' && $editId) {
    $stmt = $db->prepare('SELECT * FROM personalities WHERE id=?'); $stmt->bind_param('i', $editId); $stmt->execute(); $edit = $stmt->get_result()->fetch_assoc();
    if ($edit) { $stmt = $db->prepare('SELECT trait_id FROM personality_traits WHERE personality_id=?'); $stmt->bind_param('i', $editId); $stmt->execute(); $edit['traits'] = array_column($stmt->get_result()->fetch_all(MYSQLI_ASSOC), 'trait_id'); }
}
if ($page === 'caracteristicas' && $editId) { $stmt = $db->prepare('SELECT * FROM traits WHERE id=?'); $stmt->bind_param('i', $editId); $stmt->execute(); $edit = $stmt->get_result()->fetch_assoc(); }
if ($page === 'usuarios' && $editId) { $stmt = $db->prepare('SELECT id,name,email,active FROM admin_users WHERE id=?'); $stmt->bind_param('i', $editId); $stmt->execute(); $edit = $stmt->get_result()->fetch_assoc(); }
if ($page === 'perguntas' && $editId) {
    $stmt = $db->prepare('SELECT * FROM questions WHERE id=?'); $stmt->bind_param('i', $editId); $stmt->execute(); $edit = $stmt->get_result()->fetch_assoc();
    if ($edit) {
        $stmt = $db->prepare('SELECT ao.label, GROUP_CONCAT(aot.trait_id ORDER BY aot.trait_id) AS trait_ids FROM answer_options ao LEFT JOIN answer_option_traits aot ON aot.option_id=ao.id WHERE ao.question_id=? GROUP BY ao.id ORDER BY ao.display_order'); $stmt->bind_param('i', $editId); $stmt->execute(); $opts = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $edit['options'] = implode("\n", array_column($opts, 'label')); $edit['option_traits'] = implode("\n", array_column($opts, 'trait_ids'));
    }
}
$traits = $db->query('SELECT id,name,description FROM traits ORDER BY name')->fetch_all(MYSQLI_ASSOC);
$counts = ['personalidades' => (int) $db->query('SELECT COUNT(*) n FROM personalities')->fetch_assoc()['n'], 'perguntas' => (int) $db->query('SELECT COUNT(*) n FROM questions')->fetch_assoc()['n'], 'caracteristicas' => count($traits), 'quizzes' => (int) $db->query('SELECT COUNT(*) n FROM quiz_sessions WHERE completed_at IS NOT NULL')->fetch_assoc()['n']];
$popular = $db->query('SELECT p.name, COUNT(*) total FROM quiz_results r JOIN personalities p ON p.id=r.personality_id GROUP BY p.id ORDER BY total DESC,p.name LIMIT 5')->fetch_all(MYSQLI_ASSOC);
$list = match ($page) {
    'personalidades' => $db->query('SELECT id,name,field_of_work,published FROM personalities ORDER BY name')->fetch_all(MYSQLI_ASSOC),
    'caracteristicas' => $traits,
    'perguntas' => $db->query('SELECT id,prompt,display_order,published FROM questions ORDER BY display_order,id')->fetch_all(MYSQLI_ASSOC),
    'usuarios' => $db->query('SELECT id,name,email,active FROM admin_users ORDER BY name')->fetch_all(MYSQLI_ASSOC),
    default => [],
};
?><!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Administração  Mulheres que Inspiram</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../assets/css/app.css" rel="stylesheet"></head><body class="admin-page"><header class="site-header"><nav class="navbar container py-3"><a class="navbar-brand" href="../index.php"> Mulheres que Inspiram</a><span class="ms-auto me-3 text-secondary">Olá¡, <?= e($_SESSION['admin_name'] ?? 'administrador') ?></span><form method="post" action="logout.php"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><button class="btn btn-outline-dark btn-sm">Sair</button></form></nav></header><div class="container py-4"><div class="admin-layout"><aside class="admin-sidebar"><p class="eyebrow">Painel</p><a class="admin-link <?= $page === 'dashboard' ? 'active' : '' ?>" href="index.php">Visão geral</a><a class="admin-link <?= $page === 'personalidades' ? 'active' : '' ?>" href="index.php?page=personalidades">Personalidades</a><a class="admin-link <?= $page === 'perguntas' ? 'active' : '' ?>" href="index.php?page=perguntas">Perguntas</a><a class="admin-link <?= $page === 'caracteristicas' ? 'active' : '' ?>" href="index.php?page=caracteristicas">Caracterí­sticas</a><a class="admin-link <?= $page === 'usuarios' ? 'active' : '' ?>" href="index.php?page=usuarios">Administradores</a><a class="admin-link" href="relatorios.php">Relatórios</a></aside><main class="admin-content"><?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?><?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?><?php if ($page === 'dashboard'): ?><p class="eyebrow">Resumo da plataforma</p><h1 class="h2 mb-4">Visão geral</h1><div class="row g-3"><?php foreach (['personalidades'=>'Personalidades','perguntas'=>'Perguntas','caracteristicas'=>'Caracterí­sticas','quizzes'=>'Quizzes concluí­dos'] as $key=>$label): ?><div class="col-6 col-xl-3"><div class="stat-card"><span><?= e($label) ?></span><strong><?= $counts[$key] ?></strong></div></div><?php endforeach; ?></div><div class="project-note mt-4"><strong>Próximo passo</strong><p>Cadastre características, relacione-as as personalidades e as alternativas, depois publique perguntas para ativar o quiz.</p></div><?php else: ?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4"><div><p class="eyebrow mb-1">Gerenciamento</p><h1 class="h2 mb-0"><?= ['personalidades'=>'Personalidades','caracteristicas'=>'Características','perguntas'=>'Perguntas','usuarios'=>'Administradores'][$page] ?></h1></div><?php if (!$edit): ?><a href="index.php?page=<?= e($page) ?>&edit=novo" class="btn btn-primary">Adicionar</a><?php endif; ?></div>
<?php if ($page === 'usuarios' && ($edit || isset($_GET['edit']))): ?><form method="post" class="form-card mb-4"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="user_save"><input type="hidden" name="id" value="<?= (int) ($edit['id'] ?? 0) ?>"><h2 class="h5"><?= $edit ? 'Editar administrador' : 'Novo administrador' ?></h2><div class="row g-3"><div class="col-md-5"><label class="form-label">Nome</label><input class="form-control" name="name" required value="<?= e($edit['name'] ?? '') ?>"></div><div class="col-md-4"><label class="form-label">E-mail</label><input class="form-control" type="email" name="email" required value="<?= e($edit['email'] ?? '') ?>"></div><div class="col-md-3"><label class="form-label">Senha (mínimo 12 caracteres; deixe vazia para manter)</label><input class="form-control" type="password" name="password" <?= $edit ? '' : 'required' ?> minlength="12" autocomplete="new-password"></div></div><button class="btn btn-primary mt-3">Salvar conta</button></form><?php elseif ($page === 'caracteristicas'): ?><form method="post" class="form-card mb-4"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="trait_save"><input type="hidden" name="id" value="<?= (int) ($edit['id'] ?? 0) ?>"><h2 class="h5"><?= $edit ? 'Editar caracterí­stica' : 'Nova caracterí­stica' ?></h2><div class="row g-3"><div class="col-md-5"><label class="form-label">Nome</label><input class="form-control" name="name" maxlength="100" required value="<?= e($edit['name'] ?? '') ?>"></div><div class="col-md-7"><label class="form-label">Descrição</label><input class="form-control" name="description" maxlength="500" value="<?= e($edit['description'] ?? '') ?>"></div></div><button class="btn btn-primary mt-3">Salvar</button></form><?php elseif ($page === 'personalidades' && ($edit || isset($_GET['edit']))): ?><form method="post" class="form-card mb-4"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="personality_save"><input type="hidden" name="id" value="<?= (int) ($edit['id'] ?? 0) ?>"><h2 class="h5 mb-3"><?= $edit ? 'Editar personalidade' : 'Nova personalidade' ?></h2><div class="row g-3"><div class="col-md-7"><label class="form-label">Nome completo</label><input class="form-control" name="name" required value="<?= e($edit['name'] ?? '') ?>"></div><div class="col-md-5"><label class="form-label">Área de atuação</label><input class="form-control" name="field_of_work" required value="<?= e($edit['field_of_work'] ?? '') ?>"></div><div class="col-md-6"><label class="form-label">Caminho da imagem ou URL</label><input class="form-control" name="image_path" value="<?= e($edit['image_path'] ?? '') ?>"></div><div class="col-md-3"><label class="form-label">Nascimento</label><input class="form-control" type="date" name="birth_date" value="<?= e($edit['birth_date'] ?? '') ?>"></div><div class="col-md-3"><label class="form-label">Falecimento</label><input class="form-control" type="date" name="death_date" value="<?= e($edit['death_date'] ?? '') ?>"></div><div class="col-12"><label class="form-label">Biografia</label><textarea class="form-control" name="biography" rows="4" required><?= e($edit['biography'] ?? '') ?></textarea></div><div class="col-md-6"><label class="form-label">Realizações e contribuições</label><textarea class="form-control" name="achievements" rows="3"><?= e($edit['achievements'] ?? '') ?></textarea></div><div class="col-md-6"><label class="form-label">Curiosidades</label><textarea class="form-control" name="curiosities" rows="3"><?= e($edit['curiosities'] ?? '') ?></textarea></div><div class="col-12"><label class="form-label">Referências históricas</label><textarea class="form-control" name="references_text" rows="2"><?= e($edit['references_text'] ?? '') ?></textarea></div><div class="col-12"><label class="form-label">Mensagem inspiradora</label><input class="form-control" name="inspirational_message" value="<?= e($edit['inspirational_message'] ?? '') ?>"></div><div class="col-12"><span class="form-label d-block">Caracterí­sticas associadas</span><?php foreach ($traits as $trait): ?><label class="trait-check"><input type="checkbox" name="traits[]" value="<?= (int) $trait['id'] ?>" <?= in_array((string) $trait['id'], $edit['traits'] ?? [], true) || in_array((int) $trait['id'], $edit['traits'] ?? [], true) ? 'checked' : '' ?>> <?= e($trait['name']) ?> <small class="text-secondary">(ID <?= (int) $trait['id'] ?>)</small></label><?php endforeach; ?><?php if (!$traits): ?><p class="small text-secondary">Crie caracterí­sticas antes de associÃ¡-las.</p><?php endif; ?></div><div class="col-12"><label class="form-check"><input class="form-check-input" type="checkbox" name="published" <?= !isset($edit['published']) || $edit['published'] ? 'checked' : '' ?>> Publicada no quiz</label></div></div><button class="btn btn-primary mt-3">Salvar personalidade</button></form><?php elseif ($page === 'perguntas' && ($edit || isset($_GET['edit']))): ?><form method="post" class="form-card mb-4"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="question_save"><input type="hidden" name="id" value="<?= (int) ($edit['id'] ?? 0) ?>"><h2 class="h5 mb-3"><?= $edit ? 'Editar pergunta' : 'Nova pergunta' ?></h2><label class="form-label">Enunciado</label><textarea class="form-control mb-3" name="prompt" required><?= e($edit['prompt'] ?? '') ?></textarea><div class="row g-3"><div class="col-md-3"><label class="form-label">Ordem</label><input class="form-control" type="number" min="0" name="display_order" value="<?= (int) ($edit['display_order'] ?? 0) ?>"></div><div class="col-md-9"><label class="form-check mt-4"><input class="form-check-input" type="checkbox" name="published" <?= !isset($edit['published']) || $edit['published'] ? 'checked' : '' ?>> Publicada no quiz</label></div><div class="col-md-6"><label class="form-label">Alternativas (uma por linha)</label><textarea class="form-control" name="options" rows="5" required><?= e($edit['options'] ?? '') ?></textarea></div><div class="col-md-6"><label class="form-label">IDs de caracterí­sticas de cada alternativa (mesma ordem; IDs separados por vÃ­rgula)</label><textarea class="form-control" name="option_traits" rows="5" placeholder="1,3&#10;2&#10;1,2,3"><?= e($edit['option_traits'] ?? '') ?></textarea><small class="text-secondary">Caracterí­sticas cadastradas: <?php foreach ($traits as $trait): ?><?= (int) $trait['id'] ?> = <?= e($trait['name']) ?>; <?php endforeach; ?></small></div></div><button class="btn btn-primary mt-3">Salvar pergunta</button></form><?php endif; ?>
<div class="table-responsive"><table class="table align-middle"><thead><tr><?php foreach ($page === 'personalidades' ? ['Nome','Área','Status'] : ($page === 'perguntas' ? ['Pergunta','Ordem','Status'] : ($page === 'usuarios' ? ['Nome','E-mail','Status'] : ['Nome','Descrição'])) as $heading): ?><th><?= e($heading) ?></th><?php endforeach; ?><th>Ações</th></tr></thead><tbody><?php foreach ($list as $row): ?><tr><?php if ($page === 'personalidades'): ?><td><?= e($row['name']) ?></td><td><?= e($row['field_of_work']) ?></td><td><?= $row['published'] ? 'Publicada' : 'Oculta' ?></td><?php elseif ($page === 'perguntas'): ?><td><?= e($row['prompt']) ?></td><td><?= (int) $row['display_order'] ?></td><td><?= $row['published'] ? 'Publicada' : 'Oculta' ?></td><?php elseif ($page === 'usuarios'): ?><td><?= e($row['name']) ?></td><td><?= e($row['email']) ?></td><td><?= $row['active'] ? 'Ativo' : 'Inativo' ?></td><?php else: ?><td><?= e($row['name']) ?></td><td><?= e($row['description'] ?? '') ?></td><?php endif; ?><td class="text-nowrap"><a class="btn btn-sm btn-outline-dark" href="index.php?page=<?= e($page) ?>&edit=<?= (int) $row['id'] ?>"><?= $page === 'usuarios' ? 'Editar' : 'Editar' ?></a><form method="post" class="d-inline" onsubmit="return confirm('Excluir este registro?')"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int) $row['id'] ?>"><input type="hidden" name="action" value="<?= $page === 'personalidades' ? 'personality_delete' : ($page === 'perguntas' ? 'question_delete' : ($page === 'usuarios' ? 'user_toggle' : 'trait_delete')) ?>"><button class="btn btn-sm btn-outline-danger"><?= $page === 'usuarios' ? ($row['active'] ? 'Desativar' : 'Ativar') : 'Excluir' ?></button></form></td></tr><?php endforeach; ?><?php if (!$list): ?><tr><td colspan="5" class="text-secondary">Nenhum registro cadastrado.</td></tr><?php endif; ?></tbody></table></div><?php endif; ?></main></div></div></body></html>





