<?php
session_start();
require_once 'includes/audit_log.php';

if (!empty($_SESSION['maintenance_logged_in'])) {
    header("Location: maintenance.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!empty($username) && !empty($password)) {
        // Hardcoded test credentials (front-end only). TODO(DB): look up user with role = 'maintenance' + password_verify()
        $testAccounts = [
            'pedro' => ['id' => 1, 'name' => 'Pedro Reyes'],
            'luis'  => ['id' => 2, 'name' => 'Luis Garcia'],
            'ramon' => ['id' => 3, 'name' => 'Ramon Cruz'],
        ];

        if (isset($testAccounts[$username]) && $password === 'maint123') {
            session_regenerate_id(true);
            $_SESSION['maintenance_logged_in'] = true;
            $_SESSION['maintenance_staff_id']  = $testAccounts[$username]['id'];
            $_SESSION['maintenance_name']      = $testAccounts[$username]['name'];
            log_audit('LOGIN', 'session', null, 'Maintenance personnel signed in.');
            header("Location: maintenance.php");
            exit;
        } else {
            $error = 'Invalid username or password.';
            log_audit('LOGIN_FAILED', 'session', null, 'Invalid maintenance credentials entered.', 'failed', $username);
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
    <title>SubdiGuard - Maintenance Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-6">

    <div class="max-w-md w-full bg-white rounded-xl shadow-xs border border-gray-200 p-8">

        <div class="mb-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-lg bg-[#5EFB6E] flex items-center justify-center font-bold text-gray-950 text-lg shadow-xs">SG</div>
                <span class="text-xl font-bold text-gray-900 tracking-tight">SubdiGuard</span>
            </div>
            <h1 class="text-xl font-bold text-gray-900">Maintenance Portal Sign In</h1>
            <p class="text-xs text-gray-500 mt-1">Sign in to view and update the work orders assigned to you.</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 text-xs rounded-lg p-3 mb-5"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="maintenance_login.php" method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                <input type="text" name="username" required placeholder="pedro" class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#2eb83d]">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required placeholder="••••••••" class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#2eb83d]">
            </div>
            <button type="submit" class="w-full bg-[#5EFB6E] text-gray-950 font-semibold py-3 px-6 rounded-lg hover:bg-[#4de65d] transition-colors cursor-pointer shadow-xs mt-2">
                Sign In to Work Orders
            </button>
        </form>

        <div class="mt-6 text-center text-xs text-gray-400">
            &copy; <?= date('Y') ?> SubdiGuard. All rights reserved.
        </div>
    </div>

</body>
</html>
