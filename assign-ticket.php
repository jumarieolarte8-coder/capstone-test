<?php
session_start();
require_once 'includes/auth.php';
require_once 'includes/audit_log.php';
require_once 'includes/sample_data.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin_assign.php');
    exit;
}
csrf_check();

$ticketId = trim($_POST['ticket_id'] ?? '');
$staffId  = (int)($_POST['staff_id'] ?? 0);
$note     = trim($_POST['note'] ?? '');

$ticket = find_ticket($ticketId);
$staff  = find_staff($staffId);

if (!$ticket || !$staff) {
    set_flash('error', 'Invalid ticket or personnel selection.');
    header('Location: admin_assign.php');
    exit;
}
if (in_array($ticket['status'], ['Resolved', 'Rejected'], true)) {
    set_flash('error', "$ticketId is already closed and cannot be reassigned.");
    header('Location: admin_assign.php');
    exit;
}

$previous = $ticket['assigned_to'] ? (find_staff((int)$ticket['assigned_to'])['name'] ?? null) : null;

// TODO(DB): UPDATE tickets SET assigned_to = :staff_id, status = 'Assigned', admin_note = :note WHERE id = :id
apply_ticket_override($ticketId, [
    'assigned_to' => $staffId,
    'status'      => $ticket['status'] === 'Pending' ? 'Assigned' : $ticket['status'],
]);

log_audit(
    'TICKET_ASSIGN', 'ticket', $ticketId,
    ($previous ? "Reassigned from $previous to {$staff['name']}." : "Assigned to {$staff['name']}.") . ($note !== '' ? " Instructions: $note" : '')
);

set_flash('success', "$ticketId assigned to {$staff['name']}.");
header('Location: admin_assign.php');
exit;
