<?php
// Include the administrative navigation header
include 'includes/admin_nav.php';
?>

    <!-- MAIN CONTENT: Master Tickets Table -->
    <main class="max-w-7xl mx-auto px-6 py-8">

        <!-- PAGE TITLE -->
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">All Subdivision Tickets</h1>
                <p class="text-sm text-gray-500">Universal queue for all resident complaints and maintenance work orders.</p>
            </div>
            <div class="flex items-center gap-2">
                <button onclick="window.print()" class="text-xs font-semibold text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 px-3.5 py-2 rounded-lg transition-colors shadow-xs flex items-center gap-1.5 cursor-pointer">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231a1.125 1.125 0 01-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-19.126 0C1.068 7.44 0 8.375 0 9.456v6.294A2.25 2.25 0 002.25 18h1.091"></path></svg>
                    Print Report Queue
                </button>
            </div>
        </div>

        <!-- QUICK SUMMARY CARDS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-200">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Total Tickets</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2">42</h3>
                <span class="text-xs text-gray-600 font-semibold bg-gray-100 px-2.5 py-1 rounded-md mt-3 inline-block">Complaints & Maintenance</span>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-200">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Pending</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2">12</h3>
                <span class="text-xs text-amber-700 font-semibold bg-amber-50 border border-amber-200 px-2.5 py-1 rounded-md mt-3 inline-block">Requires Immediate Action</span>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-200">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">In Progress</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2">15</h3>
                <span class="text-xs text-blue-700 font-semibold bg-blue-50 border border-blue-200 px-2.5 py-1 rounded-md mt-3 inline-block">Under Investigation / Repair</span>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-200">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Resolved</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2">15</h3>
                <span class="text-xs text-emerald-700 font-semibold bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded-md mt-3 inline-block">Closed Cases</span>
            </div>
        </div>

        <!-- MASTER TABLE CONTAINER -->
        <div class="bg-white rounded-xl shadow-xs border border-gray-200 overflow-hidden">

            <!-- FILTER CONTROLS BAR -->
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                    
                    <!-- Search Input -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Search Queue</label>
                        <input type="text" placeholder="Search ticket ID, name, address..." class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#2eb83d] bg-white">
                    </div>

                    <!-- Filter Type -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Report Type</label>
                        <select class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:border-[#2eb83d]">
                            <option value="">All Types (Maintenance & Complaints)</option>
                            <option value="maintenance">Maintenance Only</option>
                            <option value="complaint">Complaint Only</option>
                        </select>
                    </div>

                    <!-- Filter Status -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Status</label>
                        <select class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:border-[#2eb83d]">
                            <option value="">All Statuses</option>
                            <option value="Pending">Pending</option>
                            <option value="In Progress">In Progress</option>
                            <option value="Resolved">Resolved</option>
                            <option value="Rejected">Rejected</option>
                        </select>
                    </div>

                    <!-- Filter Urgency -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Urgency Level</label>
                        <select class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:border-[#2eb83d]">
                            <option value="">All Urgencies</option>
                            <option value="Urgent">Urgent</option>
                            <option value="Medium">Medium</option>
                            <option value="Low">Low</option>
                        </select>
                    </div>

                </div>
            </div>

            <!-- TABLE CONTENT -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-200">
                            <th class="py-3.5 px-6">Ticket Ref</th>
                            <th class="py-3.5 px-6">Resident & Contact</th>
                            <th class="py-3.5 px-6">Type & Problem Category</th>
                            <th class="py-3.5 px-6">Urgency</th>
                            <th class="py-3.5 px-6">Submitted Date</th>
                            <th class="py-3.5 px-6">Status</th>
                            <th class="py-3.5 px-6 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-sm">
                        
                        <!-- ROW 1: Maintenance Ticket -->
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="py-4 px-6 font-mono text-xs font-semibold text-gray-800">#TICK-089</td>
                            <td class="py-4 px-6">
                                <div class="font-medium text-gray-900">Juan Dela Cruz</div>
                                <div class="text-xs text-gray-500">Blk 4 Lot 12 &bull; <a href="tel:09123456789" class="hover:underline text-gray-600">09123456789</a></div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-semibold text-gray-800">Maintenance</span>
                                <div class="text-xs text-gray-500">Streetlight Failure (Phase 2 Post 4)</div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="bg-amber-50 text-amber-800 text-xs px-2.5 py-1 rounded-md font-medium border border-amber-200">Urgent</span>
                            </td>
                            <td class="py-4 px-6 text-xs text-gray-500">Oct 13, 2026</td>
                            <td class="py-4 px-6">
                                <span class="bg-amber-100 text-amber-800 text-xs px-2.5 py-1 rounded-full font-semibold border border-amber-200">Pending</span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <button onclick="openMasterModal('#TICK-089', 'Juan Dela Cruz', 'Blk 4 Lot 12', '09123456789', 'Maintenance', 'Streetlight Failure', 'Urgent', 'Streetlight post #4 near Phase 2 park is flickering and completely died out tonight.', 'Pending')" class="text-blue-600 hover:text-blue-800 font-medium text-xs bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-md transition-colors cursor-pointer">Review Ticket</button>
                            </td>
                        </tr>

                        <!-- ROW 2: Complaint Ticket -->
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="py-4 px-6 font-mono text-xs font-semibold text-gray-800">#TICK-088</td>
                            <td class="py-4 px-6">
                                <div class="font-medium text-gray-900">Maria Santos</div>
                                <div class="text-xs text-gray-500">Blk 2 Lot 5 &bull; <a href="tel:09987654321" class="hover:underline text-gray-600">09987654321</a></div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-semibold text-gray-800">Complaint</span>
                                <div class="text-xs text-gray-500">Noise Disturbance (Loud Party)</div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="bg-blue-50 text-blue-700 text-xs px-2.5 py-1 rounded-md font-medium border border-blue-200">Medium</span>
                            </td>
                            <td class="py-4 px-6 text-xs text-gray-500">Oct 12, 2026</td>
                            <td class="py-4 px-6">
                                <span class="bg-blue-100 text-blue-800 text-xs px-2.5 py-1 rounded-full font-semibold border border-blue-200">In Progress</span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <button onclick="openMasterModal('#TICK-088', 'Maria Santos', 'Blk 2 Lot 5', '09987654321', 'Complaint', 'Noise Disturbance', 'Medium', 'Loud karaoke party continuing past 11 PM near Phase 1 clubhouse.', 'In Progress')" class="text-blue-600 hover:text-blue-800 font-medium text-xs bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-md transition-colors cursor-pointer">Review Ticket</button>
                            </td>
                        </tr>

                        <!-- ROW 3: Resolved Ticket -->
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="py-4 px-6 font-mono text-xs font-semibold text-gray-800">#TICK-087</td>
                            <td class="py-4 px-6">
                                <div class="font-medium text-gray-900">Pedro Reyes</div>
                                <div class="text-xs text-gray-500">Blk 7 Lot 3 &bull; <a href="tel:09112223333" class="hover:underline text-gray-600">09112223333</a></div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-semibold text-gray-800">Maintenance</span>
                                <div class="text-xs text-gray-500">Drainage Clog (Canal)</div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="bg-gray-100 text-gray-700 text-xs px-2.5 py-1 rounded-md font-medium border border-gray-200">Low</span>
                            </td>
                            <td class="py-4 px-6 text-xs text-gray-500">Oct 10, 2026</td>
                            <td class="py-4 px-6">
                                <span class="bg-emerald-100 text-emerald-800 text-xs px-2.5 py-1 rounded-full font-semibold border border-emerald-200">Resolved</span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <button onclick="openMasterModal('#TICK-087', 'Pedro Reyes', 'Blk 7 Lot 3', '09112223333', 'Maintenance', 'Drainage Clog', 'Low', 'Debris cleared by HOA maintenance team on Oct 11.', 'Resolved')" class="text-blue-600 hover:text-blue-800 font-medium text-xs bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-md transition-colors cursor-pointer">Review Ticket</button>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

            <!-- TABLE FOOTER / PAGINATION -->
            <div class="px-6 py-4 border-t border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs text-gray-500">
                <span>Showing <strong>3</strong> of <strong>42</strong> total reports</span>
                <div class="flex gap-2">
                    <button class="px-3.5 py-1.5 bg-white border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50 cursor-not-allowed" disabled>Previous</button>
                    <button class="px-3.5 py-1.5 bg-white border border-gray-300 rounded-md hover:bg-gray-50 cursor-pointer">Next</button>
                </div>
            </div>

        </div>

    </main>

    <!-- UNIVERSAL REVIEW & STATUS UPDATE MODAL -->
    <div id="masterModal" class="fixed inset-0 bg-black/50 hidden flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-xl max-w-lg w-full p-6 shadow-xl border border-gray-200">
            
            <div class="flex justify-between items-center border-b border-gray-200 pb-3 mb-4">
                <h3 id="modalTitle" class="font-bold text-lg text-gray-900">Review Ticket Details</h3>
                <button onclick="closeMasterModal()" class="text-gray-400 hover:text-gray-600 font-bold text-lg cursor-pointer">&times;</button>
            </div>

            <form action="update-ticket.php" method="POST" class="space-y-4">
                <input type="hidden" id="modalTicketId" name="ticket_id">

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider">Resident Contact Info</label>
                    <p id="modalResident" class="text-sm font-medium text-gray-900 mt-0.5"></p>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider">Type & Category</label>
                        <p id="modalCategory" class="text-sm font-bold text-gray-800 mt-0.5"></p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider">Urgency Level</label>
                        <div class="mt-0.5">
                            <span id="modalUrgency" class="text-xs font-semibold px-2.5 py-1 rounded-md inline-block"></span>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider">Report Description & Location</label>
                    <p id="modalDescription" class="text-sm text-gray-700 bg-gray-50 p-3 rounded-lg mt-1 border border-gray-200"></p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Update Ticket Status</label>
                    <select id="modalStatusSelect" name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:border-[#2eb83d]">
                        <option value="Pending">Pending Review</option>
                        <option value="In Progress">In Progress (Dispatch / Investigating)</option>
                        <option value="Resolved">Resolved (Completed)</option>
                        <option value="Rejected">Rejected / Invalid</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Admin Resolution Remarks</label>
                    <textarea name="admin_notes" rows="3" placeholder="Enter resolution details or remarks..." class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#2eb83d]"></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-3 border-t border-gray-200">
                    <button type="button" onclick="closeMasterModal()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg cursor-pointer">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-[#5EFB6E] hover:bg-[#4de65d] text-gray-950 text-sm font-semibold rounded-lg cursor-pointer shadow-xs">Save Updates</button>
                </div>
            </form>

        </div>
    </div>

    <!-- JAVASCRIPT FOR SIDEBAR & MODAL -->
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

        function openMasterModal(id, name, address, contact, type, category, urgency, description, status) {
            document.getElementById('modalTicketId').value = id;
            document.getElementById('modalTitle').textContent = `Review Ticket: ${id}`;
            document.getElementById('modalResident').textContent = `${name} (${address}) • Phone: ${contact}`;
            document.getElementById('modalCategory').textContent = `${type} - ${category}`;
            document.getElementById('modalDescription').textContent = description;
            
            const urgencyBadge = document.getElementById('modalUrgency');
            urgencyBadge.textContent = urgency;
            if (urgency === 'Urgent') {
                urgencyBadge.className = 'text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200 px-2.5 py-1 rounded-md';
            } else if (urgency === 'Medium') {
                urgencyBadge.className = 'text-xs font-semibold bg-blue-50 text-blue-800 border border-blue-200 px-2.5 py-1 rounded-md';
            } else {
                urgencyBadge.className = 'text-xs font-semibold bg-gray-100 text-gray-700 border border-gray-200 px-2.5 py-1 rounded-md';
            }

            document.getElementById('modalStatusSelect').value = status;
            document.getElementById('masterModal').classList.remove('hidden');
        }

        function closeMasterModal() {
            document.getElementById('masterModal').classList.add('hidden');
        }
    </script>
</body>
</html>