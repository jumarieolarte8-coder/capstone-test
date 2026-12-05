<?php
// Include the administrative navigation header
include 'includes/admin_nav.php';
?>

    <!-- MAIN CONTENT: Maintenance Management -->
    <main class="max-w-7xl mx-auto px-6 py-8">

        <!-- PAGE TITLE -->
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">
                Manage Maintenance
            </h1>
            <p class="text-sm text-gray-500">
                Oversee subdivision infrastructure repairs, streetlight fixes, and facility upkeep tickets.
            </p>
        </div>

        <!-- MAINTENANCE STATISTICS SUMMARY -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-200">
                <p class="text-sm font-medium text-gray-500">Total Maintenance</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2">18</h3>
                <span class="text-xs text-gray-600 font-semibold bg-gray-100 px-2.5 py-1 rounded-md mt-3 inline-block">All infrastructure reports</span>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-200">
                <p class="text-sm font-medium text-gray-500">Pending Inspection</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2">5</h3>
                <span class="text-xs text-amber-700 font-semibold bg-amber-50 border border-amber-200 px-2.5 py-1 rounded-md mt-3 inline-block">Needs Site Visit</span>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-200">
                <p class="text-sm font-medium text-gray-500">Repairs In Progress</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2">8</h3>
                <span class="text-xs text-blue-700 font-semibold bg-blue-50 border border-blue-200 px-2.5 py-1 rounded-md mt-3 inline-block">Crew Dispatched</span>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-200">
                <p class="text-sm font-medium text-gray-500">Fixed / Resolved</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2">5</h3>
                <span class="text-xs text-emerald-700 font-semibold bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded-md mt-3 inline-block">Completed This Month</span>
            </div>
        </div>

        <!-- MAINTENANCE MANAGEMENT SECTION -->
        <div class="bg-white rounded-xl shadow-xs border border-gray-200 overflow-hidden">

            <!-- SECTION HEADER -->
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <div>
                    <h3 class="font-bold text-gray-900">Infrastructure & Facility Tickets</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Filterable view of all reported utility and structural issues.</p>
                </div>
            </div>

            <!-- FILTERS BAR -->
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    
                    <!-- Search Input -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Search</label>
                        <input type="text" placeholder="Search ticket ID, street, resident..." class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#2eb83d] bg-white">
                    </div>

                    <!-- Status Filter -->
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

                    <!-- Category Filter -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Infrastructure Category</label>
                        <select class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:border-[#2eb83d]">
                            <option value="">All Categories</option>
                            <option value="Drainage">Drainage & Canals</option>
                            <option value="Electricity">Streetlights & Power</option>
                            <option value="Water">Water Supply & Leaks</option>
                            <option value="Road">Road / Pavement Damage</option>
                            <option value="Facility">Clubhouse / Park Facility</option>
                        </select>
                    </div>

                </div>
            </div>

            <!-- MAINTENANCE TABLE -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-200">
                            <th class="py-3 px-6">Ticket ID</th>
                            <th class="py-3 px-6">Resident & Contact</th>
                            <th class="py-3 px-6">Infrastructure Issue</th>
                            <th class="py-3 px-6">Urgency</th>
                            <th class="py-3 px-6">Date</th>
                            <th class="py-3 px-6">Status</th>
                            <th class="py-3 px-6 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-sm">
                        
                        <!-- MAINTENANCE ROW 1 -->
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="py-4 px-6 font-mono text-xs font-semibold text-gray-800">#MAINT-041</td>
                            <td class="py-4 px-6">
                                <div class="font-medium text-gray-900">Juan Dela Cruz</div>
                                <div class="text-xs text-gray-500">Blk 4 Lot 12 &bull; <a href="tel:09123456789" class="hover:underline">09123456789</a></div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-medium text-gray-800">Streetlight Failure</span>
                                <div class="text-xs text-gray-500">Phase 2 Post 4</div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="bg-amber-50 text-amber-800 text-xs px-2 py-0.5 rounded font-medium border border-amber-200">Urgent</span>
                            </td>
                            <td class="py-4 px-6 text-xs text-gray-500">Oct 13, 2026</td>
                            <td class="py-4 px-6">
                                <span class="bg-amber-100 text-amber-800 text-xs px-2.5 py-1 rounded-full font-semibold border border-amber-200">Pending</span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <button onclick="openMaintModal('#MAINT-041', 'Juan Dela Cruz', 'Blk 4 Lot 12', '09123456789', 'Streetlight Failure (Phase 2 Post 4)', 'Urgent', 'Streetlight post is flickering and completely out, causing a dark hazard spot.', 'Pending')" class="text-blue-600 hover:text-blue-800 font-medium text-xs bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-md transition-colors cursor-pointer">Dispatch / Review</button>
                            </td>
                        </tr>

                        <!-- MAINTENANCE ROW 2 -->
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="py-4 px-6 font-mono text-xs font-semibold text-gray-800">#MAINT-040</td>
                            <td class="py-4 px-6">
                                <div class="font-medium text-gray-900">Maria Santos</div>
                                <div class="text-xs text-gray-500">Blk 2 Lot 5 &bull; <a href="tel:09987654321" class="hover:underline">09987654321</a></div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-medium text-gray-800">Drainage Clog</span>
                                <div class="text-xs text-gray-500">Phase 1 Canal Overflow</div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="bg-blue-50 text-blue-700 text-xs px-2 py-0.5 rounded font-medium border border-blue-200">Medium</span>
                            </td>
                            <td class="py-4 px-6 text-xs text-gray-500">Oct 11, 2026</td>
                            <td class="py-4 px-6">
                                <span class="bg-blue-100 text-blue-800 text-xs px-2.5 py-1 rounded-full font-semibold border border-blue-200">In Progress</span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <button onclick="openMaintModal('#MAINT-040', 'Maria Santos', 'Blk 2 Lot 5', '09987654321', 'Drainage Clog (Phase 1 Canal Overflow)', 'Medium', 'Drainage canal is blocked with debris causing slight overflow during light rain.', 'In Progress')" class="text-blue-600 hover:text-blue-800 font-medium text-xs bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-md transition-colors cursor-pointer">Dispatch / Review</button>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

            <!-- TABLE FOOTER -->
            <div class="px-6 py-4 border-t border-gray-200 flex justify-between items-center text-xs text-gray-500">
                <span>Showing <strong>2</strong> of <strong>18</strong> maintenance reports</span>
                <div class="flex gap-2">
                    <button class="px-3 py-1.5 bg-white border border-gray-300 rounded-md hover:bg-gray-100 disabled:opacity-50" disabled>Previous</button>
                    <button class="px-3 py-1.5 bg-white border border-gray-300 rounded-md hover:bg-gray-100">Next</button>
                </div>
            </div>

        </div>

    </main>

    <!-- MAINTENANCE REVIEW & CREW DISPATCH MODAL -->
    <div id="maintModal" class="fixed inset-0 bg-black/50 hidden flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-xl max-w-lg w-full p-6 shadow-xl border border-gray-200">
            
            <div class="flex justify-between items-center border-b border-gray-200 pb-3 mb-4">
                <h3 id="modalTitle" class="font-bold text-lg text-gray-900">Manage Maintenance Ticket</h3>
                <button onclick="closeMaintModal()" class="text-gray-400 hover:text-gray-600 font-bold text-lg">&times;</button>
            </div>

            <form action="update-maintenance.php" method="POST" class="space-y-4">
                <input type="hidden" id="modalTicketId" name="ticket_id">

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider">Resident & Location</label>
                    <p id="modalResident" class="text-sm font-medium text-gray-900 mt-0.5"></p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider">Issue Details</label>
                    <p id="modalCategory" class="text-sm font-semibold text-emerald-700 mt-0.5"></p>
                    <p id="modalDescription" class="text-sm text-gray-700 bg-gray-50 p-3 rounded-lg mt-1 border border-gray-200"></p>
                </div>

                <!-- ASSIGN CREW (Unique feature for maintenance dispatch) -->
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Assign Maintenance Crew</label>
                    <select name="assigned_crew" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:border-[#2eb83d]">
                        <option value="">-- Unassigned --</option>
                        <option value="Team Alpha (Electrical & Lighting)">Team Alpha (Electrical & Lighting)</option>
                        <option value="Team Bravo (Plumbing & Drainage)">Team Bravo (Plumbing & Drainage)</option>
                        <option value="Team Charlie (Roads & Facilities)">Team Charlie (Roads & Facilities)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Update Status</label>
                    <select id="modalStatusSelect" name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:border-[#2eb83d]">
                        <option value="Pending">Pending Inspection</option>
                        <option value="In Progress">Crew Dispatched / In Progress</option>
                        <option value="Resolved">Fixed / Resolved</option>
                        <option value="Rejected">Rejected / Invalid</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Repair Notes / Action Taken</label>
                    <textarea name="admin_notes" rows="3" placeholder="Enter materials used or repair status..." class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#2eb83d]"></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-3 border-t border-gray-200">
                    <button type="button" onclick="closeMaintModal()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg cursor-pointer">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-[#5EFB6E] hover:bg-[#4de65d] text-gray-950 text-sm font-semibold rounded-lg cursor-pointer shadow-xs">Save Maintenance Update</button>
                </div>
            </form>

        </div>
    </div>

    <!-- JAVASCRIPT FOR MODAL & SIDEBAR -->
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

        function openMaintModal(id, name, address, contact, category, urgency, description, status) {
            document.getElementById('modalTicketId').value = id;
            document.getElementById('modalTitle').textContent = `Manage Ticket: ${id}`;
            document.getElementById('modalResident').textContent = `${name} (${address}) • Phone: ${contact}`;
            document.getElementById('modalCategory').textContent = category;
            document.getElementById('modalDescription').textContent = description;
            document.getElementById('modalStatusSelect').value = status;
            document.getElementById('maintModal').classList.remove('hidden');
        }

        function closeMaintModal() {
            document.getElementById('maintModal').classList.add('hidden');
        }
    </script>
</body>
</html>