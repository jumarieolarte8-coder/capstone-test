<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SubdiGuard - Resident Portal</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">

    <!-- Top Navigation Bar (Identical design to the Admin Panel with #5EFB6E Jade Green) -->
    <header class="flex justify-between items-center bg-[#5EFB6E] px-8 py-4 shadow-sm border-b border-emerald-600/20">
        
        <!-- Left Side: Project Title / Brand -->
        <a href="user.php" class="text-xl font-bold text-gray-900 tracking-tight flex items-center gap-2">
            <span>SubdiGuard</span>
            <span class="text-xs bg-gray-900 text-[#5EFB6E] px-2 py-0.5 rounded-full font-mono">RESIDENT</span>
        </a>

        <!-- Right Side Container: Desktop Navigation Buttons and Burger Icon -->
        <div class="flex items-center gap-4">
            
            <!-- Desktop Buttons (Hidden on mobile screens, visible on medium screens and up) -->
            <div class="hidden md:flex gap-4">
                <button type="button" class="bg-white text-gray-800 px-4 py-2 text-sm font-medium rounded-md hover:bg-gray-100 transition-colors cursor-pointer shadow-xs">
                    Complaints
                </button>
                <button type="button" class="bg-white text-gray-800 px-4 py-2 text-sm font-medium rounded-md hover:bg-gray-100 transition-colors cursor-pointer shadow-xs">
                    Maintenance
                </button>
            </div>

            <!-- Burger Menu Button: Toggles the sidebar open and closed -->
            <button type="button" onclick="toggleSidebar()" class="p-2 rounded-md text-gray-900 hover:bg-emerald-500/30 transition-colors cursor-pointer focus:outline-none" aria-label="Toggle Menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>

    </header>

    <!-- SIDEBAR OVERLAY: Dark transparent background behind the sidebar -->
    <div id="overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black/50 hidden z-40 transition-opacity"></div>

    <!-- SIDEBAR PANEL: Slides in from the right side -->
    <aside id="sidebar" class="fixed top-0 right-0 h-full w-80 bg-white shadow-2xl z-50 transform translate-x-full transition-transform duration-300 ease-in-out flex flex-col">
        
        <!-- Sidebar Header: Title and Close Button -->
        <div class="flex justify-between items-center px-6 py-4 border-b border-gray-200">
            <span class="font-bold text-gray-900 text-lg">Menu</span>
            <button type="button" onclick="toggleSidebar()" class="p-2 rounded-md text-gray-500 hover:bg-gray-100 transition-colors cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Sidebar Body Content -->
        <div class="p-6 flex flex-col gap-6">
            
            <!-- TOP SECTION: Account Actions / Authentication Links -->
            <?php $navLoggedIn = !empty($_SESSION['resident_logged_in']); ?>
            <div class="flex flex-col gap-3 pb-6 border-b border-gray-200">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Account</span>

                <?php if ($navLoggedIn): ?>
                    <span class="text-sm text-gray-600">Signed in as <strong class="text-gray-900"><?= htmlspecialchars($_SESSION['resident_name'] ?? 'Resident') ?></strong></span>
                    <a href="my_reports.php" class="text-[#2eb83d] font-semibold underline hover:text-emerald-700 transition-colors cursor-pointer w-fit">
                        My Ticket History
                    </a>
                <?php else: ?>
                    <!-- Sign Up Link -->
                    <a href="signup.php" class="text-[#2eb83d] font-semibold underline hover:text-emerald-700 transition-colors cursor-pointer w-fit">
                        Sign Up
                    </a>

                    <!-- Already have an account? Login Link -->
                    <a href="resident_auth.php" class="text-sm text-gray-600 hover:text-gray-900 transition-colors w-fit">
                        Already have an account? <span class="text-[#2eb83d] underline font-medium">Login</span>
                    </a>
                <?php endif; ?>
            </div>

            <!-- MIDDLE SECTION: Resident Community Quick Links (Including Brgy Map, Staffs, and FAQs) -->
            <div class="flex flex-col gap-2">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Community Info</span>
                <a href="user.php" class="text-left text-gray-900 font-semibold bg-gray-100 py-2 px-3 rounded-md">Submit Report</a>
                <?php if (!empty($navLoggedIn)): ?>
                <a href="my_reports.php" class="text-left text-gray-700 font-medium py-2 px-3 rounded-md hover:bg-gray-50 transition-colors">My Tickets</a>
                <?php endif; ?>
                <a href="brgy-map.php" class="text-left text-gray-700 font-medium py-2 px-3 rounded-md hover:bg-gray-50 transition-colors">Brgy Map</a>
                <a href="brgy-staffs.php" class="text-left text-gray-700 font-medium py-2 px-3 rounded-md hover:bg-gray-50 transition-colors">Brgy Staffs</a>
                <a href="brgy-faqs.php" class="text-left text-gray-700 font-medium py-2 px-3 rounded-md hover:bg-gray-50 transition-colors">Brgy FAQs</a>
            </div>

            <!-- BOTTOM SECTION: Navigation Links for Mobile & Logout -->
            <div class="flex flex-col gap-2 mt-auto pt-4 border-t border-gray-200">
                <div class="flex flex-col gap-2 md:hidden mb-2">
                    <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Navigation</span>
                    <button type="button" class="text-left text-gray-700 font-medium py-2 px-3 rounded-md hover:bg-gray-100 transition-colors cursor-pointer">
                        Complaints
                    </button>
                    <button type="button" class="text-left text-gray-700 font-medium py-2 px-3 rounded-md hover:bg-gray-100 transition-colors cursor-pointer">
                        Maintenance
                    </button>
                </div>
                
                <!-- Logout Button (only when signed in) -->
                <?php if ($navLoggedIn): ?>
                <a href="logout.php" class="text-red-600 font-semibold text-sm hover:underline w-fit">
                    Log out
                </a>
                <?php endif; ?>
            </div>

        </div>
    </aside>

    <!-- JAVASCRIPT: Handles opening and closing the sidebar + dark overlay -->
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