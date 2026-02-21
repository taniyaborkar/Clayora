<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';

$action = $_POST['action'] ?? '';
$redirect_back = $_SERVER['HTTP_REFERER'] ?? SITE_URL . '/login.php';

/* ── SIGNUP ── */
if ($action === 'signup') {
    $name     = trim($_POST['name'] ?? '');
    $email    = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (!$name || !$email || !$password) {
        set_flash('msg', 'All fields are required.'); set_flash('msg_type', 'danger');
        header('Location: ' . SITE_URL . '/signup.php'); exit;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        set_flash('msg', 'Invalid email address.'); set_flash('msg_type', 'danger');
        header('Location: ' . SITE_URL . '/signup.php'); exit;
    }
    if (strlen($password) < 6) {
        set_flash('msg', 'Password must be at least 6 characters.'); set_flash('msg_type', 'danger');
        header('Location: ' . SITE_URL . '/signup.php'); exit;
    }
    if ($password !== $confirm) {
        set_flash('msg', 'Passwords do not match.'); set_flash('msg_type', 'danger');
        header('Location: ' . SITE_URL . '/signup.php'); exit;
    }
    $exists = db_fetch_one("SELECT id FROM users WHERE email=?", [$email]);
    if ($exists) {
        set_flash('msg', 'Email already registered. Please login.'); set_flash('msg_type', 'warning');
        header('Location: ' . SITE_URL . '/login.php'); exit;
    }
    $hash = password_hash($password, PASSWORD_DEFAULT);
    db_query("INSERT INTO users (name, email, password) VALUES (?,?,?)", [$name, $email, $hash]);
    $user = db_fetch_one("SELECT * FROM users WHERE email=?", [$email]);
    // Auto-login
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['name']    = $user['name'];
    $_SESSION['email']   = $user['email'];
    $_SESSION['role']    = $user['role'];
    set_flash('msg', 'Welcome to Clayora, ' . $user['name'] . '! 🌿'); set_flash('msg_type', 'success');
    header('Location: ' . SITE_URL . '/index.php'); exit;
}

/* ── LOGIN ── */
if ($action === 'login') {
    $email    = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $redirect = $_POST['redirect'] ?? SITE_URL . '/index.php';

    if (!$email || !$password) {
        set_flash('msg', 'Email and password are required.'); set_flash('msg_type', 'danger');
        header('Location: ' . SITE_URL . '/login.php'); exit;
    }
    $user = db_fetch_one("SELECT * FROM users WHERE email=?", [$email]);
    if (!$user || !password_verify($password, $user['password'])) {
        set_flash('msg', 'Invalid email or password.'); set_flash('msg_type', 'danger');
        header('Location: ' . SITE_URL . '/login.php'); exit;
    }
    if ($user['is_blocked']) {
        set_flash('msg', 'Your account has been suspended. Please contact support.'); set_flash('msg_type', 'danger');
        header('Location: ' . SITE_URL . '/login.php'); exit;
    }
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['name']    = $user['name'];
    $_SESSION['email']   = $user['email'];
    $_SESSION['role']    = $user['role'];
    set_flash('msg', 'Welcome back, ' . $user['name'] . '!'); set_flash('msg_type', 'success');
    header('Location: ' . (filter_var($redirect, FILTER_VALIDATE_URL) ? $redirect : SITE_URL . '/index.php')); exit;
}

/* ── FORGOT PASSWORD ── */
if ($action === 'forgot_password') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $user  = db_fetch_one("SELECT * FROM users WHERE email=?", [$email]);
    // Always show success to prevent user enumeration
    if ($user) {
        $token  = generate_token(24);
        $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
        db_query("UPDATE users SET reset_token=?, reset_token_expiry=? WHERE id=?", [$token, $expiry, $user['id']]);
        // In a real app: send email with reset link
        // mail($email, 'Reset Password – Clayora', SITE_URL . '/reset-password.php?token=' . $token);
    }
    set_flash('msg', 'If your email exists, a reset link has been sent.'); set_flash('msg_type', 'info');
    header('Location: ' . SITE_URL . '/forgot-password.php'); exit;
}

/* ── RESET PASSWORD ── */
if ($action === 'reset_password') {
    $token    = trim($_POST['token'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';
    if (strlen($password) < 6 || $password !== $confirm) {
        set_flash('msg', 'Passwords do not match or too short.'); set_flash('msg_type', 'danger');
        header('Location: ' . SITE_URL . '/reset-password.php?token=' . urlencode($token)); exit;
    }
    $user = db_fetch_one("SELECT * FROM users WHERE reset_token=? AND reset_token_expiry > NOW()", [$token]);
    if (!$user) {
        set_flash('msg', 'Invalid or expired reset link.'); set_flash('msg_type', 'danger');
        header('Location: ' . SITE_URL . '/forgot-password.php'); exit;
    }
    $hash = password_hash($password, PASSWORD_DEFAULT);
    db_query("UPDATE users SET password=?, reset_token=NULL, reset_token_expiry=NULL WHERE id=?", [$hash, $user['id']]);
    set_flash('msg', 'Password reset successfully. Please login.'); set_flash('msg_type', 'success');
    header('Location: ' . SITE_URL . '/login.php'); exit;
}

/* ── UPDATE PROFILE ── */
if ($action === 'update_profile') {
    require_login();
    $name  = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    if (!$name || !$email) {
        set_flash('msg', 'Name and email are required.'); set_flash('msg_type', 'danger');
        header('Location: ' . SITE_URL . '/profile.php'); exit;
    }
    $duplicate = db_fetch_one("SELECT id FROM users WHERE email=? AND id!=?", [$email, $_SESSION['user_id']]);
    if ($duplicate) {
        set_flash('msg', 'Email already in use by another account.'); set_flash('msg_type', 'danger');
        header('Location: ' . SITE_URL . '/profile.php'); exit;
    }
    db_query("UPDATE users SET name=?, email=? WHERE id=?", [$name, $email, $_SESSION['user_id']]);
    $_SESSION['name'] = $name; $_SESSION['email'] = $email;
    set_flash('msg', 'Profile updated successfully.'); set_flash('msg_type', 'success');
    header('Location: ' . SITE_URL . '/profile.php'); exit;
}

/* ── CHANGE PASSWORD ── */
if ($action === 'change_password') {
    require_login();
    $current = $_POST['current_password'] ?? '';
    $new     = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $user    = db_fetch_one("SELECT * FROM users WHERE id=?", [$_SESSION['user_id']]);
    if (!password_verify($current, $user['password'])) {
        set_flash('msg', 'Current password is incorrect.'); set_flash('msg_type', 'danger');
        header('Location: ' . SITE_URL . '/profile.php'); exit;
    }
    if (strlen($new) < 6 || $new !== $confirm) {
        set_flash('msg', 'New passwords do not match or are too short.'); set_flash('msg_type', 'danger');
        header('Location: ' . SITE_URL . '/profile.php'); exit;
    }
    db_query("UPDATE users SET password=? WHERE id=?", [password_hash($new, PASSWORD_DEFAULT), $_SESSION['user_id']]);
    set_flash('msg', 'Password changed successfully.'); set_flash('msg_type', 'success');
    header('Location: ' . SITE_URL . '/profile.php'); exit;
}

header('Location: ' . SITE_URL . '/index.php');
