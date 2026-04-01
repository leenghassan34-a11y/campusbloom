<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth_guard.php';
require_once __DIR__ . '/includes/plant.php';

$user_id = $_SESSION['user']['user_id'];

// Last check-in
$stmt = $mysqli->prepare("SELECT * FROM daily_checkins WHERE user_id=? ORDER BY date DESC LIMIT 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$last = $stmt->get_result()->fetch_assoc();
$stmt->close();

$stage = $last['plant_stage'] ?? 'sprout';
$feedback = $last['feedback_message'] ?? feedback_message($stage);

// Streak: count consecutive days
$streak = 0;
$stmt = $mysqli->prepare("SELECT date FROM daily_checkins WHERE user_id=? ORDER BY date DESC LIMIT 60");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
$dates = [];
while($row = $res->fetch_assoc()) $dates[] = $row['date'];
$stmt->close();

$today = new DateTime('today');
$expected = clone $today;
foreach ($dates as $d) {
  $dt = new DateTime($d);
  if ($dt->format('Y-m-d') === $expected->format('Y-m-d')) {
    $streak++;
    $expected->modify('-1 day');
  } else if ($dt > $expected) {
    // skip duplicates in same day
    continue;
  } else {
    break;
  }
}
?>
<div class="row g-3">
  <div class="col-lg-7">
    <div class="card card-soft p-4">
      <h2 class="fw-bold mb-1">Hi, <?= e($_SESSION['user']['name']) ?> 👋</h2>
      <p class="small-muted mb-3">Here’s your campus hub + today’s gentle nudge.</p>

      <div class="d-flex flex-wrap gap-2 mb-3">
        <a class="btn btn-primary" href="<?= BASE_URL ?>/checkin.php">Daily Check-In</a>
        <a class="btn btn-outline-dark" href="<?= BASE_URL ?>/resources.php">Browse Resources</a>
        <a class="btn btn-outline-dark" href="<?= BASE_URL ?>/announcements.php">View Announcements</a>
      </div>

      <div class="p-3 border rounded-4 bg-white">
        <div class="d-flex justify-content-between align-items-start gap-3">
          <div>
            <div class="fw-semibold">Current streak</div>
            <div class="display-6 fw-bold mb-0"><?= (int)$streak ?></div>
            <div class="small-muted">days in a row</div>
          </div>
          <div class="text-end">
            <div class="fw-semibold">Last garden stage</div>
            <span class="badge badge-soft rounded-pill"><?= e(ucfirst($stage)) ?></span>
          </div>
        </div>
        <hr>
        <div class="small-muted"><?= e($feedback) ?></div>
      </div>

    </div>
  </div>
  <div class="col-lg-5">
    <div class="card card-soft plant-card p-3 stage-<?= e($stage) ?>">
      <div class="float-doodle one">📚</div>
      <div class="float-doodle two">🌿</div>
      <div class="plant">
        <div class="stem"></div>
        <div class="leaf l1"></div>
        <div class="leaf l2"></div>
        <div class="flower"></div>
        <div class="pot"><div class="soil"></div></div>
      </div>
    </div>
    <div class="small text-center mt-2 small-muted">This is based on your most recent check-in.</div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
