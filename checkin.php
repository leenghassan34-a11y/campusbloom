<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth_guard.php';
require_once __DIR__ . '/includes/plant.php';

$user_id = $_SESSION['user']['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $date = (new DateTime('today'))->format('Y-m-d');
  $sleep = (int)($_POST['sleep_hours'] ?? 0);
  $study = (int)($_POST['study_hours'] ?? 0);
  $water = (int)($_POST['water_intake'] ?? 0);
  $activity = $_POST['activity_level'] ?? 'low';
  $mood = $_POST['mood'] ?? 'okay';
  $energy = $_POST['energy_level'] ?? 'medium';

  $score = calc_checkin_score($sleep, $study, $water, $activity, $mood, $energy);
  $stage = plant_stage_from_score($score);
  $feedback = feedback_message($stage);

  // One check-in per day per user: update if exists
  $stmt = $mysqli->prepare("SELECT checkin_id FROM daily_checkins WHERE user_id=? AND date=? LIMIT 1");
  $stmt->bind_param("is", $user_id, $date);
  $stmt->execute();
  $existing = $stmt->get_result()->fetch_assoc();
  $stmt->close();

  if ($existing) {
    $stmt2 = $mysqli->prepare("UPDATE daily_checkins SET sleep_hours=?, study_hours=?, water_intake=?, activity_level=?, mood=?, energy_level=?, score=?, plant_stage=?, feedback_message=? WHERE checkin_id=?");
    $stmt2->bind_param("iiisssissi", $sleep, $study, $water, $activity, $mood, $energy, $score, $stage, $feedback, $existing['checkin_id']);
    $stmt2->execute();
    $stmt2->close();
    flash_set('success', 'Today’s check-in updated ✨');
  } else {
    $stmt2 = $mysqli->prepare("INSERT INTO daily_checkins (user_id, date, sleep_hours, study_hours, water_intake, activity_level, mood, energy_level, score, plant_stage, feedback_message) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
    $stmt2->bind_param("isiiisssiss", $user_id, $date, $sleep, $study, $water, $activity, $mood, $energy, $score, $stage, $feedback);
    $stmt2->execute();
    $stmt2->close();
    flash_set('success', 'Check-in saved 🌱');
  }

  redirect('/garden.php');
}
?>
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card card-soft p-4">
      <h2 class="fw-bold mb-1">Daily Check-In</h2>
      <p class="small-muted mb-3">Quick, honest, gentle. No perfect days required.</p>

      <form method="post">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Sleep hours</label>
            <input type="number" min="0" max="12" class="form-control" name="sleep_hours" value="7" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Study hours</label>
            <input type="number" min="0" max="12" class="form-control" name="study_hours" value="2" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Water cups</label>
            <input type="number" min="0" max="15" class="form-control" name="water_intake" value="5" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Activity level</label>
            <select class="form-select" name="activity_level">
              <option value="low">Low</option>
              <option value="medium" selected>Medium</option>
              <option value="high">High</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label">Mood</label>
            <select class="form-select" name="mood">
              <option value="happy">Happy</option>
              <option value="calm">Calm</option>
              <option value="okay" selected>Okay</option>
              <option value="stressed">Stressed</option>
              <option value="sad">Sad</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label">Energy level</label>
            <select class="form-select" name="energy_level">
              <option value="low">Low</option>
              <option value="medium" selected>Medium</option>
              <option value="high">High</option>
            </select>
          </div>
        </div>

        <div class="d-flex justify-content-end mt-4">
          <button class="btn btn-primary">Save Check-In</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
