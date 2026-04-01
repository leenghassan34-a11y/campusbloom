<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= e(APP_NAME) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-blur sticky-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="<?= BASE_URL ?>/index.php">
      <span class="brand-mark">🌿</span>
      <span class="fw-bold"><?= e(APP_NAME) ?></span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div id="nav" class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/contact.php">Contact</a></li>
        <?php if (is_logged_in()): ?>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/resources.php">Resources</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/announcements.php">Announcements</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/garden.php">My Garden</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/history.php">History</a></li>
          <?php if (is_admin()): ?>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Admin</a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/admin_dashboard.php">Admin Dashboard</a></li>
                <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/manage_users.php">Manage Users</a></li>
                <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/post_announcement.php">Post Announcement</a></li>
                <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/upload_resource.php">Upload Resource</a></li>
              </ul>
            </li>
          <?php endif; ?>
          <li class="nav-item"><a class="btn btn-sm btn-outline-dark ms-lg-2" href="<?= BASE_URL ?>/auth/logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="btn btn-sm btn-outline-dark" href="<?= BASE_URL ?>/auth/login.php">Login</a></li>
          <li class="nav-item"><a class="btn btn-sm btn-primary ms-lg-2" href="<?= BASE_URL ?>/auth/register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<main class="py-4">
  <div class="container">
    <?php if ($m = flash_get('success')): ?>
      <div class="alert alert-success"><?= e($m) ?></div>
    <?php endif; ?>
    <?php if ($m = flash_get('error')): ?>
      <div class="alert alert-danger"><?= e($m) ?></div>
    <?php endif; ?>