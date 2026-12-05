<?php
/**
 * SubdiGuard - Administrative Audit Log helper
 *
 * Usage:  log_audit('COMPLAINT_UPDATE', 'complaint', '#COMP-001', 'Status: Pending -> Resolved');
 *
 * Storage: uses the PDO connection in includes/db_connect.php ($pdo) when available.
 * Falls back to logs/audit_log.jsonl so it still works during local development
 * while the rest of the project is using sample data.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const AUDIT_FILE = __DIR__ . '/../logs/audit_log.jsonl';

function audit_db(): ?PDO
{
    global $pdo;
    if (!($pdo instanceof PDO)) {
        $file = __DIR__ . '/db_connect.php';
        if (is_file($file)) {
            try { require $file; } catch (Throwable $e) { /* fall back to file */ }
        }
    }
    return ($pdo instanceof PDO) ? $pdo : null;
}

/**
 * Record an admin action. Never throws - logging must not break the page.
 *
 * @param string      $action      e.g. LOGIN, LOGOUT, TICKET_STATUS_UPDATE
 * @param string      $entityType  e.g. ticket, complaint, resident, session
 * @param string|null $entityId    e.g. #COMP-001
 * @param string      $details     human readable summary of what changed
 * @param string      $status      success | failed
 * @param string|null $actor       override actor (used for failed logins)
 */
function log_audit(string $action, string $entityType = '', ?string $entityId = null, string $details = '', string $status = 'success', ?string $actor = null): void
{
    $row = [
        'admin_username' => $actor ?? ($_SESSION['admin_username'] ?? 'Unknown'),
        'action'         => $action,
        'entity_type'    => $entityType,
        'entity_id'      => $entityId,
        'details'        => $details,
        'status'         => $status,
        'ip_address'     => $_SERVER['REMOTE_ADDR'] ?? '',
        'user_agent'     => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
        'created_at'     => date('Y-m-d H:i:s'),
    ];

    try {
        $db = audit_db();
        if ($db) {
            $stmt = $db->prepare(
                "INSERT INTO audit_logs (admin_username, action, entity_type, entity_id, details, status, ip_address, user_agent, created_at)
                 VALUES (:admin_username, :action, :entity_type, :entity_id, :details, :status, :ip_address, :user_agent, :created_at)"
            );
            $stmt->execute($row);
            return;
        }

        $dir = dirname(AUDIT_FILE);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        file_put_contents(AUDIT_FILE, json_encode($row) . PHP_EOL, FILE_APPEND | LOCK_EX);
    } catch (Throwable $e) {
        error_log('Audit log failure: ' . $e->getMessage());
    }
}

/**
 * Fetch audit entries (newest first) with optional filters.
 * Filters: q (search), action, status, date_from, date_to (Y-m-d)
 * Returns [rows, total]
 */
function audit_fetch(array $f, int $limit, int $offset): array
{
    $db = audit_db();

    if ($db) {
        $where = [];
        $params = [];
        if (!empty($f['q'])) {
            $where[] = "(admin_username LIKE :q OR entity_id LIKE :q OR details LIKE :q OR ip_address LIKE :q)";
            $params['q'] = '%' . $f['q'] . '%';
        }
        if (!empty($f['action']))    { $where[] = "action = :action";           $params['action'] = $f['action']; }
        if (!empty($f['status']))    { $where[] = "status = :status";           $params['status'] = $f['status']; }
        if (!empty($f['date_from'])) { $where[] = "created_at >= :df";          $params['df'] = $f['date_from'] . ' 00:00:00'; }
        if (!empty($f['date_to']))   { $where[] = "created_at <= :dt";          $params['dt'] = $f['date_to'] . ' 23:59:59'; }
        $w = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $c = $db->prepare("SELECT COUNT(*) FROM audit_logs $w");
        $c->execute($params);
        $total = (int)$c->fetchColumn();

        $stmt = $db->prepare("SELECT * FROM audit_logs $w ORDER BY created_at DESC, id DESC LIMIT $limit OFFSET $offset");
        $stmt->execute($params);
        return [$stmt->fetchAll(PDO::FETCH_ASSOC), $total];
    }

    // File fallback
    $rows = [];
    if (is_file(AUDIT_FILE)) {
        foreach (file(AUDIT_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $r = json_decode($line, true);
            if (is_array($r)) $rows[] = $r;
        }
    }
    $rows = array_reverse($rows);
    $rows = array_values(array_filter($rows, function ($r) use ($f) {
        if (!empty($f['action']) && $r['action'] !== $f['action']) return false;
        if (!empty($f['status']) && $r['status'] !== $f['status']) return false;
        if (!empty($f['date_from']) && substr($r['created_at'], 0, 10) < $f['date_from']) return false;
        if (!empty($f['date_to'])   && substr($r['created_at'], 0, 10) > $f['date_to'])   return false;
        if (!empty($f['q'])) {
            $hay = strtolower(implode(' ', [$r['admin_username'], $r['entity_id'], $r['details'], $r['ip_address']]));
            if (strpos($hay, strtolower($f['q'])) === false) return false;
        }
        return true;
    }));

    return [array_slice($rows, $offset, $limit), count($rows)];
}

/** Summary counts for the stat cards. */
function audit_stats(): array
{
    $db = audit_db();
    $today = date('Y-m-d');

    if ($db) {
        $q = fn($sql) => (int)$db->query($sql)->fetchColumn();
        return [
            'total'  => $q("SELECT COUNT(*) FROM audit_logs"),
            'today'  => $q("SELECT COUNT(*) FROM audit_logs WHERE DATE(created_at) = CURDATE()"),
            'logins' => $q("SELECT COUNT(*) FROM audit_logs WHERE action = 'LOGIN'"),
            'failed' => $q("SELECT COUNT(*) FROM audit_logs WHERE status = 'failed'"),
        ];
    }

    $s = ['total' => 0, 'today' => 0, 'logins' => 0, 'failed' => 0];
    if (is_file(AUDIT_FILE)) {
        foreach (file(AUDIT_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $r = json_decode($line, true);
            if (!is_array($r)) continue;
            $s['total']++;
            if (substr($r['created_at'], 0, 10) === $today) $s['today']++;
            if ($r['action'] === 'LOGIN') $s['logins']++;
            if ($r['status'] === 'failed') $s['failed']++;
        }
    }
    return $s;
}