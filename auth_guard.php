<?php
require_once __DIR__ . '/helpers.php';
if (!is_logged_in()) {
    flash_set('error', 'Please log in to continue.');
    redirect('/auth/login.php');
}
?>
