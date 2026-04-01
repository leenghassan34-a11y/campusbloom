<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth_guard.php';
require_once __DIR__ . '/includes/plant.php';

$user_id = $_SESSION['user']['user_id'];

$stmt = $mysqli->prepare("SELECT * FROM daily_checkins WHERE user_id=? ORDER BY date DESC LIMIT 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$last = $stmt->get_result()->fetch_assoc();
$stmt->close();

$stage = $last['plant_stage'] ?? 'sprout';
$feedback = $last['feedback_message'] ?? feedback_message($stage);
$date = $last['date'] ?? (new DateTime('today'))->format('Y-m-d');
?>
<div class="garden-wrap">
  <div class="card card-soft plant-card p-3 stage-<?= e($stage) ?>">
    <div class="float-doodle one">📘</div>
    <div class="float-doodle two">🌸</div>
    <div class="plant">
      <div class="stem"></div>
      <div class="leaf l1"></div>
      <div class="leaf l2"></div>
      <div class="flower"></div>
      <div class="pot"><div class="soil"></div></div>
    </div>
  </div>

  <div class="card card-soft p-4">
    <div class="d-flex justify-content-between align-items-start">
      <div>
        <h2 class="fw-bold mb-1">My Garden</h2>
        <div class="small-muted">Last check-in: <?= e($date) ?></div>
      </div>
      <span class="badge badge-soft rounded-pill align-self-start"><?= e(ucfirst($stage)) ?></span>
    </div>
    <hr>
    <p class="small-muted mb-3"><?= e($feedback) ?></p>

    <div class="d-grid gap-2">
      <a class="btn btn-primary" href="<?= BASE_URL ?>/checkin.php">Do / Update today’s check-in</a>
      <a class="btn btn-outline-dark" href="<?= BASE_URL ?>/history.php">See history</a>
    </div>

    <?php if ($last): ?>
      <hr>
      <div class="small-muted mb-2">Today’s snapshot</div>
      <div class="row g-2 small">
        <div class="col-6"><div class="p-2 border rounded-3 bg-white">Sleep: <b><?= (int)$last['sleep_hours'] ?>h</b></div></div>
        <div class="col-6"><div class="p-2 border rounded-3 bg-white">Study: <b><?= (int)$last['study_hours'] ?>h</b></div></div>
        <div class="col-6"><div class="p-2 border rounded-3 bg-white">Water: <b><?= (int)$last['water_intake'] ?></b> cups</div></div>
        <div class="col-6"><div class="p-2 border rounded-3 bg-white">Activity: <b><?= e(ucfirst($last['activity_level'])) ?></b></div></div>
        <div class="col-6"><div class="p-2 border rounded-3 bg-white">Mood: <b><?= e(ucfirst($last['mood'])) ?></b></div></div>
        <div class="col-6"><div class="p-2 border rounded-3 bg-white">Energy: <b><?= e(ucfirst($last['energy_level'])) ?></b></div></div>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
