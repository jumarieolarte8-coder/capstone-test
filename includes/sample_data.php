<?php
/**
 * FRONT-END PLACEHOLDER DATA (replace with database queries later)
 * Keep the function names and array keys; swap the bodies for your queries
 * and the pages will not need to change.
 *
 * Assignments made through the form are only remembered for the current
 * PHP session (demo mode) so the UI can be shown working.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** TODO(DB): SELECT id, name, specialty FROM users WHERE role = 'maintenance' */
function sample_staff(): array
{
    return [
        ['id' => 1, 'name' => 'Pedro Reyes', 'specialty' => 'Electrical / Streetlights'],
        ['id' => 2, 'name' => 'Luis Garcia', 'specialty' => 'Plumbing / Drainage'],
        ['id' => 3, 'name' => 'Ramon Cruz',  'specialty' => 'Roads / General Repairs'],
    ];
}

function find_staff(int $id): ?array
{
    foreach (sample_staff() as $s) {
        if ($s['id'] === $id) return $s;
    }
    return null;
}

/** TODO(DB): SELECT ... FROM tickets WHERE type = 'maintenance' ORDER BY submitted DESC */
function sample_tickets(): array
{
    $t = fn($id, $cat, $desc, $res, $addr, $contact, $urg, $date, $status, $staff) => [
        'id' => $id, 'category' => $cat, 'description' => $desc, 'resident' => $res,
        'address' => $addr, 'contact' => $contact, 'urgency' => $urg,
        'submitted' => $date, 'status' => $status, 'assigned_to' => $staff,
    ];

    $tickets = [
        $t('#TICK-089', 'Streetlight Failure',      'Streetlight at Phase 2 Post 4 is not turning on at night.', 'Juan Dela Cruz', 'Blk 4 Lot 12 Phase 2', '09123456789', 'Medium', '2026-10-13', 'Pending', null),
        $t('#TICK-087', 'Drainage Problem',         'Canal in front of the lot is clogged and overflowing.',     'Roberto Cruz',   'Blk 9 Lot 3 Phase 3',  '09171234567', 'Urgent', '2026-10-11', 'Assigned', 2),
        $t('#TICK-086', 'Water Supply Problem',     'Low water pressure since Monday; suspected pipe leak.',      'Ana Lopez',      'Blk 1 Lot 5 Phase 1',  '09171112222', 'Medium', '2026-10-10', 'In Progress', 2),
        $t('#TICK-085', 'Streetlight Failure',      'Flickering post light beside the basketball court.',         'Carlo Reyes',    'Blk 4 Lot 8 Phase 2',  '09181234567', 'Low',    '2026-10-09', 'Assigned', 1),
        $t('#TICK-084', 'Road / Pavement Damage',   'Large pothole near the Phase 2 entrance.',                   'Liza Tan',       'Blk 7 Lot 2 Phase 2',  '09191234567', 'Medium', '2026-10-07', 'Resolved', 3),
        $t('#TICK-080', 'Subdivision Facility Damage', 'Broken bench and loose railing at the Phase 1 park.',    'Ben Cruz',       'Blk 3 Lot 1 Phase 1',  '09221234567', 'Low',    '2026-09-30', 'Pending', null),
    ];

    // Demo-mode changes (session only)
    $overrides = $_SESSION['demo_assignments'] ?? [];
    foreach ($tickets as &$ticket) {
        if (isset($overrides[$ticket['id']])) {
            $ticket = array_merge($ticket, $overrides[$ticket['id']]);
        }
    }
    return $tickets;
}

function find_ticket(string $id): ?array
{
    foreach (sample_tickets() as $t) {
        if ($t['id'] === $id) return $t;
    }
    return null;
}

/** TODO(DB): replace with  UPDATE tickets SET assigned_to = ?, status = ? WHERE id = ? */
function save_assignment(string $ticketId, int $staffId, string $status): void
{
    $_SESSION['demo_assignments'][$ticketId] = ['assigned_to' => $staffId, 'status' => $status];
}

/** TODO(DB): replace with  UPDATE tickets SET status = ?, work_remarks = ?, resolved_at = ? WHERE id = ? AND assigned_to = ? */
function save_ticket_status(string $ticketId, string $status, string $remarks = ''): void
{
    $_SESSION['demo_assignments'][$ticketId] = array_merge(
        $_SESSION['demo_assignments'][$ticketId] ?? [],
        ['status' => $status, 'remarks' => $remarks]
    );
}

/** TODO(DB): SELECT ... FROM residents ORDER BY created_at DESC */
function sample_residents(): array
{
    $r = fn($id, $name, $email, $contact, $phase, $block, $lot, $status, $proof) => [
        'id' => $id, 'name' => $name, 'email' => $email, 'contact' => $contact,
        'phase' => $phase, 'block' => $block, 'lot' => $lot,
        'address' => "Blk $block Lot $lot Phase $phase", 'status' => $status, 'proof' => $proof,
    ];

    $residents = [
        $r(1, 'Juan Dela Cruz', 'juan@gmail.com',   '09123456789', 2, 4, 12, 'active',  'uploads/verification/juan-utility-bill.pdf'),
        $r(2, 'Maria Santos',   'maria@gmail.com',  '09987654321', 1, 1, 5,  'active',  'uploads/verification/maria-lot-title.jpg'),
        $r(3, 'Roberto Cruz',   'roberto@gmail.com','09171234567', 3, 9, 3,  'pending', 'uploads/verification/roberto-lease.pdf'),
        $r(4, 'Ana Lopez',      'ana@gmail.com',    '09171112222', 1, 1, 8,  'pending', 'uploads/verification/ana-utility-bill.jpg'),
    ];

    // Demo-mode changes (session only)
    $overrides = $_SESSION['demo_residents'] ?? [];
    foreach ($residents as &$res) {
        if (isset($overrides[$res['id']])) {
            $res['status'] = $overrides[$res['id']];
        }
    }
    return $residents;
}

function find_resident(int $id): ?array
{
    foreach (sample_residents() as $r) {
        if ($r['id'] === $id) return $r;
    }
    return null;
}

/** TODO(DB): UPDATE residents SET status = ? WHERE id = ? */
function save_resident_status(int $id, string $status): void
{
    $_SESSION['demo_residents'][$id] = $status;
}

function resident_status_badge(string $s): string
{
    return [
        'active'   => 'bg-emerald-100 text-emerald-800',
        'pending'  => 'bg-amber-100 text-amber-800',
        'rejected' => 'bg-red-100 text-red-800',
        'inactive' => 'bg-gray-100 text-gray-700',
    ][$s] ?? 'bg-gray-100 text-gray-700';
}

/** TODO(DB): SELECT id, type, category, description, urgency, submitted, status FROM tickets WHERE resident_id = :residentId ORDER BY submitted DESC */
function resident_tickets(int $residentId): array
{
    $t = fn($id, $type, $cat, $desc, $urg, $date, $status) => [
        'id' => $id, 'type' => $type, 'category' => $cat, 'description' => $desc,
        'urgency' => $urg, 'submitted' => $date, 'status' => $status,
    ];

    // Sample tickets for resident #1 (Juan Dela Cruz, the test account)
    $byResident = [
        1 => [
            $t('#TICK-089', 'Maintenance', 'Streetlight Failure',    'Streetlight at Phase 2 Post 4 is not turning on at night.', 'Medium', '2026-10-13', 'Pending'),
            $t('#TICK-072', 'Maintenance', 'Drainage Problem',       'Canal beside Blk 4 is clogged after the heavy rain.',        'Urgent', '2026-09-20', 'Resolved'),
            $t('#TICK-068', 'Complaint',   'Noise Disturbance',      'Loud karaoke past 11 PM near the Phase 2 park.',             'Medium', '2026-09-12', 'In Progress'),
            $t('#TICK-061', 'Maintenance', 'Water Supply Problem',   'Low water pressure in the morning hours.',                   'Low',    '2026-08-30', 'Resolved'),
            $t('#TICK-055', 'Complaint',   'Illegal Parking',        'Vehicle blocking the shared driveway.',                      'Low',    '2026-08-15', 'Rejected'),
        ],
    ];

    return $byResident[$residentId] ?? [];
}

/** Count a resident's tickets by status. "In Progress" includes tickets already assigned to staff. */
function resident_ticket_counts(array $tickets): array
{
    $count = fn(array $statuses) => count(array_filter($tickets, fn($t) => in_array($t['status'], $statuses, true)));
    return [
        'total'       => count($tickets),
        'pending'     => $count(['Pending']),
        'in_progress' => $count(['Assigned', 'In Progress']),
        'resolved'    => $count(['Resolved']),
        'rejected'    => $count(['Rejected']),
    ];
}

/** Friendlier status wording for residents. */
function resident_status_label(string $status): string
{
    return [
        'Pending'  => 'Pending Review',
        'Assigned' => 'Assigned to Staff',
    ][$status] ?? $status;
}

/* Badge classes (same Tailwind styles used across your pages) */
function status_badge(string $s): string
{
    return [
        'Pending'     => 'bg-amber-100 text-amber-800 border-amber-200',
        'Assigned'    => 'bg-indigo-100 text-indigo-800 border-indigo-200',
        'In Progress' => 'bg-blue-100 text-blue-800 border-blue-200',
        'Resolved'    => 'bg-emerald-100 text-emerald-800 border-emerald-200',
        'Rejected'    => 'bg-red-100 text-red-800 border-red-200',
    ][$s] ?? 'bg-gray-100 text-gray-700 border-gray-200';
}

function urgency_badge(string $u): string
{
    return [
        'Low'    => 'bg-gray-50 text-gray-700 border-gray-200',
        'Medium' => 'bg-blue-50 text-blue-700 border-blue-200',
        'Urgent' => 'bg-red-50 text-red-700 border-red-200',
    ][$u] ?? 'bg-gray-50 text-gray-700 border-gray-200';
}