<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SubdiGuard - Maintenance Portal</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">

    <!-- TOP NAVIGATION BAR -->
    <header class="flex justify-between items-center bg-[#5EFB6E] px-8 py-4 shadow-sm border-b border-emerald-600/20">

        <!-- Project Title / Brand -->
        <a href="maintenance.php" class="text-xl font-bold text-gray-900 tracking-tight flex items-center gap-2">
            <span>SubdiGuard</span>
            <span class="text-xs bg-gray-900 text-[#5EFB6E] px-2 py-0.5 rounded-full font-mono">MAINTENANCE</span>
        </a>

        <!-- Profile / Burger Menu -->
        <div class="flex items-center gap-4">
            <div class="flex items-center gap-2">
                <span class="text-sm font-medium text-gray-900"><?= htmlspecialchars($_SESSION['maintenance_name'] ?? 'Maintenance Staff') ?></span>
            </div>

            <!-- Burger Menu -->
            <button type="button" onclick="toggleSidebar()" class="p-2 rounded-md text-gray-900 hover:bg-emerald-500/30 transition-colors cursor-pointer focus:outline-none" aria-label="Toggle Menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </header>

    <!-- SIDEBAR OVERLAY -->
    <div id="overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black/50 hidden z-40 transition-opacity"></div>

    <!-- SIDEBAR PANEL -->
    <aside id="sidebar" class="fixed top-0 right-0 h-full w-80 bg-white shadow-2xl z-50 transform translate-x-full transition-transform duration-300 ease-in-out flex flex-col">

        <!-- Sidebar Header -->
        <div class="flex justify-between items-center px-6 py-4 border-b border-gray-200">
            <span class="font-bold text-gray-900 text-lg">Maintenance Menu</span>
            <button type="button" onclick="toggleSidebar()" class="p-2 rounded-md text-gray-500 hover:bg-gray-100 transition-colors cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Sidebar Body -->
        <div class="p-6 flex flex-col gap-6">

            <div class="flex flex-col gap-2">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Work</span>

                <a href="maintenance.php" class="text-left text-gray-900 font-semibold bg-gray-100 py-2 px-3 rounded-md">
                    My Work Orders
                </a>
            </div>

            <!-- Account / Logout -->
            <div class="flex flex-col gap-3 pt-4 border-t border-gray-200 mt-auto">
                <a href="logout.php" class="text-red-600 font-semibold text-sm hover:underline w-fit">
                    Log out
                </a>
            </div>

        </div>
    </aside>

    <!-- JAVASCRIPT FOR SIDEBAR TOGGLE -->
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
