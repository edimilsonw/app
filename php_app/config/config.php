<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'caixa_casal');
define('DB_USER', 'root');
define('DB_PASS', '');

// Auto-detect BASE_URL
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
$scriptDir = dirname($_SERVER['SCRIPT_NAME']);

// Ensure no trailing slash on scriptDir (unless it is just '/')
if($scriptDir !== '/') {
    $scriptDir = rtrim($scriptDir, '/');
} else {
    $scriptDir = '';
}

define('BASE_URL', $protocol . "://" . $host . $scriptDir);

// Error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
