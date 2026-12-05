<?php
session_start();

// Enforce Admin Authentication Guard
//if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
   // header("Location: admin_login.php");
    //exit;
//}

require_once __DIR__ . '/includes/sample_data.php';

$_SESSION['csrf'] = $_SESSION['csrf'] ?? bin2hex(random_bytes(32));

// TODO(DB): replace with your queries (see includes/sample_data.php)
$tickets = sample_tickets();
$staff   = sample_staff();

$count = fn($s) => count(array_filter($tickets, fn($t) => $t['status'] === $s));
$staffName = function ($id) {
    $s = $id ? find_staff((int)$id) : null;
    return $s ? $s['name'] : null;
};

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

include 'includes/admin_nav.php';
?>

    <!-- MAIN CONTENT -->
    <main class="max-w-7xl mx-auto px-6 py-8">

        <?php if ($flash): ?>
            <div class="<?= $flash[0] === 'error' ? 'bg-red-50 border-red-200 text-red-700' : 'bg-emerald-50 border-emerald-200 text-emerald-800' ?> border text-sm rounded-lg p-3 mb-6">
                <?= htmlspecialchars($flash[1]) ?>
            </div>
        <?php endif; ?>

        <!-- PAGE TITLE -->
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Ticket Assignment</h1>
            <p class="text-sm text-gray-500">Assign maintenance tickets to personnel and monitor who is handling what.</p>
        </div>

        <!-- ASSIGNMENT STATISTICS -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-200">
                <p class="text-sm font-medium text-gray-500">Unassigned</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2"><?= $count('Pending') ?></h3>
                <span class="text-xs text-amber-600 font-semibold bg-amber-50 px-2 py-1 rounded mt-3 inline-block">Requires Assignment</span>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-200">
                <p class="text-sm font-medium text-gray-500">Assigned</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2"><?= $count('Assigned') ?></h3>
                <span class="text-xs text-indigo-600 font-semibold bg-indigo-50 px-2 py-1 rounded mt-3 inline-block">Awaiting Start</span>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-200">
                <p class="text-sm font-medium text-gray-500">In Progress</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2"><?= $count('In Progress') ?></h3>
                <span class="text-xs text-blue-600 font-semibold bg-blue-50 px-2 py-1 rounded mt-3 inline-block">Work Ongoing</span>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-200">
                <p class="text-sm font-medium text-gray-500">Resolved</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2"><?= $count('Resolved') ?></h3>
                <span class="text-xs text-emerald-600 font-semibold bg-emerald-50 px-2 py-1 rounded mt-3 inline-block">Completed</span>
            </div>
        </div>

        <!-- ASSIGNMENT SECTION -->
        <div class="bg-white rounded-xl shadow-xs border border-gray-200 overflow-hidden">

            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="font-bold text-gray-900">Maintenance Tickets</h3>
                <p class="text-sm text-gray-500 mt-1">Assign or reassign tickets to maintenance personnel.</p>
            </div>

            <!-- FILTERS -->
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Search</label>
                        <input type="text" id="searchTicket" placeholder="Search tickets..." class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#5EFB6E] focus:border-transparent bg-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Status</label>
                        <select id="filterStatus" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#5EFB6E] focus:border-transparent">
                            <option value="">All Statuses</option>
                            <option>Pending</option>
                            <option>Assigned</option>
                            <option>In Progress</option>
                            <option>Resolved</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Assigned To</label>
                        <select id="filterStaff" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#5EFB6E] focus:border-transparent">
                            <option value="">All Personnel</option>
                            <option value="Unassigned">Unassigned</option>
                            <?php foreach ($staff as $s): ?>
                                <option><?= htmlspecialchars($s['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <!-- TABLE -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-200">
                            <th class="py-3 px-6">Ticket ID</th>
                            <th class="py-3 px-6">Resident & Location</th>
                            <th class="py-3 px-6">Issue</th>
                            <th class="py-3 px-6">Status</th>
                            <th class="py-3 px-6">Assigned To</th>
                            <th class="py-3 px-6">Action</th>
                        </tr>
                    </thead>
                    <tbody id="ticketRows" class="divide-y divide-gray-200 text-sm">
                        <?php foreach ($tickets as $t):
                            $assignee = $staffName($t['assigned_to']);
                        ?>
                            <tr class="hover:bg-gray-50 transition-colors" data-status="<?= htmlspecialchars($t['status']) ?>" data-staff="<?= htmlspecialchars($assignee ?? 'Unassigned') ?>">
                                <td class="py-4 px-6 font-mono text-xs font-semibold text-gray-700"><?= htmlspecialchars($t['id']) ?></td>
                                <td class="py-4 px-6">
                                    <div class="font-medium text-gray-900"><?= htmlspecialchars($t['resident']) ?></div>
                                    <div class="text-xs text-gray-500"><?= htmlspecialchars($t['address']) ?> &bull; <?= htmlspecialchars($t['contact']) ?></div>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="font-medium text-gray-800"><?= htmlspecialchars($t['category']) ?></span>
                                    <div class="text-xs text-gray-500"><?= htmlspecialchars(date('M j, Y', strtotime($t['submitted']))) ?></div>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="<?= status_badge($t['status']) ?> text-xs px-2.5 py-1 rounded-full font-semibold border"><?= htmlspecialchars($t['status']) ?></span>
                                </td>
                                <td class="py-4 px-6 text-gray-600">
                                    <?= $assignee ? htmlspecialchars($assignee) : '<span class="text-xs text-gray-400">Unassigned</span>' ?>
                                </td>
                                <td class="py-4 px-6">
                                    <?php if ($t['status'] === 'Resolved'): ?>
                                        <span class="text-xs text-gray-400">Closed</span>
                                    <?php else: ?>
                                        <button onclick="openAssignModal(<?= htmlspecialchars(json_encode($t, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT), ENT_QUOTES) ?>)" class="text-blue-600 hover:underline font-medium cursor-pointer">
                                            <?= $assignee ? 'Reassign' : 'Assign' ?>
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- TABLE FOOTER -->
            <div class="px-6 py-4 border-t border-gray-200">
                <p class="text-sm text-gray-500">Showing <?= count($tickets) ?> maintenance tickets</p>
            </div>

        </div>

    </main>

    <!-- ASSIGN MODAL -->
    <div id="assignModal" class="fixed inset-0 bg-black/50 hidden flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-xl max-w-lg w-full p-6 shadow-xl border border-gray-200">

            <div class="flex justify-between items-center border-b border-gray-200 pb-3 mb-4">
                <h3 id="assignTitle" class="font-bold text-lg text-gray-900">Assign Ticket</h3>
                <button type="button" onclick="closeAssignModal()" class="text-gray-400 hover:text-gray-600 font-bold text-lg">&times;</button>
            </div>

            <form action="assign-ticket.php" method="POST" class="space-y-4">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
                <input type="hidden" id="assignTicketId" name="ticket_id">

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider">Ticket Details</label>
                    <p id="assignCategory" class="text-sm font-semibold text-emerald-700 mt-0.5"></p>
                    <p id="assignLocation" class="text-sm font-medium text-gray-900 mt-0.5"></p>
                    <p id="assignDescription" class="text-sm text-gray-700 bg-gray-50 p-3 rounded-lg mt-1 border border-gray-200"></p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Assign To <span class="text-red-500">*</span></label>
                    <select id="assignStaff" name="staff_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#5EFB6E]">
                        <option value="" disabled>Select maintenance personnel...</option>
                        <?php foreach ($staff as $s): ?>
                            <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name'] . ' - ' . $s['specialty']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Instructions (optional)</label>
                    <textarea name="note" rows="3" placeholder="Add instructions for the assigned personnel..." class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#5EFB6E]"></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-3 border-t border-gray-200">
                    <button type="button" onclick="closeAssignModal()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg cursor-pointer">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-[#5EFB6E] hover:bg-[#4de65d] text-gray-950 text-sm font-semibold rounded-lg cursor-pointer shadow-xs">Assign Ticket</button>
                </div>
            </form>

        </div>
    </div>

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

        function openAssignModal(t) {
            document.getElementById('assignTicketId').value = t.id;
            document.getElementById('assignTitle').textContent = `Assign Ticket: ${t.id}`;
            document.getElementById('assignCategory').textContent = t.category;
            document.getElementById('assignLocation').textContent = `${t.resident} (${t.address}) • Contact: ${t.contact}`;
            document.getElementById('assignDescription').textContent = t.description;
            document.getElementById('assignStaff').value = t.assigned_to ? String(t.assigned_to) : '';
            document.getElementById('assignModal').classList.remove('hidden');
        }

        function closeAssignModal() {
            document.getElementById('assignModal').classList.add('hidden');
        }

        // Client-side filtering
        function filterRows() {
            const q  = document.getElementById('searchTicket').value.toLowerCase();
            const st = document.getElementById('filterStatus').value;
            const sf = document.getElementById('filterStaff').value;
            document.querySelectorAll('#ticketRows tr').forEach(row => {
                // Search ticket ID, resident/location, issue and assigned person (not the button labels)
                const text = [0, 1, 2, 4].map(i => row.cells[i].textContent).join(' ').toLowerCase();
                const okText   = text.includes(q);
                const okStatus = !st || row.dataset.status === st;
                const okStaff  = !sf || row.dataset.staff === sf;
                row.classList.toggle('hidden', !(okText && okStatus && okStaff));
            });
        }
        document.getElementById('searchTicket').addEventListener('input', filterRows);
        document.getElementById('filterStatus').addEventListener('change', filterRows);
        document.getElementById('filterStaff').addEventListener('change', filterRows);
    </script>
</body>
</html>