<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_guard.php';
require_once __DIR__ . '/../includes/admin_guard.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title'] ?? '');
  $content = trim($_POST['content'] ?? '');

  if ($title === '' || $content === '') {
    flash_set('error', 'Please fill in all fields.');
  } else {
    $posted_by = $_SESSION['user']['user_id'];
    $stmt = $mysqli->prepare("INSERT INTO announcements (title, content, posted_by) VALUES (?,?,?)");
    $stmt->bind_param("ssi", $title, $content, $posted_by);
    $stmt->execute();
    $stmt->close();
    flash_set('success', 'Announcement posted.');
    redirect('/announcements.php');
  }
}
?>
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card card-soft p-4">
      <h2 class="fw-bold mb-1">Post Announcement</h2>
      <p class="small-muted">Share a course update or important note.</p>
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Title</label>
          <input class="form-control" name="title" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Content</label>
          <textarea class="form-control" name="content" rows="5" required></textarea>
        </div>
        <button class="btn btn-primary">Post</button>
        <a class="btn btn-outline-dark" href="<?= BASE_URL ?>/announcements.php">Cancel</a>
      </form>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
