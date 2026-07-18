<?php
/**
 * SWMS - Modular Authentication Process (University ERP Style)
 * Checks selected user role, username, password, and session CAPTCHA.
 * Returns standard JSON responses.
 */
session_start();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid portal request protocol.'
    ]);
    exit;
}

$role     = isset($_POST['role'])     ? trim($_POST['role']) : '';
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$captcha  = isset($_POST['captcha'])  ? strtolower(trim($_POST['captcha'])) : '';

// ── 1. Validate CAPTCHA Code ──────────────────────────────
if (!isset($_SESSION['captcha']) || empty($captcha)) {
    echo json_encode([
        'success' => false,
        'message' => 'Security verification CAPTCHA is required.'
    ]);
    exit;
}

if ($captcha !== $_SESSION['captcha']) {
    echo json_encode([
        'success' => false,
        'message' => 'Incorrect CAPTCHA security verification code. Please check and try again.'
    ]);
    exit;
}

// ── 2. Validate Empty Fields ──────────────────────────────
if (empty($role)) {
    echo json_encode([
        'success' => false,
        'message' => 'Please select your role (Student, Faculty, HOD, or Administrator).'
    ]);
    exit;
}

if (empty($username)) {
    echo json_encode([
        'success' => false,
        'message' => 'Username or institutional email is required.'
    ]);
    exit;
}

if (empty($password)) {
    echo json_encode([
        'success' => false,
        'message' => 'Please enter your account password.'
    ]);
    exit;
}

// ── 3. Temporary Credentials Database Simulation ─────────
// Any developer can later replace this static dictionary check with PDO / MySQL queries
$mock_credentials = [
    'student' => [
        'username' => 'student',
        'password' => 'student123',
        'type'     => 'alert_info',
        'message'  => 'Student Dashboard Integration Coming Soon.'
    ],
    'faculty' => [
        'username' => 'faculty',
        'password' => 'faculty123',
        'type'     => 'alert_info',
        'message'  => 'Faculty Dashboard Integration Coming Soon.'
    ],
    'hod' => [
        'username' => 'hod',
        'password' => 'hod123',
        'type'     => 'redirect',
        'redirect' => 'hod/dashboard.php'
    ],
    'admin' => [
        'username' => 'admin',
        'password' => 'admin123',
        'type'     => 'redirect',
        'redirect' => 'admin/dashboard.php'
    ]
];

$role_key = strtolower($role);

// Normalize 'administrator' tag to 'admin'
if ($role_key === 'administrator') {
    $role_key = 'admin';
}

if (!isset($mock_credentials[$role_key])) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid user role selected. Access restricted.'
    ]);
    exit;
}

$user_meta = $mock_credentials[$role_key];

if ($username === $user_meta['username'] && $password === $user_meta['password']) {
    // Successfully verified. Remove CAPTCHA session key so it cannot be reused.
    unset($_SESSION['captcha']);

    if ($user_meta['type'] === 'redirect') {
        echo json_encode([
            'success'     => true,
            'type'        => 'redirect',
            'destination' => $user_meta['redirect']
        ]);
    } else {
        echo json_encode([
            'success' => true,
            'type'    => 'info_msg',
            'message' => $user_meta['message']
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Access denied. The username or password entered is incorrect for the ' . ucfirst($role) . ' role.'
    ]);
}
?>
