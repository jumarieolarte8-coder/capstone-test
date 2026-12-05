<?php
session_start();

// Enforce Admin Authentication Guard
//if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    //header("Location: admin_login.php");
    //exit;
//}

require_once 'includes/audit_log.php';

// ---- Google Sheet (Ticket Database) ----
const SHEET_ID  = '1QXii2z2yGqVPngQOrq3Ejob7617nighEb4uzVeraoqI';
const SHEET_TAB = 'Form Responses 1';
const SHEET_TTL = 60; // cache lifetime in seconds

function sheet_fetch_tickets(): array
{
    $cache = sys_get_temp_dir() . '/tickets_sheet_cache.csv';

    if (!is_file($cache) || (time() - filemtime($cache)) > SHEET_TTL) {
        $url = 'https://docs.google.com/spreadsheets/d/' . SHEET_ID
             . '/gviz/tq?tqx=out:csv&sheet=' . rawurlencode(SHEET_TAB);
        $ctx = stream_context_create(['http' => ['timeout' => 5]]);
        $csv = @file_get_contents($url, false, $ctx);
        if ($csv !== false && $csv !== '') {
            file_put_contents($cache, $csv);
        } elseif (!is_file($cache)) {
            return ['error' => 'Could not load the ticket sheet. Check that it is shared as "Anyone with the link".', 'rows' => []];
        }
        // fetch failed but a stale cache exists: fall through and use it
    }

    $fh = fopen($cache, 'r');
    fgetcsv($fh); // skip header row
    $rows = [];
    while (($r = fgetcsv($fh)) !== false) {
        if (count(array_filter($r, fn($c) => trim((string)$c) !== '')) === 0) continue; // skip blank rows
        $rows[] = array_pad($r, 7, '');
    }
    fclose($fh);

    return ['error' => null, 'rows' => array_reverse($rows)]; // newest first
}

function safe_drive_link(string $u): string
{
    return preg_match('#^https://drive\.google\.com/#', $u) ? $u : '';
}

$sheet = sheet_fetch_tickets();

// ---- Filters & pagination ----
$filters = [
    'q'         => trim($_GET['q'] ?? ''),
    'action'    => trim($_GET['action'] ?? ''),
    'status'    => trim($_GET['status'] ?? ''),
    'date_from' => trim($_GET['date_from'] ?? ''),
    'date_to'   => trim($_GET['date_to'] ?? ''),
];
$perPage = 15;
$page    = max(1, (int)($_GET['page'] ?? 1));
$offset  = ($page - 1) * $perPage;

[$logs, $totalRows] = audit_fetch($filters, $perPage, $offset);
$stats      = audit_stats();
$totalPages = max(1, (int)ceil($totalRows / $perPage));

$actionOptions = [
    'LOGIN'                 => 'Login',
    'LOGIN_FAILED'          => 'Failed Login',
    'LOGOUT'                => 'Logout',
    'TICKET_STATUS_UPDATE'  => 'Ticket Status Update',
    'COMPLAINT_UPDATE'      => 'Complaint Update',
    'MAINTENANCE_UPDATE'    => 'Maintenance Update',
    'RESIDENT_ADD'          => 'Resident Added',
    'RESIDENT_VERIFY'       => 'Resident Verified',
    'RESIDENT_REJECT'       => 'Resident Rejected',
    'RESIDENT_DEACTIVATE'   => 'Resident Deactivated',
];

function audit_badge(string $action): string
{
    if (strpos($action, 'FAILED') !== false || strpos($action, 'REJECT') !== false || strpos($action, 'DEACTIVATE') !== false) {
        return 'bg-red-100 text-red-800 border-red-200';
    }
    if (strpos($action, 'LOGIN') === 0 || strpos($action, 'LOGOUT') === 0) {
        return 'bg-gray-100 text-gray-700 border-gray-200';
    }
    if (strpos($action, 'VERIFY') !== false || strpos($action, 'ADD') !== false) {
        return 'bg-emerald-100 text-emerald-800 border-emerald-200';
    }
    return 'bg-blue-100 text-blue-800 border-blue-200';
}

function audit_page_url(int $p): string
{
    $q = $_GET;
    $q['page'] = $p;
    return 'admin_audit_log.php?' . http_build_query($q);
}

include 'includes/admin_nav.php';
?>

    <!-- MAIN CONTENT -->
    <main class="max-w-7xl mx-auto px-6 py-8">

        <!-- PAGE TITLE -->
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Audit Log</h1>
            <p class="text-sm text-gray-500">Read-only record of administrative activity for accountability and security monitoring.</p>
        </div>

        <!-- AUDIT STATISTICS -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-200">
                <p class="text-sm font-medium text-gray-500">Total Events</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2"><?= number_format($stats['total']) ?></h3>
                <span class="text-xs text-gray-600 font-semibold bg-gray-100 px-2 py-1 rounded mt-3 inline-block">All recorded actions</span>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-200">
                <p class="text-sm font-medium text-gray-500">Today</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2"><?= number_format($stats['today']) ?></h3>
                <span class="text-xs text-blue-600 font-semibold bg-blue-50 px-2 py-1 rounded mt-3 inline-block">Activity today</span>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-200">
                <p class="text-sm font-medium text-gray-500">Admin Logins</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2"><?= number_format($stats['logins']) ?></h3>
                <span class="text-xs text-emerald-600 font-semibold bg-emerald-50 px-2 py-1 rounded mt-3 inline-block">Successful sign-ins</span>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-200">
                <p class="text-sm font-medium text-gray-500">Failed Attempts</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2"><?= number_format($stats['failed']) ?></h3>
                <span class="text-xs text-amber-600 font-semibold bg-amber-50 px-2 py-1 rounded mt-3 inline-block">Needs attention</span>
            </div>
        </div>

        <!-- AUDIT LOG SECTION -->
        <div class="bg-white rounded-xl shadow-xs border border-gray-200 overflow-hidden">

            <!-- SECTION HEADER -->
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="font-bold text-gray-900">Administrative Activity</h3>
                <p class="text-sm text-gray-500 mt-1">Who did what, and when. Entries cannot be edited or deleted.</p>
            </div>

            <!-- FILTERS -->
            <form method="GET" action="admin_audit_log.php" class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Search</label>
                        <input type="text" name="q" value="<?= htmlspecialchars($filters['q']) ?>" placeholder="Admin, ID, details..." class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#5EFB6E] focus:border-transparent bg-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Action</label>
                        <select name="action" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#5EFB6E] focus:border-transparent">
                            <option value="">All Actions</option>
                            <?php foreach ($actionOptions as $val => $label): ?>
                                <option value="<?= $val ?>" <?= $filters['action'] === $val ? 'selected' : '' ?>><?= $label ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Result</label>
                        <select name="status" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#5EFB6E] focus:border-transparent">
                            <option value="">All Results</option>
                            <option value="success" <?= $filters['status'] === 'success' ? 'selected' : '' ?>>Success</option>
                            <option value="failed" <?= $filters['status'] === 'failed' ? 'selected' : '' ?>>Failed</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">From</label>
                        <input type="date" name="date_from" value="<?= htmlspecialchars($filters['date_from']) ?>" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#5EFB6E] focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">To</label>
                        <input type="date" name="date_to" value="<?= htmlspecialchars($filters['date_to']) ?>" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#5EFB6E] focus:border-transparent">
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-4">
                    <a href="admin_audit_log.php" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg cursor-pointer">Reset</a>
                    <button type="submit" class="px-4 py-2 bg-[#5EFB6E] hover:bg-[#4de65d] text-gray-950 text-sm font-semibold rounded-lg cursor-pointer shadow-xs">Apply Filters</button>
                </div>
            </form>

            <!-- AUDIT TABLE -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-200">
                            <th class="py-3 px-6">Timestamp</th>
                            <th class="py-3 px-6">Administrator</th>
                            <th class="py-3 px-6">Action</th>
                            <th class="py-3 px-6">Target</th>
                            <th class="py-3 px-6">Details</th>
                            <th class="py-3 px-6">Result</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-sm">
                        <?php if (empty($logs)): ?>
                            <tr>
                                <td colspan="6" class="py-10 px-6 text-center text-sm text-gray-500">No audit entries found.</td>
                            </tr>
                        <?php else: foreach ($logs as $log): ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="py-4 px-6 text-xs text-gray-500 whitespace-nowrap">
                                    <div class="font-medium text-gray-700"><?= htmlspecialchars(date('M j, Y', strtotime($log['created_at']))) ?></div>
                                    <div><?= htmlspecialchars(date('g:i:s A', strtotime($log['created_at']))) ?></div>
                                </td>
                                <td class="py-4 px-6 font-medium text-gray-900"><?= htmlspecialchars($log['admin_username']) ?></td>
                                <td class="py-4 px-6">
                                    <span class="<?= audit_badge($log['action']) ?> text-xs px-2.5 py-1 rounded-full font-semibold border whitespace-nowrap">
                                        <?= htmlspecialchars($actionOptions[$log['action']] ?? $log['action']) ?>
                                    </span>
                                </td>
                                <td class="py-4 px-6">
                                    <?php if (!empty($log['entity_id'])): ?>
                                        <div class="font-mono text-xs font-semibold text-gray-700"><?= htmlspecialchars($log['entity_id']) ?></div>
                                        <div class="text-xs text-gray-500 capitalize"><?= htmlspecialchars($log['entity_type']) ?></div>
                                    <?php else: ?>
                                        <span class="text-xs text-gray-400">&mdash;</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-4 px-6 text-gray-600 max-w-xs"><?= htmlspecialchars($log['details'] ?: '—') ?></td>
                                <td class="py-4 px-6">
                                    <?php if ($log['status'] === 'failed'): ?>
                                        <span class="bg-red-100 text-red-800 text-xs px-2.5 py-1 rounded-full font-semibold">Failed</span>
                                    <?php else: ?>
                                        <span class="bg-emerald-100 text-emerald-800 text-xs px-2.5 py-1 rounded-full font-semibold">Success</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- TABLE FOOTER -->
            <div class="px-6 py-4 border-t border-gray-200 flex justify-between items-center">
                <p class="text-sm text-gray-500">
                    Showing <?= count($logs) ?> of <?= number_format($totalRows) ?> entries (Page <?= $page ?> of <?= $totalPages ?>)
                </p>
                <div class="flex gap-2">
                    <?php if ($page > 1): ?>
                        <a href="<?= htmlspecialchars(audit_page_url($page - 1)) ?>" class="px-3 py-2 text-sm border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 cursor-pointer">Previous</a>
                    <?php else: ?>
                        <span class="px-3 py-2 text-sm border border-gray-300 rounded-md text-gray-400 opacity-50">Previous</span>
                    <?php endif; ?>
                    <?php if ($page < $totalPages): ?>
                        <a href="<?= htmlspecialchars(audit_page_url($page + 1)) ?>" class="px-3 py-2 text-sm border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 cursor-pointer">Next</a>
                    <?php else: ?>
                        <span class="px-3 py-2 text-sm border border-gray-300 rounded-md text-gray-400 opacity-50">Next</span>
                    <?php endif; ?>
                </div>
            </div>

        </div>

        <!-- SUBMITTED REPORTS (GOOGLE SHEET) -->
        <div class="bg-white rounded-xl shadow-xs border border-gray-200 overflow-hidden mt-8">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="font-bold text-gray-900">Submitted Reports</h3>
                <p class="text-sm text-gray-500 mt-1">Live from the Ticket Database sheet (refreshes every minute). This is not part of the audit trail.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-200">
                            <th class="py-3 px-6">Submitted</th>
                            <th class="py-3 px-6">Resident</th>
                            <th class="py-3 px-6">Contact</th>
                            <th class="py-3 px-6">Block &amp; Lot</th>
                            <th class="py-3 px-6">Type</th>
                            <th class="py-3 px-6">Issue</th>
                            <th class="py-3 px-6">Photo</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-sm">
                        <?php if ($sheet['error']): ?>
                            <tr>
                                <td colspan="7" class="py-10 px-6 text-center text-sm text-red-600"><?= htmlspecialchars($sheet['error']) ?></td>
                            </tr>
                        <?php elseif (empty($sheet['rows'])): ?>
                            <tr>
                                <td colspan="7" class="py-10 px-6 text-center text-sm text-gray-500">No reports submitted yet.</td>
                            </tr>
                        <?php else: foreach ($sheet['rows'] as $r): $photo = safe_drive_link($r[6]); ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="py-4 px-6 text-xs text-gray-500 whitespace-nowrap"><?= htmlspecialchars($r[0]) ?></td>
                                <td class="py-4 px-6 font-medium text-gray-900"><?= htmlspecialchars($r[1]) ?></td>
                                <td class="py-4 px-6 text-gray-600"><?= htmlspecialchars($r[2]) ?></td>
                                <td class="py-4 px-6 text-gray-600"><?= htmlspecialchars($r[3]) ?></td>
                                <td class="py-4 px-6">
                                    <span class="bg-blue-100 text-blue-800 border-blue-200 text-xs px-2.5 py-1 rounded-full font-semibold border whitespace-nowrap"><?= htmlspecialchars($r[4]) ?></span>
                                </td>
                                <td class="py-4 px-6 text-gray-600 max-w-xs"><?= htmlspecialchars($r[5]) ?></td>
                                <td class="py-4 px-6">
                                    <?php if ($photo): ?>
                                        <a href="<?= htmlspecialchars($photo) ?>" target="_blank" rel="noopener noreferrer" class="text-blue-600 hover:underline text-xs font-semibold">View</a>
                                    <?php else: ?>
                                        <span class="text-xs text-gray-400">&mdash;</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-200">
                <p class="text-sm text-gray-500">Showing <?= count($sheet['rows']) ?> report<?= count($sheet['rows']) === 1 ? '' : 's' ?>, newest first.</p>
            </div>
        </div>

    </main>

    <!-- JAVASCRIPT -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            const isOpen = !sidebar.classList.contains('translate-x-full');

            if (isOpen) {
                sidebar.classList.add('translate-x-full');
                overlay.classList.add('hidden');
            } else {
                sidebar.classList.remove('translate-x-full');
                overlay.classList.remove('hidden');
            }
        }
    </script>
</body>
</html>