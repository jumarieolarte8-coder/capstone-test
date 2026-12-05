<?php
session_start();
require_once __DIR__ . '/includes/sample_data.php';

// Already signed in? Go to the report form
if (isset($_SESSION['resident_logged_in']) && $_SESSION['resident_logged_in'] === true) {
    header("Location: user.php");
    exit;
}

$_SESSION['csrf'] = $_SESSION['csrf'] ?? bin2hex(random_bytes(32));

$errors = [];
$old = ['fullName' => '', 'email' => '', 'contactNumber' => '', 'phase' => '', 'block' => '', 'lot' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        die('Invalid or expired form token. Please go back and try again.');
    }

    // Honeypot bot trap
    if (!empty($_POST['website_url'])) {
        die("Spam submission detected.");
    }

    foreach ($old as $k => $_) {
        $old[$k] = trim($_POST[$k] ?? '');
    }
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirmPassword'] ?? '';

    if ($old['fullName'] === '')                                $errors[] = 'Full name is required.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL))      $errors[] = 'Enter a valid email address.';
    if (!preg_match('/^[0-9]{10,11}$/', $old['contactNumber'])) $errors[] = 'Contact number must be 10-11 digits.';
    if (!in_array($old['phase'], ['1', '2', '3'], true))        $errors[] = 'Select your phase.';
    if (!ctype_digit($old['block']) || (int)$old['block'] < 1)  $errors[] = 'Enter a valid block number.';
    if (!ctype_digit($old['lot'])   || (int)$old['lot'] < 1)    $errors[] = 'Enter a valid lot number.';
    if (strlen($password) < 8)                                  $errors[] = 'Password must be at least 8 characters.';
    if ($password !== $confirm)                                 $errors[] = 'Passwords do not match.';

    // Block & Lot / email must not already belong to another account
    // TODO(DB): SELECT 1 FROM residents WHERE (phase = :phase AND block = :block AND lot = :lot AND status <> 'rejected') OR email = :email
    foreach (sample_residents() as $res) {
        if ($res['status'] !== 'rejected' &&
            (string)$res['phase'] === $old['phase'] && (string)$res['block'] === ltrim($old['block'], '0') && (string)$res['lot'] === ltrim($old['lot'], '0')) {
            $errors[] = 'This Block & Lot already has a registered account. Please contact the HOA office if this is a mistake.';
            break;
        }
    }
    foreach (sample_residents() as $res) {
        if (strcasecmp($res['email'], $old['email']) === 0) {
            $errors[] = 'This email address is already registered.';
            break;
        }
    }

    // Proof of residency (reviewed by the admin during verification)
    $ext = '';
    if (!isset($_FILES['proof']) || $_FILES['proof']['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Please upload a proof of residency.';
    } else {
        $ext  = strtolower(pathinfo($_FILES['proof']['name'], PATHINFO_EXTENSION));
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES['proof']['tmp_name']);
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'pdf'], true) ||
            !in_array($mime, ['image/jpeg', 'image/png', 'application/pdf'], true)) {
            $errors[] = 'Proof of residency must be a JPG, PNG or PDF file.';
        } elseif ($_FILES['proof']['size'] > 5 * 1024 * 1024) {
            $errors[] = 'Proof of residency must be 5MB or smaller.';
        }
    }

    if (empty($errors)) {
        $dir = __DIR__ . '/uploads/verification/';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $proofFile = 'uploads/verification/' . bin2hex(random_bytes(16)) . '.' . $ext;
        move_uploaded_file($_FILES['proof']['tmp_name'], __DIR__ . '/' . $proofFile);

        $address      = "Blk {$old['block']} Lot {$old['lot']} Phase {$old['phase']}";
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        /* TODO(DB): save the pending resident, e.g.
           INSERT INTO residents (full_name, email, contact, phase, block, lot, address, password, proof_file, status, created_at)
           VALUES (:fullName, :email, :contact, :phase, :block, :lot, :address, :passwordHash, :proofFile, 'pending', NOW()) */

        header("Location: resident_auth.php?registered=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SubdiGuard - Resident Sign Up</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-6">

    <div class="max-w-xl w-full bg-white rounded-xl shadow-xs border border-gray-200 p-8">

        <!-- Brand Header -->
        <div class="mb-6 text-center">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-[#5EFB6E] text-gray-950 font-bold text-xl mb-3 shadow-xs">
                SG
            </div>
            <h1 class="text-xl font-bold text-gray-900">Create a Resident Account</h1>
            <p class="text-xs text-gray-500 mt-1">Your Block & Lot will be verified by the HOA before your account is activated.</p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 text-xs rounded-lg p-3 mb-5 space-y-1">
                <?php foreach ($errors as $e): ?><div><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="signup.php" method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">

            <!-- HONEYPOT BOT TRAP -->
            <div style="display:none;" aria-hidden="true">
                <input type="text" name="website_url" value="" autocomplete="off" tabindex="-1">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name <span class="text-red-500">*</span></label>
                    <input type="text" name="fullName" value="<?= htmlspecialchars($old['fullName']) ?>" required placeholder="e.g., Juan Dela Cruz" class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#2eb83d]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Active Contact No. <span class="text-red-500">*</span></label>
                    <input type="tel" name="contactNumber" value="<?= htmlspecialchars($old['contactNumber']) ?>" required placeholder="e.g., 09123456789" pattern="[0-9]{10,11}" class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#2eb83d]">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address <span class="text-red-500">*</span></label>
                <input type="email" name="email" value="<?= htmlspecialchars($old['email']) ?>" required placeholder="juan@gmail.com" class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#2eb83d]">
            </div>

            <!-- Property verification fields -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phase <span class="text-red-500">*</span></label>
                    <select name="phase" required class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#2eb83d]">
                        <option value="" disabled <?= $old['phase'] === '' ? 'selected' : '' ?>>Select...</option>
                        <?php foreach (['1', '2', '3'] as $p): ?>
                            <option value="<?= $p ?>" <?= $old['phase'] === $p ? 'selected' : '' ?>>Phase <?= $p ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Block <span class="text-red-500">*</span></label>
                    <input type="number" min="1" name="block" value="<?= htmlspecialchars($old['block']) ?>" required placeholder="e.g., 4" class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#2eb83d]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Lot <span class="text-red-500">*</span></label>
                    <input type="number" min="1" name="lot" value="<?= htmlspecialchars($old['lot']) ?>" required placeholder="e.g., 12" class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#2eb83d]">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Proof of Residency <span class="text-red-500">*</span></label>
                <input type="file" name="proof" accept=".jpg,.jpeg,.png,.pdf" required class="w-full bg-gray-50 border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 cursor-pointer focus:outline-none">
                <p class="text-xs text-gray-400 mt-1">Utility bill, lot title, or lease contract showing your Block & Lot (JPG, PNG or PDF, max 5MB).</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password <span class="text-red-500">*</span></label>
                    <input type="password" name="password" required minlength="8" placeholder="At least 8 characters" class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#2eb83d]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password <span class="text-red-500">*</span></label>
                    <input type="password" name="confirmPassword" required minlength="8" placeholder="Repeat password" class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#2eb83d]">
                </div>
            </div>

            <button type="submit" class="w-full bg-[#5EFB6E] text-gray-950 font-semibold py-3 px-6 rounded-lg hover:bg-[#4de65d] transition-colors cursor-pointer shadow-xs">
                Submit for Verification
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-gray-500">
            Already have an account? <a href="resident_auth.php" class="font-semibold text-[#2eb83d] hover:underline">Log in</a>
        </p>

    </div>

</body>
</html>
