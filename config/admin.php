<?php
declare(strict_types=1);

function require_admin(): void
{
    if (empty($_SESSION['admin_id'])) {
        redirect('login.php');
    }

    // Confere em cada requisição se a conta segue ativa, para revogar sessões suspensas.
    $stmt = database()->prepare('SELECT active FROM admin_users WHERE id = ? LIMIT 1');
    $adminId = (int) $_SESSION['admin_id'];
    $stmt->bind_param('i', $adminId);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();
    if (!$admin || !(bool) $admin['active']) {
        unset($_SESSION['admin_id'], $_SESSION['admin_name']);
        redirect('login.php');
    }
}
