<?php
session_start();

// Enforce Admin Authentication Guard

// Include Top Navigation Bar
include 'includes/admin_nav.php';
?>

    <!-- MAIN DASHBOARD CONTENT -->
    <main class="max-w-7xl mx-auto px-6 py-8">
        
        <!-- Page Title & Quick Status -->
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Dashboard Overview</h1>
                <p class="text-sm text-gray-500">Welcome back, <?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?>! Live overview of subdivision reports.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="user.php" target="_blank" class="text-xs font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 px-3 py-2 rounded-lg transition-colors flex items-center gap-1.5 border border-gray-300">
                    <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"></path></svg>
                    View Resident Portal
                </a>
                <a href="logout.php" class="text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 px-3 py-2 rounded-lg transition-colors border border-red-200">
                    Log Out
                </a>
            </div>
        </div>

        <!-- Stats Grid Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Card 1: Pending Complaints -->
            <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-200 relative overflow-hidden">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Pending Reports</p>
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-pulse"></span>
                </div>
                <h3 class="text-3xl font-bold text-gray-900 mt-2">12</h3>
                <span class="text-xs text-amber-700 font-medium bg-amber-50 border border-amber-200/60 px-2.5 py-1 rounded-md mt-3 inline-block">Requires Immediate Action</span>
            </div>

            <!-- Card 2: Active Maintenance -->
            <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-200">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Active Maintenance</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2">5</h3>
                <span class="text-xs text-blue-700 font-medium bg-blue-50 border border-blue-200/60 px-2.5 py-1 rounded-md mt-3 inline-block">Work Orders In Progress</span>
            </div>

            <!-- Card 3: Resolved Total -->
            <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-200">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Resolved This Month</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2">48</h3>
                <span class="text-xs text-emerald-700 font-medium bg-emerald-50 border border-emerald-200/60 px-2.5 py-1 rounded-md mt-3 inline-block">+14% completion efficiency</span>
            </div>
        </div>

        <!-- Recent Tickets Table Section -->
        <div class="bg-white rounded-xl shadow-xs border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h3 class="font-bold text-gray-900">Recent Community Reports</h3>
                    <p class="text-xs text-gray-500">Latest tickets submitted by residents via the public report form.</p>
                </div>
                <a href="admin_tickets.php" class="text-xs font-semibold text-[#2eb83d] hover:text-[#259b33] transition-colors self-start sm:self-auto">View All Tickets &rarr;</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-200">
                            <th class="py-3 px-6">Ticket ID</th>
                            <th class="py-3 px-6">Resident & Contact</th>
                            <th class="py-3 px-6">Type & Issue</th>
                            <th class="py-3 px-6">Submitted</th>
                            <th class="py-3 px-6">Status</th>
                            <th class="py-3 px-6 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-sm">
                        <!-- Sample Row 1 -->
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="py-4 px-6 font-mono text-xs font-semibold text-gray-700">#TICK-089</td>
                            <td class="py-4 px-6">
                                <div class="font-medium text-gray-900">Juan Dela Cruz</div>
                                <div class="text-xs text-gray-500">Blk 4 Lot 12 &bull; <a href="tel:09123456789" class="hover:underline text-gray-600">09123456789</a></div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-medium text-gray-800">Maintenance</span>
                                <div class="text-xs text-gray-500">Streetlight Failure</div>
                            </td>
                            <td class="py-4 px-6 text-xs text-gray-500">Oct 13, 2026</td>
                            <td class="py-4 px-6">
                                <span class="bg-amber-100 text-amber-800 text-xs px-2.5 py-1 rounded-full font-semibold border border-amber-200">Pending</span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <button class="text-blue-600 hover:text-blue-800 font-medium text-xs bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-md transition-colors cursor-pointer">Review Ticket</button>
                            </td>
                        </tr>

                        <!-- Sample Row 2 -->
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="py-4 px-6 font-mono text-xs font-semibold text-gray-700">#TICK-088</td>
                            <td class="py-4 px-6">
                                <div class="font-medium text-gray-900">Maria Santos</div>
                                <div class="text-xs text-gray-500">Blk 2 Lot 5 &bull; <a href="tel:09987654321" class="hover:underline text-gray-600">09987654321</a></div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-medium text-gray-800">Complaint</span>
                                <div class="text-xs text-gray-500">Noise Disturbance</div>
                            </td>
                            <td class="py-4 px-6 text-xs text-gray-500">Oct 12, 2026</td>
                            <td class="py-4 px-6">
                                <span class="bg-blue-100 text-blue-800 text-xs px-2.5 py-1 rounded-full font-semibold border border-blue-200">In Progress</span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <button class="text-blue-600 hover:text-blue-800 font-medium text-xs bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-md transition-colors cursor-pointer">Review Ticket</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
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