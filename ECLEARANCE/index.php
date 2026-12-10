<?php
$schoolName = 'Colegio San Agustin – Biñan';
$appName = 'E-Clearance';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($appName) ?> | Login</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css?v=<?= @filemtime(__DIR__ . '/assets/css/style.css') ?>">
</head>
<body class="auth-page">
  <div class="auth-shell">
    <section class="auth-brand-panel">
      <div class="brand-pattern" aria-hidden="true"></div>
      <div class="brand-content">
        <div class="brand-top">
          <span class="crest-ring">
            <img src="assets/images/csa-logo.png" alt="<?= htmlspecialchars($schoolName) ?>" class="auth-logo">
          </span>
          <div>
            <p class="eyebrow light"><?= htmlspecialchars($schoolName) ?></p>
            <span class="year-pill">Academic Year 2026–2027</span>
          </div>
        </div>

        <h1>Clearance made <span>simpler.</span></h1>
        <p class="brand-copy">A clean, centralized student clearance experience designed for faster processing, clearer status tracking, and a more organized campus workflow.</p>


        <div class="brand-points">
          <div class="brand-point">
            <span class="icon-chip">✓</span>
            <div>
              <strong>Real-time progress</strong>
              <small>See your clearance status at a glance.</small>
            </div>
          </div>
          <div class="brand-point">
            <span class="icon-chip">↗</span>
            <div>
              <strong>Dynamic routing</strong>
              <small>Only the offices that apply to you.</small>
            </div>
          </div>
          <div class="brand-point">
            <span class="icon-chip">◎</span>
            <div>
              <strong>One secure portal</strong>
              <small>Students and offices stay connected.</small>
            </div>
          </div>
        </div>
      </div>

      <div class="brand-footer">
        <span>CARITAS • VERITAS • UNITAS</span>
        <span>Biñan City, Laguna</span>
      </div>
    </section>

    <main class="auth-form-panel">
      <div class="auth-form-wrap">
        <div class="mobile-brand">
          <img src="assets/images/csa-logo.png" alt="<?= htmlspecialchars($schoolName) ?>" class="auth-logo">
          <div>
            <strong>E-Clearance</strong>
            <small><?= htmlspecialchars($schoolName) ?></small>
          </div>
        </div>

        <div class="form-card">
          <div class="form-heading">
            <span class="section-kicker">Welcome back</span>
            <h2>Sign in to E-Clearance</h2>
            <p>Use your school credentials to track and process clearance.</p>
          </div>

          <form class="auth-form demo-form" data-redirect="dashboard.php">
            <fieldset class="role-picker">
              <legend>Sign in as</legend>
              <div class="role-grid">
                <label class="role-option">
                  <input type="radio" name="user_type" value="student" checked>
                  <span class="role-card"><i>🎓</i><b>Student</b></span>
                </label>
                <label class="role-option">
                  <input type="radio" name="user_type" value="personnel">
                  <span class="role-card"><i>👥</i><b>Personnel</b></span>
                </label>
                <label class="role-option">
                  <input type="radio" name="user_type" value="admin">
                  <span class="role-card"><i>⚙</i><b>Admin</b></span>
                </label>
                <label class="role-option">
                  <input type="radio" name="user_type" value="officer">
                  <span class="role-card"><i>🗂</i><b>Clearing Officer</b></span>
                </label>
                <label class="role-option">
                  <input type="radio" name="user_type" value="faculty">
                  <span class="role-card"><i>👩‍🏫</i><b>Faculty Member</b></span>
                </label>
              </div>
            </fieldset>

            <div class="form-group">
              <label for="email">School Email</label>
              <div class="input-wrap">
                <span class="input-icon">✉</span>
                <input id="email" name="email" type="email" placeholder="name@school.edu.ph" autocomplete="username" required>
              </div>
            </div>

            <div class="form-group">
              <div class="label-row">
                <label for="password">Password</label>
                <button type="button" class="text-link small-link forgot-password-trigger" aria-haspopup="dialog" aria-controls="forgot-password-dialog">Forgot password?</button>
              </div>
              <div class="input-wrap">
                <span class="input-icon">●</span>
                <input id="password" name="password" type="password" placeholder="Enter your password" autocomplete="current-password" required minlength="6">
                <button type="button" class="password-toggle" aria-label="Show password">Show</button>
              </div>
            </div>

            <label class="check-row">
              <input type="checkbox" name="remember">
              <span>Remember me on this device</span>
            </label>

            <button type="submit" class="btn btn-primary btn-block">
              <span>Sign In</span>
              <span class="btn-arrow">→</span>
            </button>
          </form>
          <p class="security-note"><span>🔒</span> Your information is protected and used only for official clearance transactions.</p>
        </div>

        <p class="auth-copyright">© 2026 <?= htmlspecialchars($schoolName) ?> · E-Clearance</p>
      </div>
    </main>
  </div>

  <dialog class="forgot-password-dialog" id="forgot-password-dialog" aria-labelledby="forgot-password-title">
    <div class="dialog-heading">
      <div>
        <span class="section-kicker">Account recovery</span>
        <h2 id="forgot-password-title">Forgot password?</h2>
      </div>
      <button type="button" class="dialog-close" aria-label="Close dialog" data-close-forgot-password>×</button>
    </div>
    <p>Enter your school email address to start resetting your password.</p>
    <form id="forgot-password-form" class="auth-form">
      <div class="form-group">
        <label for="reset-email">School Email</label>
        <input id="reset-email" name="email" type="email" placeholder="name@school.edu.ph" autocomplete="email" required>
      </div>
      <button type="submit" class="btn btn-primary btn-block">Send OTP</button>
      <button type="button" class="btn btn-outline btn-block" data-close-forgot-password>Cancel</button>
    </form>
  </dialog>

  <div class="toast" id="toast" role="status" aria-live="polite"></div>
  <script src="assets/js/app.js?v=<?= @filemtime(__DIR__ . '/assets/js/app.js') ?>"></script>
</body>
</html>
