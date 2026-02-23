<?php
declare(strict_types=1);

define('APP_NAME', 'Will Hughes - StoreFront');

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'sdc310_project_db');
define('DB_USER', 'root');
define('DB_PASS', '');

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}