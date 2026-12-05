<?php
session_start();

// Enforce Maintenance Authentication Guard
if (!isset($_SESSION['maintenance_logged_in']) || $_SESSION['maintenance_logged_in'] !== true) {
    header("Location: maintenance_login.php");
    exit;
}

require_once __DIR__ . '/includes/sample_data.php';

$_SESSION['csrf'] = $_SESSION['csrf'] ?? bin2hex(random_bytes(32));

$staffId = (int)$_SESSION['maintenance_staff_id'];

// Staff only see tickets assigned to them
// TODO(DB): SELECT ... FROM tickets WHERE assigned_to = :staffId
$myTickets = array_values(array_filter(sample_tickets(), fn($t) => (int)$t['assigned_to'] === $staffId));

$count = fn($s) => count(array_filter($myTickets, fn($t) => $t['status'] === $s));

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

include 'includes/maintenance_nav.php';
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
            <h1 class="text-2xl font-bold text-gray-900">My Work Orders</h1>
            <p class="text-sm text-gray-500">Welcome, <?= htmlspecialchars($_SESSION['maintenance_name']) ?>. These are the tickets the HOA administrators assigned to you.</p>
        </div>

        <!-- STATS -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-200">
                <p class="text-sm font-medium text-gray-500">Newly Assigned</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2"><?= $count('Assigned') ?></h3>
                <span class="text-xs text-indigo-600 font-semibold bg-indigo-50 px-2 py-1 rounded mt-3 inline-block">Ready to Start</span>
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

        <!-- WORK ORDER TABLE -->
        <div class="bg-white rounded-xl shadow-xs border border-gray-200 overflow-hidden">

            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="font-bold text-gray-900">Assigned Tickets</h3>
                <p class="text-sm text-gray-500 mt-1">Update the status as you work on each ticket.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-200">
                            <th class="py-3 px-6">Ticket ID</th>
                            <th class="py-3 px-6">Location & Contact</th>
                            <th class="py-3 px-6">Issue</th>
                            <th class="py-3 px-6">Status</th>
                            <th class="py-3 px-6">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-sm">
                        <?php if (empty($myTickets)): ?>
                            <tr>
                                <td colspan="5" class="py-10 px-6 text-center text-sm text-gray-500">No tickets have been assigned to you yet.</td>
                            </tr>
                        <?php else: foreach ($myTickets as $t): ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="py-4 px-6 font-mono text-xs font-semibold text-gray-700"><?= htmlspecialchars($t['id']) ?></td>
                                <td class="py-4 px-6">
                                    <div class="font-medium text-gray-900"><?= htmlspecialchars($t['address']) ?></div>
                                    <div class="text-xs text-gray-500"><?= htmlspecialchars($t['resident']) ?> &bull; <a href="tel:<?= htmlspecialchars($t['contact']) ?>" class="hover:underline text-gray-600"><?= htmlspecialchars($t['contact']) ?></a></div>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="font-medium text-gray-800"><?= htmlspecialchars($t['category']) ?></span>
                                    <div class="text-xs text-gray-500"><?= htmlspecialchars(date('M j, Y', strtotime($t['submitted']))) ?></div>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="<?= status_badge($t['status']) ?> text-xs px-2.5 py-1 rounded-full font-semibold border"><?= htmlspecialchars($t['status']) ?></span>
                                </td>
                                <td class="py-4 px-6">
                                    <?php if ($t['status'] === 'Resolved'): ?>
                                        <span class="text-xs text-gray-400">Closed</span>
                                    <?php else: ?>
                                        <button onclick="openUpdateModal(<?= htmlspecialchars(json_encode($t, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT), ENT_QUOTES) ?>)" class="text-blue-600 hover:underline font-medium cursor-pointer">Update</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 border-t border-gray-200">
                <p class="text-sm text-gray-500">Showing <?= count($myTickets) ?> assigned tickets</p>
            </div>

        </div>

    </main>

    <!-- UPDATE STATUS MODAL -->
    <div id="updateModal" class="fixed inset-0 bg-black/50 hidden flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-xl max-w-lg w-full p-6 shadow-xl border border-gray-200">

            <div class="flex justify-between items-center border-b border-gray-200 pb-3 mb-4">
                <h3 id="updTitle" class="font-bold text-lg text-gray-900">Update Ticket</h3>
                <button type="button" onclick="closeUpdateModal()" class="text-gray-400 hover:text-gray-600 font-bold text-lg">&times;</button>
            </div>

            <form action="update-ticket-status.php" method="POST" class="space-y-4">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
                <input type="hidden" id="updTicketId" name="ticket_id">

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider">Location & Resident</label>
                    <p id="updLocation" class="text-sm font-medium text-gray-900 mt-0.5"></p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider">Issue & Description</label>
                    <p id="updCategory" class="text-sm font-semibold text-emerald-700 mt-0.5"></p>
                    <p id="updDescription" class="text-sm text-gray-700 bg-gray-50 p-3 rounded-lg mt-1 border border-gray-200"></p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Update Status</label>
                    <select id="updStatus" name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#5EFB6E]">
                        <option value="In Progress">In Progress</option>
                        <option value="Resolved">Resolved</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Work Remarks</label>
                    <textarea name="remarks" rows="3" placeholder="Describe the work done or any findings..." class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#5EFB6E]"></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-3 border-t border-gray-200">
                    <button type="button" onclick="closeUpdateModal()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg cursor-pointer">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-[#5EFB6E] hover:bg-[#4de65d] text-gray-950 text-sm font-semibold rounded-lg cursor-pointer shadow-xs">Save Update</button>
                </div>
            </form>

        </div>
    </div>

    <!-- JAVASCRIPT -->
    <script>
        function openUpdateModal(t) {
            document.getElementById('updTicketId').value = t.id;
            document.getElementById('updTitle').textContent = `Update Ticket: ${t.id}`;
            document.getElementById('updLocation').textContent = `${t.address} • ${t.resident} (${t.contact})`;
            document.getElementById('updCategory').textContent = t.category;
            document.getElementById('updDescription').textContent = t.description;
            document.getElementById('updStatus').value = 'In Progress';
            document.getElementById('updateModal').classList.remove('hidden');
        }

        function closeUpdateModal() {
            document.getElementById('updateModal').classList.add('hidden');
        }
    </script>
</body>
</html>