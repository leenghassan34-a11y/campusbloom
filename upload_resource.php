<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_guard.php';
require_once __DIR__ . '/../includes/admin_guard.php';

$upload_dir = __DIR__ . '/../uploads';
if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title'] ?? '');

  if ($title === '' || empty($_FILES['file']['name'])) {
    flash_set('error', 'Please provide a title and choose a file.');
  } else {
    $original = $_FILES['file']['name'];
    $tmp = $_FILES['file']['tmp_name'];
    $ext = pathinfo($original, PATHINFO_EXTENSION);
    $safe_name = preg_replace('/[^a-zA-Z0-9_-]/', '_', pathinfo($original, PATHINFO_FILENAME));
    $new_name = $safe_name . '_' . time() . '.' . $ext;
    $dest = $upload_dir . '/' . $new_name;

    if (move_uploaded_file($tmp, $dest)) {
      $path = 'uploads/' . $new_name;
      $uploaded_by = $_SESSION['user']['user_id'];
      $stmt = $mysqli->prepare("INSERT INTO resources (title, file_path, uploaded_by) VALUES (?,?,?)");
      $stmt->bind_param("ssi", $title, $path, $uploaded_by);
      $stmt->execute();
      $stmt->close();
      flash_set('success', 'Resource uploaded.');
      redirect('/resources.php');
    } else {
      flash_set('error', 'Upload failed. Check folder permissions.');
    }
  }
}
?>
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card card-soft p-4">
      <h2 class="fw-bold mb-1">Upload Resource</h2>
      <p class="small-muted">Upload PDFs, slides, or course materials.</p>
      <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
          <label class="form-label">Title</label>
          <input class="form-control" name="title" required>
        </div>
        <div class="mb-3">
          <label class="form-label">File</label>
          <input class="form-control" type="file" name="file" required>
        </div>
        <button class="btn btn-primary">Upload</button>
        <a class="btn btn-outline-dark" href="<?= BASE_URL ?>/resources.php">Cancel</a>
      </form>
      <div class="form-text mt-2">Uploads are stored in /uploads and paths saved in MySQL.</div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
