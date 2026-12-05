<?php
session_start();

// Redirect to resident dashboard if already logged in
if (isset($_SESSION['resident_logged_in']) && $_SESSION['resident_logged_in'] === true) {
    header("Location: my_reports.php");
    exit;
}

$error = '';
$success = '';

if (isset($_GET['registered'])) {
    $success = 'Registration submitted! You can sign in once the HOA verifies your Block & Lot.';
}

// Handle Login Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_login'])) {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!empty($email) && !empty($password)) {
        /* PDO Database Check:
        $stmt = $pdo->prepare("SELECT * FROM residents WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            if ($user['status'] === 'pending')  { $error = 'Your account is still waiting for Block & Lot verification.'; }
            elseif ($user['status'] === 'rejected' || $user['status'] === 'inactive') { $error = 'This account cannot sign in. Please contact the HOA office.'; }
            else { ...set session and redirect... }
        }
        */
        // Temporary test login logic
        if ($email === 'juan@gmail.com' && $password === 'password123') {
            $_SESSION['resident_logged_in'] = true;
            $_SESSION['resident_id'] = 1;
            $_SESSION['resident_name'] = 'Juan Dela Cruz';
            $_SESSION['resident_contact'] = '09123456789';
            $_SESSION['resident_address'] = 'Blk 4 Lot 12 Phase 2';
            header("Location: user.php");
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    } else {
        $error = 'Please fill in all login fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SubdiGuard - Resident Access</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-6">

    <div class="max-w-md w-full bg-white rounded-xl shadow-xs border border-gray-200 p-8">
        
        <!-- Brand Header -->
        <div class="mb-6 text-center">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-[#5EFB6E] text-gray-950 font-bold text-xl mb-3 shadow-xs">
                SG
            </div>
            <h1 class="text-xl font-bold text-gray-900">SubdiGuard Resident Portal</h1>
            <p class="text-xs text-gray-500 mt-1">Sign in to report issues and track your ticket status in real-time.</p>
        </div>

        <?php if (!empty($success)): ?>
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs rounded-lg p-3 mb-5"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 text-xs rounded-lg p-3 mb-5"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- Sign In Form -->
        <form action="resident_auth.php" method="POST" class="space-y-4">
            <input type="hidden" name="action_login" value="1">
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                <input type="email" name="email" required placeholder="juan@gmail.com" class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#2eb83d]">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required placeholder="••••••••" class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#2eb83d]">
            </div>

            <button type="submit" class="w-full bg-[#5EFB6E] text-gray-950 font-semibold py-3 px-6 rounded-lg hover:bg-[#4de65d] transition-colors cursor-pointer shadow-xs">
                Sign In to Resident Portal
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-gray-500">
            New resident? <a href="signup.php" class="font-semibold text-[#2eb83d] hover:underline">Create an account</a>
        </p>

    </div>

</body>
</html>