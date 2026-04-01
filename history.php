<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth_guard.php';

$user_id = $_SESSION['user']['user_id'];
$stmt = $mysqli->prepare("SELECT date, score, plant_stage, feedback_message FROM daily_checkins WHERE user_id=? ORDER BY date DESC LIMIT 30");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
$rows = $res->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<div class="card card-soft p-4">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h2 class="fw-bold mb-1">History</h2>
      <p class="small-muted mb-0">Your last 30 check-ins.</p>
    </div>
    <a class="btn btn-sm btn-primary" href="<?= BASE_URL ?>/checkin.php">Check in</a>
  </div>
  <hr>
  <?php if (!$rows): ?>
    <div class="small-muted">No check-ins yet. Start with a gentle daily check-in 🌱</div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Date</th>
            <th>Score</th>
            <th>Stage</th>
            <th>Feedback</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($rows as $r): ?>
            <tr>
              <td><?= e($r['date']) ?></td>
              <td><span class="badge badge-soft rounded-pill"><?= (int)$r['score'] ?></span></td>
              <td><?= e(ucfirst($r['plant_stage'])) ?></td>
              <td class="small-muted"><?= e($r['feedback_message']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
