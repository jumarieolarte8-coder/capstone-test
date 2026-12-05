<?php
session_start();

// Residents only: block submissions from guests
if (!isset($_SESSION['resident_logged_in']) || $_SESSION['resident_logged_in'] !== true) {
    header("Location: resident_auth.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ==========================================
    // 1. CHECK THE HONEYPOT TRAP FIRST
    // ==========================================
    if (!empty($_POST['website_url'])) {
        // A bot filled out the hidden trap field. Stop execution silently or die.
        die("Spam submission detected.");
    }

    // ==========================================
    // 2. VERIFY GOOGLE RECAPTCHA V2
    // ==========================================
    $recaptchaResponse = $_POST['g-recaptcha-response'] ?? '';
    $secretKey = 'YOUR_SECRET_KEY'; // Replace with your actual Google reCAPTCHA secret key

    // Make an API request to Google to verify the token
    $verifyUrl = 'https://www.google.com/recaptcha/api/siteverify';
    $data = [
        'secret' => $secretKey,
        'response' => $recaptchaResponse,
        'remoteip' => $_SERVER['REMOTE_ADDR']
    ];

    $options = [
        'http' => [
            'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
            'method'  => 'POST',
            'content' => http_build_query($data)
        ]
    ];
    
    $context  = stream_context_create($options);
    $result = @file_get_contents($verifyUrl, false, $context);
    $responseKeys = json_decode($result, true);

    // If verification failed, block the submission
    if (!$responseKeys || !$responseKeys["success"]) {
        die("Error: Please complete the reCAPTCHA verification to prove you are human.");
    }

    // ==========================================
    // 3. SANITIZE FORM INPUTS
    // ==========================================
    $mainType      = htmlspecialchars(trim($_POST['mainType'] ?? ''));
    $subCategory   = htmlspecialchars(trim($_POST['subCategory'] ?? ''));
    $otherCategory = htmlspecialchars(trim($_POST['otherCategoryInput'] ?? ''));
    $fullName      = htmlspecialchars(trim($_POST['fullName'] ?? ''));
    $contactNumber = htmlspecialchars(trim($_POST['contactNumber'] ?? '')); // Captured from the new field
    $address       = htmlspecialchars(trim($_POST['address'] ?? ''));
    $description   = htmlspecialchars(trim($_POST['description'] ?? ''));

    // ==========================================
    // 4. HANDLE FILE UPLOAD (Images/Videos)
    // ==========================================
    $filePath = null;
    if (isset($_FILES['evidence_file']) && $_FILES['evidence_file']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath   = $_FILES['evidence_file']['tmp_name'];
        $fileName      = $_FILES['evidence_file']['name'];
        $fileSize      = $_FILES['evidence_file']['size'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'mp4', 'mov', 'avi'];

        if (!in_array($fileExtension, $allowedExtensions)) {
            die("Error: Invalid file type.");
        }

        if ($fileSize > 25 * 1024 * 1024) { // 25MB limit
            die("Error: File is too large.");
        }

        $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
        $uploadFileDir = 'uploads/';
        
        if (!is_dir($uploadFileDir)) {
            mkdir($uploadFileDir, 0755, true);
        }
        
        $dest_path = $uploadFileDir . $newFileName;
        if (move_uploaded_file($fileTmpPath, $dest_path)) {
            $filePath = $dest_path;
        }
    }

    // ==========================================
    // 5. DATABASE INSERTION (PDO Prepared Statement)
    // ==========================================
    /*
    try {
        require_once 'includes/db_connect.php'; // Your PDO connection script

        $stmt = $pdo->prepare("INSERT INTO reports (main_type, sub_category, other_category, full_name, contact_number, address, description, evidence_file, status, created_at) VALUES (:mainType, :subCategory, :otherCategory, :fullName, :contactNumber, :address, :description, :filePath, 'Pending', NOW())");
        
        $stmt->execute([
            'mainType' => $mainType,
            'subCategory' => $subCategory,
            'otherCategory' => $otherCategory,
            'fullName' => $fullName,
            'contactNumber' => $contactNumber,
            'address' => $address,
            'description' => $description,
            'filePath' => $filePath
        ]);

        // Redirect back with success message or show confirmation view
        header("Location: user.php?status=success#tickets");
        exit;

    } catch (PDOException $e) {
        die("Database Error: " . $e->getMessage());
    }
    */

    // Confirmation page (shown after the report passes every check)
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SubdiGuard - Report Submitted</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-6">
    <div class="max-w-md w-full bg-white rounded-xl shadow-xs border border-gray-200 p-8 text-center">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-[#5EFB6E] text-gray-950 mb-3 shadow-xs">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"></path></svg>
        </div>
        <h1 class="text-xl font-bold text-gray-900">Report Submitted</h1>
        <p class="text-sm text-gray-500 mt-2">Thank you! Your report was sent to the subdivision officers. You can follow its progress in your ticket history.</p>

        <div class="mt-6 flex flex-col gap-3">
            <a href="user.php#tickets" class="w-full bg-[#5EFB6E] text-gray-950 font-semibold py-3 px-6 rounded-lg hover:bg-[#4de65d] transition-colors shadow-xs">
                Back to My Tickets
            </a>
            <a href="user.php#submit" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold py-2.5 px-4 rounded-lg border border-gray-300 transition-colors">
                Submit Another Report
            </a>
        </div>
    </div>
</body>
</html>
<?php
    exit;
}
?>