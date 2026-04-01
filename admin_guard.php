<?php
require_once __DIR__ . '/helpers.php';
if (!is_admin()) {
    flash_set('error', 'Admin access only.');
    redirect('/dashboard.php');
}
?>
