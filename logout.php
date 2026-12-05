<?php
session_start();
require_once __DIR__ . '/includes/audit_log.php';

if (!empty($_SESSION['admin_logged_in'])) {
    log_audit('LOGOUT', 'session', null, 'Administrator signed out.');
    $redirect = 'admin_login.php';
} elseif (!empty($_SESSION['maintenance_logged_in'])) {
    log_audit('LOGOUT', 'session', null, 'Maintenance personnel signed out.', 'success', $_SESSION['maintenance_name'] ?? null);
    $redirect = 'maintenance_login.php';
} else {
    $redirect = 'resident_auth.php';
}

$_SESSION = [];
session_destroy();

header("Location: $redirect");
exit;