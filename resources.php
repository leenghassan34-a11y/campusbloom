<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth_guard.php';

$res = $mysqli->query("SELECT r.resource_id, r.title, r.file_path, r.upload_date, u.name AS uploaded_by
                       FROM resources r
                       LEFT JOIN users u ON r.uploaded_by = u.user_id
                       ORDER BY r.upload_date DESC");
$rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
?>
<div class="card card-soft p-4">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h2 class="fw-bold mb-1">Resources</h2>
      <p class="small-muted mb-0">Download course materials uploaded by admins.</p>
    </div>
    <?php if (is_admin()): ?>
      <a class="btn btn-sm btn-primary" href="<?= BASE_URL ?>/admin/upload_resource.php">Upload</a>
    <?php endif; ?>
  </div>
  <hr>
  <?php if (!$rows): ?>
    <div class="small-muted">No resources uploaded yet.</div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Title</th>
            <th>Uploaded by</th>
            <th>Date</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($rows as $r): ?>
            <tr>
              <td><?= e($r['title']) ?></td>
              <td class="small-muted"><?= e($r['uploaded_by'] ?? 'Admin') ?></td>
              <td class="small-muted"><?= e($r['upload_date']) ?></td>
              <td><a class="btn btn-sm btn-outline-dark" href="<?= BASE_URL ?>/<?= e($r['file_path']) ?>" download>Download</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
