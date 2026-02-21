<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? 'General Enquiry');
$message = trim($_POST['message'] ?? '');

if (!$name || !$email || !$message) {
    set_flash('msg', 'Please fill in all required fields.'); set_flash('msg_type','danger');
    header('Location: ' . SITE_URL . '/contact.php'); exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    set_flash('msg', 'Please enter a valid email address.'); set_flash('msg_type','danger');
    header('Location: ' . SITE_URL . '/contact.php'); exit;
}

$user_id = $_SESSION['user_id'] ?? null;
db_query(
    "INSERT INTO tickets (user_id, name, email, subject, message) VALUES (?,?,?,?,?)",
    [$user_id, $name, $email, $subject, $message]
);
set_flash('msg', 'Your message has been sent! We\'ll get back to you soon.'); set_flash('msg_type','success');
header('Location: ' . SITE_URL . '/contact.php'); exit;
