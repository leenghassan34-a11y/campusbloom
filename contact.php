<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $message = trim($_POST['message'] ?? '');

  if ($name === '' || $email === '' || $message === '') {
    flash_set('error', 'Please fill in all fields.');
  } else {
    $stmt = $mysqli->prepare("INSERT INTO messages (name, email, message) VALUES (?,?,?)");
    $stmt->bind_param("sss", $name, $email, $message);
    $stmt->execute();
    $stmt->close();
    flash_set('success', 'Message sent! We’ll get back to you soon.');
    redirect('/contact.php');
  }
}
?>
<div class="row g-3">
  <div class="col-lg-6">
    <div class="card card-soft p-4">
      <h2 class="fw-bold mb-2">Contact</h2>
      <p class="small-muted">Have a question or suggestion? Send a message.</p>
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Name</label>
          <input class="form-control" name="name" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input class="form-control" type="email" name="email" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Message</label>
          <textarea class="form-control" name="message" rows="4" required></textarea>
        </div>
        <button class="btn btn-primary">Send</button>
      </form>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card card-soft p-4 h-100">
      <h5 class="fw-bold mb-2">Tip</h5>
      <p class="small-muted mb-0">For your presentation: explain how messages are stored in MySQL (messages table).</p>
      <hr>
      <div class="small-muted">🌿 “Soft routines, strong results.”</div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
