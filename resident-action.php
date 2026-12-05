<?php
session_start();
require_once __DIR__ . '/includes/audit_log.php';
require_once __DIR__ . '/includes/sample_data.php';

// Admin only
if (empty($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: admin_residents.php");
    exit;
}
if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
    die('Invalid or expired form token. Please go back and try again.');
}

// action => [audit event, new status, past-tense word]
$actions = [
    'verify'     => ['RESIDENT_VERIFY',     'active',   'verified'],
    'reject'     => ['RESIDENT_REJECT',     'rejected', 'rejected'],
    'deactivate' => ['RESIDENT_DEACTIVATE', 'inactive', 'deactivated'],
];

$action   = $_POST['action'] ?? '';
$resident = find_resident((int)($_POST['resident_id'] ?? 0));

if (!isset($actions[$action]) || !$resident) {
    $_SESSION['flash'] = ['error', 'Invalid resident action.'];
} else {
    [$auditEvent, $newStatus, $word] = $actions[$action];

    // TODO(DB): UPDATE residents SET status = :status WHERE id = :id
    save_resident_status($resident['id'], $newStatus);

    log_audit(
        $auditEvent, 'resident', 'RES-' . $resident['id'],
        "Resident account $word: {$resident['name']} ({$resident['address']})."
    );

    $_SESSION['flash'] = ['success', "{$resident['name']}'s account has been $word."];
}

header("Location: admin_residents.php");
exit;
