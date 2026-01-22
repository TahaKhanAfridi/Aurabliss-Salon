<?php
session_start();

define('DB_HOST',     'localhost');
define('DB_USER',     'root');           // ← change
define('DB_PASS',     '');               // ← change
define('DB_NAME',     'aurabliss_salon');

define('SITE_NAME',   'AuraBliss Salon Admin');
define('BASE_URL',    'http://localhost/aurabliss-admin/');

// Error reporting (disable in production)
ini_set('display_errors', 1);
error_reporting(E_ALL);