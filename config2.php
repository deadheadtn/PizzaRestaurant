<?php
require_once __DIR__ . '/includes/env.php';

error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
ob_start();
session_start();

define('PROJECT_NAME', "Ha'Food Restaurant");
define('DB_DRIVER', 'mysql');
define('DB_SERVER', app_env('DB_HOST', 'localhost'));
define('DB_SERVER_USERNAME', app_env('DB_USER', 'root'));
define('DB_SERVER_PASSWORD', app_env('DB_PASS', ''));
define('DB_DATABASE', app_env('DB_NAME', 'projet'));

try {
    $DB = app_pdo();
} catch (Exception $ex) {
    error_log('Database connection error: ' . $ex->getMessage());
    http_response_code(500);
    echo 'Database connection error.';
    die;
}
