<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';

if (is_logged_in()) redirect('/dashboard.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';

  if ($name === '' || $email === '' || $password === '') {
    flash_set('error', 'Please fill in all fields.');
  } else {
    // check duplicate email
    $stmt = $mysqli->prepare("SELECT user_id FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
      flash_set('error', 'Email already registered. Try logging in.');
      $stmt->close();
    } else {
      $stmt->close();
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $role = 'student';
      $stmt2 = $mysqli->prepare("INSERT INTO users (name, email, password, role) VALUES (?,?,?,?)");
      $stmt2->bind_param("ssss", $name, $email, $hash, $role);
      $stmt2->execute();
      $stmt2->close();
      flash_set('success', 'Account created! Please log in.');
      redirect('/auth/login.php');
    }
  }
}
?>
<div class="row justify-content-center">
  <div class="col-md-7 col-lg-5">
    <div class="card card-soft p-4">
      <h2 class="fw-bold mb-1">Create account</h2>
      <p class="small-muted">Start your campus hub + garden.</p>
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Full name</label>
          <input class="form-control" name="name" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input class="form-control" type="email" name="email" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input class="form-control" type="password" name="password" minlength="6" required>
          <div class="form-text">Min 6 characters.</div>
        </div>
        <button class="btn btn-primary w-100">Register</button>
      </form>
      <div class="small text-center mt-3">
        Already have an account? <a href="<?= BASE_URL ?>/auth/login.php">Login</a>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
