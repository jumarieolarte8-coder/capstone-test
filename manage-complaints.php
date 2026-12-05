<?php
// 1. Include database connection config if needed later
// require_once 'config/database.php';

// 2. Include the modular top navigation header
include 'includes/admin_nav.php';
?>

    <!-- MAIN CONTENT -->
    <main class="max-w-7xl mx-auto px-6 py-8">

        <!-- PAGE TITLE -->
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">
                Manage Complaints
            </h1>
            <p class="text-sm text-gray-500">
                Review, track, and manage complaints submitted by residents.
            </p>
        </div>

        <!-- COMPLAINT STATISTICS -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-200">
                <p class="text-sm font-medium text-gray-500">Total Complaints</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2">24</h3>
                <span class="text-xs text-gray-600 font-semibold bg-gray-100 px-2 py-1 rounded mt-3 inline-block">All complaints</span>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-200">
                <p class="text-sm font-medium text-gray-500">Pending</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2">8</h3>
                <span class="text-xs text-amber-600 font-semibold bg-amber-50 px-2 py-1 rounded mt-3 inline-block">Requires Action</span>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-200">
                <p class="text-sm font-medium text-gray-500">In Progress</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2">10</h3>
                <span class="text-xs text-blue-600 font-semibold bg-blue-50 px-2 py-1 rounded mt-3 inline-block">Being Reviewed</span>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-200">
                <p class="text-sm font-medium text-gray-500">Resolved</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2">6</h3>
                <span class="text-xs text-emerald-600 font-semibold bg-emerald-50 px-2 py-1 rounded mt-3 inline-block">Completed</span>
            </div>
        </div>

        <!-- COMPLAINT MANAGEMENT SECTION -->
        <div class="bg-white rounded-xl shadow-xs border border-gray-200 overflow-hidden">

            <!-- SECTION HEADER -->
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="font-bold text-gray-900">Resident Complaints</h3>
                <p class="text-sm text-gray-500 mt-1">View and manage submitted complaints.</p>
            </div>

            <!-- FILTERS -->
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Search</label>
                        <input type="text" placeholder="Search complaints..." class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#5EFB6E] focus:border-transparent bg-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Status</label>
                        <select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#5EFB6E] focus:border-transparent">
                            <option>All Statuses</option>
                            <option>Pending</option>
                            <option>In Progress</option>
                            <option>Resolved</option>
                            <option>Rejected</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Category</label>
                        <select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#5EFB6E] focus:border-transparent">
                            <option>All Categories</option>
                            <option>Noise Disturbance</option>
                            <option>Parking</option>
                            <option>Security</option>
                            <option>Property Damage</option>
                            <option>Other</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- COMPLAINT TABLE -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-200">
                            <th class="py-3 px-6">Complaint ID</th>
                            <th class="py-3 px-6">Resident & Contact</th>
                            <th class="py-3 px-6">Category</th>
                            <th class="py-3 px-6">Date Submitted</th>
                            <th class="py-3 px-6">Status</th>
                            <th class="py-3 px-6">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-sm">
                        
                        <!-- COMPLAINT 001 -->
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-4 px-6 font-mono text-xs font-semibold text-gray-700">#COMP-001</td>
                            <td class="py-4 px-6">
                                <div class="font-medium text-gray-900">Juan Dela Cruz</div>
                                <div class="text-xs text-gray-500">Blk 4 Lot 12 &bull; 09123456789</div>
                            </td>
                            <td class="py-4 px-6 text-gray-600">Noise Disturbance</td>
                            <td class="py-4 px-6 text-gray-600">Oct 8, 2026</td>
                            <td class="py-4 px-6">
                                <span class="bg-amber-100 text-amber-800 text-xs px-2.5 py-1 rounded-full font-semibold">Pending</span>
                            </td>
                            <td class="py-4 px-6">
                                <button onclick="openReviewModal('#COMP-001', 'Juan Dela Cruz', 'Blk 4 Lot 12', '09123456789', 'Noise Disturbance', 'Loud karaoke party continuing past 11 PM near Phase 2 park.', 'Pending')" class="text-blue-600 hover:underline font-medium cursor-pointer">Review</button>
                            </td>
                        </tr>

                        <!-- COMPLAINT 002 -->
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-4 px-6 font-mono text-xs font-semibold text-gray-700">#COMP-002</td>
                            <td class="py-4 px-6">
                                <div class="font-medium text-gray-900">Maria Santos</div>
                                <div class="text-xs text-gray-500">Blk 2 Lot 5 &bull; 09987654321</div>
                            </td>
                            <td class="py-4 px-6 text-gray-600">Parking</td>
                            <td class="py-4 px-6 text-gray-600">Oct 7, 2026</td>
                            <td class="py-4 px-6">
                                <span class="bg-blue-100 text-blue-800 text-xs px-2.5 py-1 rounded-full font-semibold">In Progress</span>
                            </td>
                            <td class="py-4 px-6">
                                <button onclick="openReviewModal('#COMP-002', 'Maria Santos', 'Blk 2 Lot 5', '09987654321', 'Parking', 'Vehicle parked blocking our driveway since morning.', 'In Progress')" class="text-blue-600 hover:underline font-medium cursor-pointer">Review</button>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

            <!-- TABLE FOOTER -->
            <div class="px-6 py-4 border-t border-gray-200 flex justify-between items-center">
                <p class="text-sm text-gray-500">Showing 2 of 24 complaints</p>
                <div class="flex gap-2">
                    <button class="px-3 py-2 text-sm border border-gray-300 rounded-md text-gray-500 hover:bg-gray-50 cursor-pointer">Previous</button>
                    <button class="px-3 py-2 text-sm border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 cursor-pointer">Next</button>
                </div>
            </div>

        </div>

    </main>

    <!-- REVIEW & UPDATE MODAL (Missing Feature Added) -->
    <div id="reviewModal" class="fixed inset-0 bg-black/50 hidden flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-xl max-w-lg w-full p-6 shadow-xl border border-gray-200">
            
            <div class="flex justify-between items-center border-b border-gray-200 pb-3 mb-4">
                <h3 id="modalTitle" class="font-bold text-lg text-gray-900">Review Complaint</h3>
                <button onclick="closeReviewModal()" class="text-gray-400 hover:text-gray-600 font-bold text-lg">&times;</button>
            </div>

            <form action="update-complaint.php" method="POST" class="space-y-4">
                <input type="hidden" id="modalComplaintId" name="complaint_id">

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider">Resident Details</label>
                    <p id="modalResident" class="text-sm font-medium text-gray-900 mt-0.5"></p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider">Category & Description</label>
                    <p id="modalCategory" class="text-sm font-semibold text-emerald-700 mt-0.5"></p>
                    <p id="modalDescription" class="text-sm text-gray-700 bg-gray-50 p-3 rounded-lg mt-1 border border-gray-200"></p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Update Status</label>
                    <select id="modalStatusSelect" name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#5EFB6E]">
                        <option value="Pending">Pending</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Resolved">Resolved</option>
                        <option value="Rejected">Rejected</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Admin Notes / Resolution Remarks</label>
                    <textarea name="admin_notes" rows="3" placeholder="Add remarks for clarification or action taken..." class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#5EFB6E]"></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-3 border-t border-gray-200">
                    <button type="button" onclick="closeReviewModal()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg cursor-pointer">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-[#5EFB6E] hover:bg-[#4de65d] text-gray-950 text-sm font-semibold rounded-lg cursor-pointer shadow-xs">Save Changes</button>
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

        function openReviewModal(id, name, address, contact, category, description, status) {
            document.getElementById('modalComplaintId').value = id;
            document.getElementById('modalTitle').textContent = `Review Complaint: ${id}`;
            document.getElementById('modalResident').textContent = `${name} (${address}) • Contact: ${contact}`;
            document.getElementById('modalCategory').textContent = category;
            document.getElementById('modalDescription').textContent = description;
            document.getElementById('modalStatusSelect').value = status;
            document.getElementById('reviewModal').classList.remove('hidden');
        }

        function closeReviewModal() {
            document.getElementById('reviewModal').classList.add('hidden');
        }
    </script>
</body>
</html>