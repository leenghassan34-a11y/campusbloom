<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_guard.php';
require_once __DIR__ . '/../includes/admin_guard.php';

$users = $mysqli->query("SELECT COUNT(*) AS c FROM users")->fetch_assoc()['c'] ?? 0;
$ann = $mysqli->query("SELECT COUNT(*) AS c FROM announcements")->fetch_assoc()['c'] ?? 0;
$resc = $mysqli->query("SELECT COUNT(*) AS c FROM resources")->fetch_assoc()['c'] ?? 0;
$msg = $mysqli->query("SELECT COUNT(*) AS c FROM messages")->fetch_assoc()['c'] ?? 0;
?>
<div class="card card-soft p-4">
  <h2 class="fw-bold mb-1">Admin Dashboard</h2>
  <p class="small-muted">Manage content for the campus hub.</p>
  <div class="row g-3 mt-1">
    <div class="col-md-3"><div class="p-3 border rounded-4 bg-white"><div class="small-muted">Users</div><div class="h3 fw-bold mb-0"><?= (int)$users ?></div></div></div>
    <div class="col-md-3"><div class="p-3 border rounded-4 bg-white"><div class="small-muted">Announcements</div><div class="h3 fw-bold mb-0"><?= (int)$ann ?></div></div></div>
    <div class="col-md-3"><div class="p-3 border rounded-4 bg-white"><div class="small-muted">Resources</div><div class="h3 fw-bold mb-0"><?= (int)$resc ?></div></div></div>
    <div class="col-md-3"><div class="p-3 border rounded-4 bg-white"><div class="small-muted">Messages</div><div class="h3 fw-bold mb-0"><?= (int)$msg ?></div></div></div>
  </div>
  <hr>
  <div class="d-flex flex-wrap gap-2">
    <a class="btn btn-primary" href="<?= BASE_URL ?>/admin/post_announcement.php">Post Announcement</a>
    <a class="btn btn-outline-dark" href="<?= BASE_URL ?>/admin/upload_resource.php">Upload Resource</a>
    <a class="btn btn-outline-dark" href="<?= BASE_URL ?>/admin/manage_users.php">Manage Users</a>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
