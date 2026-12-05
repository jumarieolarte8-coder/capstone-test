<?php
session_start();

// Include resident navigation header
include 'includes/user_nav.php';

// Auto-fill logic if resident is logged in
$isLoggedIn = isset($_SESSION['resident_logged_in']) && $_SESSION['resident_logged_in'] === true;
$resName    = $isLoggedIn ? ($_SESSION['resident_name'] ?? '') : '';
$resContact = $isLoggedIn ? ($_SESSION['resident_contact'] ?? '') : '';
$resAddress = $isLoggedIn ? ($_SESSION['resident_address'] ?? '') : '';

// Ticket summary for the logged-in resident
require_once __DIR__ . '/includes/sample_data.php';
// TODO(DB): resident_tickets() is a placeholder for your query (see includes/sample_data.php)
// Sample mode: guests see the demo resident's (#1) tickets too. TODO(DB): once real data exists, use the logged-in resident's id only.
$myTickets   = resident_tickets($isLoggedIn ? (int)($_SESSION['resident_id'] ?? 0) : 1);
$ticketStats = resident_ticket_counts($myTickets);
$justSubmitted = ($_GET['status'] ?? '') === 'success';
$defaultTab    = $justSubmitted ? 'tickets' : 'submit';
?>

    <!-- GOOGLE RECAPTCHA API SCRIPT -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <main class="max-w-5xl mx-auto px-6 py-8">
        
        <!-- Header banner showing Auth state -->
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Submit a Subdivision Issue</h1>
                <p class="text-sm text-gray-500">Report maintenance needs or complaints to subdivision officers.</p>
            </div>
            
            <?php if ($isLoggedIn): ?>
                <div class="bg-emerald-50 border border-emerald-200 px-3 py-2 rounded-lg text-xs text-emerald-800 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    Logged in as <strong><?= htmlspecialchars($resName) ?></strong>
                    <a href="#tickets" class="underline ml-1 font-semibold hover:text-emerald-900">View My Tickets</a>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($ticketStats): ?>
        <!-- My Ticket Summary -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white p-4 rounded-xl shadow-xs border border-gray-200">
                <p class="text-xs font-medium text-gray-500">Tickets Submitted</p>
                <h3 class="text-2xl font-bold text-gray-900 mt-1"><?= $ticketStats['total'] ?></h3>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-xs border border-gray-200">
                <p class="text-xs font-medium text-gray-500">Pending Review</p>
                <h3 class="text-2xl font-bold text-amber-600 mt-1"><?= $ticketStats['pending'] ?></h3>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-xs border border-gray-200">
                <p class="text-xs font-medium text-gray-500">In Progress</p>
                <h3 class="text-2xl font-bold text-blue-600 mt-1"><?= $ticketStats['in_progress'] ?></h3>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-xs border border-gray-200">
                <p class="text-xs font-medium text-gray-500">Resolved</p>
                <h3 class="text-2xl font-bold text-emerald-600 mt-1"><?= $ticketStats['resolved'] ?></h3>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($justSubmitted): ?>
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm rounded-lg p-3 mb-6">
            Your report was submitted successfully. It will appear in your tickets once the admins review it.
        </div>
        <?php endif; ?>

        <!-- TABS -->
        <div class="flex gap-2 mb-6" role="tablist">
            <button type="button" id="tab-submit" role="tab" onclick="showTab('submit')" class="px-4 py-2.5 text-sm font-semibold rounded-lg border transition-colors cursor-pointer shadow-xs">
                Submit Report
            </button>
            <button type="button" id="tab-tickets" role="tab" onclick="showTab('tickets')" class="px-4 py-2.5 text-sm font-semibold rounded-lg border transition-colors cursor-pointer shadow-xs">
                My Tickets <span class="ml-1 text-xs bg-gray-900/10 px-1.5 py-0.5 rounded-full"><?= count($myTickets) ?></span>
            </button>
        </div>

        <!-- PANEL: SUBMIT REPORT -->
        <div id="panel-submit" class="max-w-3xl mx-auto">

        <!-- Form Card -->
        <div class="bg-white p-8 rounded-xl shadow-xs border border-gray-200">
            <form id="reportForm" action="process-report.php" method="POST" enctype="multipart/form-data" class="flex flex-col gap-5">
                
                <!-- HONEYPOT BOT TRAP -->
                <div style="display:none;" aria-hidden="true">
                    <input type="text" id="website_url" name="website_url" value="" autocomplete="off" tabindex="-1">
                </div>

                <!-- Report Type -->
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Report Type <span class="text-red-500">*</span></label>
                        <select id="mainType" name="mainType" onchange="updateSubCategories()" required class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#2eb83d]">
                            <option value="" disabled selected>Select report type...</option>
                            <option value="maintenance">Maintenance Issue</option>
                            <option value="complaint">Resident Complaint</option>
                        </select>
                    </div>

                </div>

                <!-- Specific Category Dropdown -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Specific Problem Category <span class="text-red-500">*</span></label>
                    <select id="subCategory" name="subCategory" onchange="checkOtherCategory()" required class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#2eb83d]">
                        <option value="" disabled selected>Please select a report type first...</option>
                    </select>
                </div>

                <!-- Hidden Custom Text Input -->
                <div id="otherCategoryWrapper" class="hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Please specify the problem <span class="text-red-500">*</span></label>
                    <input type="text" id="otherCategoryInput" name="otherCategoryInput" placeholder="Type the specific problem here..." class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#2eb83d]">
                </div>

                <!-- Resident Details Grid (Auto-filled if logged in) -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Full Name <span class="text-red-500">*</span></label>
                        <input type="text" name="fullName" value="<?= htmlspecialchars($resName) ?>" required placeholder="e.g., Juan Dela Cruz" class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#2eb83d]" <?= $isLoggedIn ? 'readonly' : '' ?>>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Active Contact No. <span class="text-red-500">*</span></label>
                        <input type="tel" name="contactNumber" value="<?= htmlspecialchars($resContact) ?>" required placeholder="e.g., 09123456789" pattern="[0-9]{10,11}" class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#2eb83d]">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Block & Lot / Address <span class="text-red-500">*</span></label>
                        <input type="text" name="address" value="<?= htmlspecialchars($resAddress) ?>" required placeholder="e.g., Blk 4 Lot 12 Phase 2" class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#2eb83d]" <?= $isLoggedIn ? 'readonly' : '' ?>>
                    </div>
                </div>

                <!-- Issue Description -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description & Exact Location <span class="text-red-500">*</span></label>
                    <textarea rows="4" name="description" required placeholder="Describe the problem and specify landmarks..." class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#2eb83d]"></textarea>
                </div>

                <!-- Attach Image or Video Field -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Attach Photo or Video Evidence</label>
                    <input type="file" name="evidence_file" accept="image/*,video/*" class="w-full bg-gray-50 border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 cursor-pointer focus:outline-none">
                </div>

                <!-- GOOGLE RECAPTCHA WIDGET -->
                <div class="flex justify-center my-2">
                    <div class="g-recaptcha" data-sitekey="YOUR_SITE_KEY"></div>
                </div>

                <button type="submit" class="w-full bg-[#5EFB6E] text-gray-950 font-semibold py-3 px-6 rounded-lg hover:bg-[#4de65d] transition-colors cursor-pointer shadow-xs">
                    Submit Report to SubdiGuard
                </button>

            </form>
        </div>

        </div><!-- /panel-submit -->

        <!-- PANEL: MY TICKETS -->
        <div id="panel-tickets" class="hidden">
                <div class="bg-white rounded-xl shadow-xs border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between gap-3">
                        <div>
                            <h3 class="font-bold text-gray-900">My Ticket History</h3>
                            <p class="text-xs text-gray-500">Track progress on reports you submitted to subdivision admins.</p>
                        </div>
                        <button type="button" onclick="showTab('submit')" class="bg-[#5EFB6E] text-gray-950 text-xs font-semibold px-4 py-2.5 rounded-lg hover:bg-[#4de65d] transition-colors shadow-xs cursor-pointer">
                            + Submit New Report
                        </button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-200">
                                    <th class="py-3 px-6">Ticket Ref</th>
                                    <th class="py-3 px-6">Type & Problem</th>
                                    <th class="py-3 px-6">Submitted Date</th>
                                    <th class="py-3 px-6">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 text-sm">
                                <?php if (empty($myTickets)): ?>
                                    <tr>
                                        <td colspan="4" class="py-10 px-6 text-center text-sm text-gray-500">You haven't submitted any reports yet.</td>
                                    </tr>
                                <?php else: foreach ($myTickets as $t): ?>
                                    <tr class="hover:bg-gray-50/50">
                                        <td class="py-4 px-6 font-mono text-xs font-semibold text-gray-800"><?= htmlspecialchars($t['id']) ?></td>
                                        <td class="py-4 px-6">
                                            <span class="font-medium text-gray-900"><?= htmlspecialchars($t['type']) ?></span>
                                            <div class="text-xs text-gray-500"><?= htmlspecialchars($t['category']) ?> &mdash; <?= htmlspecialchars($t['description']) ?></div>
                                        </td>
                                        <td class="py-4 px-6 text-xs text-gray-500"><?= htmlspecialchars(date('M j, Y', strtotime($t['submitted']))) ?></td>
                                        <td class="py-4 px-6">
                                            <span class="<?= status_badge($t['status']) ?> text-xs px-2.5 py-1 rounded-full font-semibold border"><?= htmlspecialchars(resident_status_label($t['status'])) ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
        </div><!-- /panel-tickets -->

    </main>

    <!-- LOGIN REQUIRED MODAL (shown to guests when they try to submit) -->
    <div id="loginModal" role="dialog" aria-modal="true" aria-labelledby="loginModalTitle" class="fixed inset-0 bg-black/50 hidden opacity-0 transition-opacity duration-200 ease-out motion-reduce:transition-none flex items-center justify-center p-4 z-50">
        <div id="loginModalCard" class="bg-white rounded-xl max-w-sm w-full p-6 shadow-xl border border-gray-200 text-center opacity-0 scale-95 translate-y-4 transition-all duration-200 ease-out motion-reduce:transition-none">
            <div id="loginModalIcon" class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-[#5EFB6E] text-gray-950 mb-3 shadow-xs scale-50 transition-transform duration-300 delay-100 ease-out motion-reduce:transition-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"></path></svg>
            </div>
            <h3 id="loginModalTitle" class="font-bold text-lg text-gray-900">Log in to submit a report</h3>
            <p class="text-sm text-gray-500 mt-1">Only registered residents of the subdivision can file reports. Please sign in with your resident account to send this form.</p>

            <div class="mt-6 flex flex-col gap-3">
                <a href="resident_auth.php" class="w-full bg-[#5EFB6E] text-gray-950 font-semibold py-3 px-6 rounded-lg hover:bg-[#4de65d] transition-colors shadow-xs">
                    Log In to Resident Portal
                </a>
                <button type="button" onclick="closeLoginModal()" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold py-2.5 px-4 rounded-lg cursor-pointer">
                    Go Back to Form
                </button>
            </div>

            <p class="mt-4 text-xs text-gray-500">
                No account yet? <a href="signup.php" class="font-semibold text-[#2eb83d] hover:underline">Sign Up</a>
            </p>
        </div>
    </div>

    <script>
        const isLoggedIn = <?= $isLoggedIn ? 'true' : 'false' ?>;

        // ---- Tabs: Submit Report / My Tickets (links like user.php#tickets open the right tab)
        const TAB_ACTIVE   = ['bg-[#5EFB6E]', 'text-gray-950', 'border-emerald-600/20'];
        const TAB_INACTIVE = ['bg-white', 'text-gray-700', 'border-gray-300', 'hover:bg-gray-100'];

        function showTab(name, updateHash = true) {
            ['submit', 'tickets'].forEach(t => {
                const active = t === name;
                document.getElementById('panel-' + t).classList.toggle('hidden', !active);
                const btn = document.getElementById('tab-' + t);
                btn.setAttribute('aria-selected', active ? 'true' : 'false');
                btn.classList.remove(...TAB_ACTIVE, ...TAB_INACTIVE);
                btn.classList.add(...(active ? TAB_ACTIVE : TAB_INACTIVE));
            });
            if (updateHash) history.replaceState(null, '', '#' + name);
        }

        window.addEventListener('hashchange', () => {
            const h = location.hash.slice(1);
            if (h === 'submit' || h === 'tickets') showTab(h, false);
        });

        (function () {
            const h = location.hash.slice(1);
            showTab(h === 'submit' || h === 'tickets' ? h : '<?= $defaultTab ?>', false);
        })();

        const loginModal = document.getElementById('loginModal');
        const loginModalCard = document.getElementById('loginModalCard');
        const loginModalIcon = document.getElementById('loginModalIcon');
        let loginModalTimer = null;

        function openLoginModal() {
            clearTimeout(loginModalTimer);
            loginModal.classList.remove('hidden');
            void loginModal.offsetWidth; // let the browser register the starting state so the transition plays
            loginModal.classList.remove('opacity-0');
            loginModalCard.classList.remove('opacity-0', 'scale-95', 'translate-y-4');
            loginModalIcon.classList.remove('scale-50');
        }

        function closeLoginModal() {
            loginModal.classList.add('opacity-0');
            loginModalCard.classList.add('opacity-0', 'scale-95', 'translate-y-4');
            loginModalIcon.classList.add('scale-50');
            loginModalTimer = setTimeout(() => loginModal.classList.add('hidden'), 200);
        }

        // Guests can fill in the form, but sending it asks them to log in first
        document.getElementById('reportForm').addEventListener('submit', function (e) {
            if (!isLoggedIn) {
                e.preventDefault();
                openLoginModal();
            }
        });

        // Close when clicking the dark backdrop or pressing Escape
        loginModal.addEventListener('click', function (e) {
            if (e.target === this) closeLoginModal();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !loginModal.classList.contains('hidden')) closeLoginModal();
        });

        function updateSubCategories() {
            const mainType = document.getElementById('mainType').value;
            const subCategory = document.getElementById('subCategory');
            document.getElementById('otherCategoryWrapper').classList.add('hidden');
            document.getElementById('otherCategoryInput').value = '';
            document.getElementById('otherCategoryInput').required = false;
            subCategory.innerHTML = '<option value="" disabled selected>Select specific problem...</option>';

            let options = [];
            if (mainType === 'maintenance') {
                options = [
                    { value: 'drainage', text: 'Drainage Problem (Clogged canals, flooding, pipe overflow)' },
                    { value: 'electricity', text: 'Electricity / Streetlight Problem (Broken poles, brownout, post light failure)' },
                    { value: 'water', text: 'Water Supply Problem (Low pressure, pipe leak, no water)' },
                    { value: 'road', text: 'Road / Pavement Damage (Potholes, cracked asphalt)' },
                    { value: 'facility', text: 'Subdivision Facility Damage (Clubhouse, basketball court, park)' },
                    { value: 'other_maintenance', text: 'Other Maintenance Issue (Please specify)' }
                ];
            } else if (mainType === 'complaint') {
                options = [
                    { value: 'noise', text: 'Noise Disturbance / Loud Parties' },
                    { value: 'parking', text: 'Illegal Parking / Blocking Driveways' },
                    { value: 'security', text: 'Security & Gate Concern (Unauthorized entry, guard issue)' },
                    { value: 'pets', text: 'Stray Animals / Pet Complaints' },
                    { value: 'garbage', text: 'Uncollected Garbage / Waste Issue' },
                    { value: 'neighbor', text: 'Resident Dispute / Neighbor Conflict' },
                    { value: 'other_complaint', text: 'Other Complaint Issue (Please specify)' }
                ];
            }

            options.forEach(opt => {
                const el = document.createElement('option');
                el.value = opt.value;
                el.textContent = opt.text;
                subCategory.appendChild(el);
            });
        }

        function checkOtherCategory() {
            const subCategory = document.getElementById('subCategory').value;
            const otherWrapper = document.getElementById('otherCategoryWrapper');
            const otherInput = document.getElementById('otherCategoryInput');
            if (subCategory === 'other_maintenance' || subCategory === 'other_complaint') {
                otherWrapper.classList.remove('hidden');
                otherInput.required = true;
                otherInput.focus();
            } else {
                otherWrapper.classList.add('hidden');
                otherInput.required = false;
                otherInput.value = '';
            }
        }
    </script>
</body>
</html>