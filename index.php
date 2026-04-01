<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/header.php'; ?>
<div class="hero card-soft mb-4">
  <div class="row align-items-center g-4">
    <div class="col-lg-7">
      <span class="badge badge-soft rounded-pill mb-2">Study + Self-care, gently</span>
      <h1 class="display-6 fw-bold mb-2">A calm campus hub that helps you grow.</h1>
      <p class="lead small-muted mb-3">
        CampusBloom brings your resources, announcements, and a soft habit tracker into one place.
        Every check-in grows your garden — not with pressure, but with care.
      </p>
      <div class="d-flex flex-wrap gap-2">
        <?php if (!is_logged_in()): ?>
          <a class="btn btn-primary" href="<?= BASE_URL ?>/auth/register.php">Get Started</a>
          <a class="btn btn-outline-dark" href="<?= BASE_URL ?>/auth/login.php">I already have an account</a>
        <?php else: ?>
          <a class="btn btn-primary" href="<?= BASE_URL ?>/dashboard.php">Go to Dashboard</a>
          <a class="btn btn-outline-dark" href="<?= BASE_URL ?>/checkin.php">Daily Check-In</a>
        <?php endif; ?>
      </div>
    </div>
    <div class="col-lg-5">
      <div class="card card-soft plant-card stage-bloom p-3">
        <div class="float-doodle one">📚</div>
        <div class="float-doodle two">✨</div>
        <div class="plant">
          <div class="stem"></div>
          <div class="leaf l1"></div>
          <div class="leaf l2"></div>
          <div class="flower"></div>
          <div class="pot"><div class="soil"></div></div>
        </div>
      </div>
      <div class="small text-center mt-2 small-muted">Your garden reflects your last check-in.</div>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-md-4">
    <div class="card card-soft p-3 h-100">
      <h5 class="fw-bold mb-1">Centralized Resources</h5>
      <p class="small-muted mb-0">Access files and materials without hunting through chats and groups.</p>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card card-soft p-3 h-100">
      <h5 class="fw-bold mb-1">Announcements</h5>
      <p class="small-muted mb-0">Stay updated with course posts and important campus notes.</p>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card card-soft p-3 h-100">
      <h5 class="fw-bold mb-1">Soft Habit Tracking</h5>
      <p class="small-muted mb-0">Quick daily check-ins that help you notice patterns over time.</p>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/footer.php'; ?>