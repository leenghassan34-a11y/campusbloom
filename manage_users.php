<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_guard.php';
require_once __DIR__ . '/../includes/admin_guard.php';

if (isset($_GET['make_admin'])) {
  $id = (int)$_GET['make_admin'];
  $stmt = $mysqli->prepare("UPDATE users SET role='admin' WHERE user_id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $stmt->close();
  flash_set('success', 'User updated to admin.');
  redirect('/admin/manage_users.php');
}

if (isset($_GET['make_student'])) {
  $id = (int)$_GET['make_student'];
  $stmt = $mysqli->prepare("UPDATE users SET role='student' WHERE user_id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $stmt->close();
  flash_set('success', 'User updated to student.');
  redirect('/admin/manage_users.php');
}

$res = $mysqli->query("SELECT user_id, name, email, role, created_at FROM users ORDER BY created_at DESC");
$rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
?>
<div class="card card-soft p-4">
  <h2 class="fw-bold mb-1">Manage Users</h2>
  <p class="small-muted">Change roles (student/admin) for demo purposes.</p>
  <hr>
  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr>
          <th>Name</th><th>Email</th><th>Role</th><th>Joined</th><th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($rows as $u): ?>
          <tr>
            <td><?= e($u['name']) ?></td>
            <td class="small-muted"><?= e($u['email']) ?></td>
            <td><span class="badge badge-soft rounded-pill"><?= e($u['role']) ?></span></td>
            <td class="small-muted"><?= e($u['created_at']) ?></td>
            <td>
              <?php if ($u['role'] === 'student'): ?>
                <a class="btn btn-sm btn-outline-dark" href="?make_admin=<?= (int)$u['user_id'] ?>">Make admin</a>
              <?php else: ?>
                <a class="btn btn-sm btn-outline-dark" href="?make_student=<?= (int)$u['user_id'] ?>">Make student</a>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
