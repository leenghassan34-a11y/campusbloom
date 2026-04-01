<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';

if (is_logged_in()) redirect('/dashboard.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';

  $stmt = $mysqli->prepare("SELECT user_id, name, email, password, role FROM users WHERE email=? LIMIT 1");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $res = $stmt->get_result();
  $user = $res->fetch_assoc();
  $stmt->close();

  if ($user && password_verify($password, $user['password'])) {
    unset($user['password']);
    $_SESSION['user'] = $user;
    flash_set('success', 'Welcome back, ' . $user['name'] . '!');
    redirect('/dashboard.php');
  } else {
    flash_set('error', 'Incorrect email or password.');
  }
}
?>
<div class="row justify-content-center">
  <div class="col-md-7 col-lg-5">
    <div class="card card-soft p-4">
      <h2 class="fw-bold mb-1">Welcome back</h2>
      <p class="small-muted">Log in to continue.</p>
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input class="form-control" type="email" name="email" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input class="form-control" type="password" name="password" required>
        </div>
        <button class="btn btn-primary w-100">Login</button>
      </form>
      <div class="small text-center mt-3">
        No account? <a href="<?= BASE_URL ?>/auth/register.php">Register</a>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
