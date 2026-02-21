<?php
// Admin logout
require_once __DIR__ . '/../config/constants.php';
session_destroy();
header('Location: ' . str_replace('/admin','',SITE_URL) . '/index.php');
exit;
