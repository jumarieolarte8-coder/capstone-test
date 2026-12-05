<?php
session_start();

// Enforce Admin Authentication Guard
//if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
   // header("Location: admin_login.php");
    //exit;
//}

require_once __DIR__ . '/includes/sample_data.php';

$_SESSION['csrf'] = $_SESSION['csrf'] ?? bin2hex(random_bytes(32));

// TODO(DB): replace with your query (see includes/sample_data.php)
$residents = sample_residents();

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

include 'includes/admin_nav.php';
?>

    <!-- MAIN CONTENT: Admin Resident Directory -->
    <main class="max-w-7xl mx-auto px-6 py-8">

        <?php if ($flash): ?>
            <div class="<?= $flash[0] === 'error' ? 'bg-red-50 border-red-200 text-red-700' : 'bg-emerald-50 border-emerald-200 text-emerald-800' ?> border text-sm rounded-lg p-3 mb-6">
                <?= htmlspecialchars($flash[1]) ?>
            </div>
        <?php endif; ?>
        
        <!-- Page Header & Action Button -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Resident Directory</h1>
                <p class="text-sm text-gray-500">Manage subdivision homeowners, verify accounts, and view contact details.</p>
            </div>
            <button onclick="openAddResidentModal()" class="bg-[#5EFB6E] text-gray-950 font-semibold text-sm py-2.5 px-4 rounded-lg hover:bg-[#4de65d] transition-colors flex items-center justify-center gap-2 cursor-pointer shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"></path></svg>
                Add New Resident
            </button>
        </div>

        <!-- Filter and Search Bar Card -->
        <div class="bg-white p-4 rounded-xl shadow-xs border border-gray-200 mb-6 flex flex-col md:flex-row gap-4 items-center justify-between">
            <!-- Search Input -->
            <div class="relative w-full md:w-96">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"></path></svg>
                </span>
                <input type="text" id="searchResident" placeholder="Search by name, address, or phone..." class="w-full bg-gray-50 border border-gray-300 rounded-lg pl-10 pr-4 py-2 text-sm text-gray-800 focus:outline-none focus:border-[#2eb83d]">
            </div>

            <!-- Phase / Status Filter Dropdown -->
            <div class="flex items-center gap-3 w-full md:w-auto">
                <select id="filterStatus" class="bg-gray-50 border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-800 focus:outline-none focus:border-[#2eb83d]">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="pending">Pending Verification</option>
                    <option value="rejected">Rejected</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
        </div>

        <!-- Resident Table Card -->
        <div class="bg-white rounded-xl shadow-xs border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider border-b border-gray-200">
                            <th class="py-3 px-6 font-semibold">Resident Name</th>
                            <th class="py-3 px-6 font-semibold">Block & Lot / Address</th>
                            <th class="py-3 px-6 font-semibold">Contact Number</th>
                            <th class="py-3 px-6 font-semibold">Status</th>
                            <th class="py-3 px-6 font-semibold text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="residentRows" class="divide-y divide-gray-200 text-sm text-gray-700">
                        <?php foreach ($residents as $r):
                            $initials = strtoupper(substr($r['name'], 0, 1) . substr(strrchr(' ' . $r['name'], ' '), 1, 1));
                            $avatar = $r['status'] === 'active' ? 'bg-emerald-100 text-emerald-800' : ($r['status'] === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-gray-100 text-gray-700');
                        ?>
                        <tr class="hover:bg-gray-50/50 transition-colors" data-status="<?= htmlspecialchars($r['status']) ?>">
                            <td class="py-4 px-6 font-medium text-gray-900 flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full <?= $avatar ?> flex items-center justify-center font-bold text-xs"><?= htmlspecialchars($initials) ?></div>
                                <?= htmlspecialchars($r['name']) ?>
                            </td>
                            <td class="py-4 px-6"><?= htmlspecialchars($r['address']) ?></td>
                            <td class="py-4 px-6"><?= htmlspecialchars($r['contact']) ?></td>
                            <td class="py-4 px-6">
                                <span class="<?= resident_status_badge($r['status']) ?> text-xs font-medium px-2.5 py-1 rounded-full">
                                    <?= $r['status'] === 'pending' ? 'Pending' : ucfirst($r['status']) ?>
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right space-x-2">
                                <button type="button" onclick="openViewModal(<?= htmlspecialchars(json_encode($r, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT), ENT_QUOTES) ?>)" class="text-blue-600 hover:text-blue-800 font-medium text-xs bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-md transition-colors cursor-pointer">View</button>

                                <?php if ($r['status'] === 'pending'): ?>
                                    <form method="POST" action="resident-action.php" class="inline">
                                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
                                        <input type="hidden" name="resident_id" value="<?= $r['id'] ?>">
                                        <input type="hidden" name="action" value="verify">
                                        <button type="submit" class="text-emerald-700 hover:text-emerald-900 font-medium text-xs bg-emerald-50 hover:bg-emerald-100 px-3 py-1.5 rounded-md transition-colors cursor-pointer">Verify</button>
                                    </form>
                                    <form method="POST" action="resident-action.php" class="inline" onsubmit="return confirm('Reject this registration?');">
                                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
                                        <input type="hidden" name="resident_id" value="<?= $r['id'] ?>">
                                        <input type="hidden" name="action" value="reject">
                                        <button type="submit" class="text-red-600 hover:text-red-800 font-medium text-xs bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-md transition-colors cursor-pointer">Reject</button>
                                    </form>
                                <?php elseif ($r['status'] === 'active'): ?>
                                    <form method="POST" action="resident-action.php" class="inline" onsubmit="return confirm('Deactivate this account?');">
                                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
                                        <input type="hidden" name="resident_id" value="<?= $r['id'] ?>">
                                        <input type="hidden" name="action" value="deactivate">
                                        <button type="submit" class="text-red-600 hover:text-red-800 font-medium text-xs bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-md transition-colors cursor-pointer">Deactivate</button>
                                    </form>
                                <?php else: ?>
                                    <form method="POST" action="resident-action.php" class="inline">
                                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
                                        <input type="hidden" name="resident_id" value="<?= $r['id'] ?>">
                                        <input type="hidden" name="action" value="verify">
                                        <button type="submit" class="text-emerald-700 hover:text-emerald-900 font-medium text-xs bg-emerald-50 hover:bg-emerald-100 px-3 py-1.5 rounded-md transition-colors cursor-pointer">Reactivate</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Table Footer / Pagination -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex items-center justify-between text-xs text-gray-500">
                <span>Showing <strong><?= count($residents) ?></strong> residents</span>
                <div class="flex items-center gap-2">
                    <button class="px-3 py-1.5 bg-white border border-gray-300 rounded-md hover:bg-gray-100 disabled:opacity-50" disabled>Previous</button>
                    <button class="px-3 py-1.5 bg-white border border-gray-300 rounded-md hover:bg-gray-100">Next</button>
                </div>
            </div>
        </div>

    </main>

    <!-- VIEW RESIDENT / VERIFICATION MODAL -->
    <div id="viewModal" class="fixed inset-0 bg-black/50 hidden flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-xl max-w-lg w-full p-6 shadow-xl border border-gray-200">

            <div class="flex justify-between items-center border-b border-gray-200 pb-3 mb-4">
                <h3 id="viewName" class="font-bold text-lg text-gray-900">Resident Details</h3>
                <button type="button" onclick="closeViewModal()" class="text-gray-400 hover:text-gray-600 font-bold text-lg">&times;</button>
            </div>

            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider">Block & Lot</label>
                        <p id="viewAddress" class="text-sm font-medium text-gray-900 mt-0.5"></p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</label>
                        <p id="viewStatus" class="text-sm font-medium text-gray-900 mt-0.5 capitalize"></p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider">Contact Number</label>
                        <p id="viewContact" class="text-sm font-medium text-gray-900 mt-0.5"></p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider">Email</label>
                        <p id="viewEmail" class="text-sm font-medium text-gray-900 mt-0.5 break-all"></p>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider">Proof of Residency</label>
                    <a id="viewProof" href="#" target="_blank" class="mt-1 block text-sm text-blue-600 hover:underline bg-gray-50 p-3 rounded-lg border border-gray-200 break-all"></a>
                    <p class="text-xs text-gray-400 mt-1">Check that the Block & Lot on the document matches the registration before verifying.</p>
                </div>

                <div class="flex justify-end pt-3 border-t border-gray-200">
                    <button type="button" onclick="closeViewModal()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg cursor-pointer">Close</button>
                </div>
            </div>

        </div>
    </div>

    <!-- JAVASCRIPT -->
    <script>
        function openViewModal(r) {
            document.getElementById('viewName').textContent = r.name;
            document.getElementById('viewAddress').textContent = r.address;
            document.getElementById('viewStatus').textContent = r.status;
            document.getElementById('viewContact').textContent = r.contact;
            document.getElementById('viewEmail').textContent = r.email;
            const proof = document.getElementById('viewProof');
            proof.textContent = r.proof;
            proof.href = r.proof;
            document.getElementById('viewModal').classList.remove('hidden');
        }
        function closeViewModal() {
            document.getElementById('viewModal').classList.add('hidden');
        }

        // Search + status filter
        function filterResidents() {
            const q = document.getElementById('searchResident').value.toLowerCase();
            const st = document.getElementById('filterStatus').value;
            document.querySelectorAll('#residentRows tr').forEach(row => {
                const okText = row.textContent.toLowerCase().includes(q);
                const okStatus = !st || row.dataset.status === st;
                row.classList.toggle('hidden', !(okText && okStatus));
            });
        }
        document.getElementById('searchResident').addEventListener('input', filterResidents);
        document.getElementById('filterStatus').addEventListener('change', filterResidents);
    </script>

</body>
</html>