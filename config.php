<?php
define('DB_HOST', 'localhost:3307');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'campusbloom');

define('APP_NAME', 'CampusBloom');

// Detect environment
if ($_SERVER['HTTP_HOST'] === 'localhost:8000') {
    define('BASE_URL', '');  // Local development
} else {
    define('BASE_URL', '/campusbloom');  // Production
}
?>