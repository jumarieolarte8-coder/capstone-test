<?php
session_start();
require_once 'includes/audit_log.php';

// If admin is already logged in, redirect directly to dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!empty($username) && !empty($password)) {
        // Hardcoded Test Credentials for Local Development
        if ($username === 'admin' && $password === 'admin123') {
            session_regenerate_id(true);
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = 'Admin';
            log_audit('LOGIN', 'session', null, 'Administrator signed in.');
            header("Location: admin.php");
            exit;
        } else {
            $error = 'Invalid username or password.';
            log_audit('LOGIN_FAILED', 'session', null, 'Invalid credentials entered.', 'failed', $username);
        }
    } else {
        $error = 'Please fill in all required fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SubdiGuard - Admin Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-6">

    <div class="max-w-md w-full bg-white rounded-xl shadow-xs border border-gray-200 p-8">
        
        <!-- Header / Brand -->
        <div class="mb-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-lg bg-[#5EFB6E] flex items-center justify-center font-bold text-gray-950 text-lg shadow-xs">
                    SG
                </div>
                <span class="text-xl font-bold text-gray-900 tracking-tight">SubdiGuard</span>
            </div>
            <h1 class="text-xl font-bold text-gray-900">Admin Portal Sign In</h1>
            <p class="text-xs text-gray-500 mt-1">Enter your credentials to manage subdivision reports and ticketing.</p>
        </div>

        <!-- Error Alert -->
        <?php if (!empty($error)): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 text-xs rounded-lg p-3 mb-5">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <!-- Login Form -->
        <form action="admin_login.php" method="POST" class="space-y-4">
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                <input type="text" name="username" required placeholder="admin" class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#2eb83d]">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required placeholder="••••••••" class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#2eb83d]">
            </div>

            <button type="submit" class="w-full bg-[#5EFB6E] text-gray-950 font-semibold py-3 px-6 rounded-lg hover:bg-[#4de65d] transition-colors cursor-pointer shadow-xs mt-2">
                Sign In to Dashboard
            </button>

        </form>

        <div class="mt-6 text-center text-xs text-gray-400">
            &copy; <?= date('Y') ?> SubdiGuard. All rights reserved.
        </div>

    </div>

</body>
</html>