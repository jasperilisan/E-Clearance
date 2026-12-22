<?php
$studentName = 'Jasper Ilisan';
$studentId = '2026-10482';
$profileInitials = 'JI';
$subjectRows = range(1, 8);
require_once __DIR__ . '/includes/clearance_schedule_store.php';
$clearanceSchedule = clearance_schedule_load();
$offices = [
  'Digital Printing In-Charge',
  'VP for Student Affair Office',
  'Sports Coordinator',
  'Librarian',
  'Co-curricular Coordinator',
  'Laboratory In-Charge',
  'Guidance Counselling',
  'Registrar',
  'Discipline Coordinator',
  'Records Office',
  'Dean',
  'Accounting',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>E-Clearance | My Clearance</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/notifications.css">
  <link rel="stylesheet" href="assets/css/student-clearance.css">
</head>
<body class="dashboard-page clearance-form-page">
  <div class="app-shell">
    <aside class="sidebar" id="sidebar">
      <div class="sidebar-brand">
        <img src="assets/images/csa-logo.png" alt="Colegio San Agustin – Biñan" class="csa-logo">
        <div>
          <strong>E-Clearance</strong>
          <small>Student Portal</small>
        </div>
      </div>

      <nav class="sidebar-nav">
        <a class="nav-item" href="student_dashboard.php#overview"><span>⌂</span> Overview</a>
        <a class="nav-item active" href="student_clearance.php" aria-current="page"><span>✓</span> My Clearance</a>
        <a class="nav-item" href="student_dashboard.php#requirements"><span>▤</span> Requirements</a>
        <a class="nav-item" href="student_dashboard.php#profile"><span>○</span> Profile</a>
      </nav>

      <div class="sidebar-help">
        <span class="help-icon">?</span>
        <strong>Need help?</strong>
        <p>Contact the Registrar's Office for clearance concerns.</p>
        <button class="text-button" data-toast="Support contact is a demo feature.">Contact support</button>
      </div>

      <a class="nav-item logout-link" href="index.php"><span>↪</span> Sign Out</a>
    </aside>

    <main class="main-content">
      <header class="topbar">
        <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu">☰</button>
        <div class="topbar-title">
          <p>Academic Year 2026–2027</p>
          <h1>My Clearance</h1>
        </div>
        <div class="topbar-actions">
          <button class="icon-button" type="button" aria-label="Notifications" data-toast="You have 3 unread notifications.">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path>
              <path d="M10 21h4"></path>
            </svg>
            <span class="notification-dot"></span>
          </button>
          <div class="profile-chip">
            <div class="avatar"><?= htmlspecialchars($profileInitials) ?></div>
            <div><strong><?= htmlspecialchars($studentName) ?></strong><small><?= htmlspecialchars($studentId) ?></small></div>
            <span>⌄</span>
          </div>
        </div>
      </header>

      <section class="clearance-content">
        <div class="clearance-toolbar">
          <div>
            <span class="section-kicker">Clearance period · Semester 2</span>
            <h2>Student Clearance Form</h2>
          </div>
          <div class="clearance-toolbar-actions">
            <a class="btn btn-outline" href="student_dashboard.php">Back to Overview</a>
            <button class="btn btn-primary" type="button" onclick="window.print()">Print Form</button>
          </div>
        </div>

        <?php include __DIR__ . '/includes/clearance_schedule_notice.php'; ?>

        <article class="clearance-paper" aria-label="Student clearance form">
          <div class="clearance-paper-meta">
            <span>COLLEGE DEPARTMENT</span>
            <span>School Year <b>2026–2027</b> <i></i> Semester <b>2</b></span>
          </div>

          <header class="clearance-form-header">
            <img src="assets/images/csa-logo.png" alt="" class="clearance-form-logo">
            <div class="clearance-school-heading">
              <h2>Colegio San Agustin</h2>
              <p>Biñan, Laguna, Philippines</p>
              <strong>COLLEGE DEPARTMENT</strong>
              <h3>CLEARANCE FORM</h3>
            </div>
            <span class="clearance-form-code">STUDENT<br>CLEARANCE</span>
          </header>

          <section class="clearance-student-fields" aria-label="Student information">
            <div class="clearance-field field-student-number"><span>Student No.</span><b></b></div>
            <div class="clearance-field"><span>Family Name</span><b></b></div>
            <div class="clearance-field"><span>Given Name</span><b></b></div>
            <div class="clearance-field field-initial"><span>M.I.</span><b></b></div>
            <div class="clearance-field field-date"><span>Date</span><b></b></div>
            <div class="clearance-field field-course"><span>Course</span><b></b></div>
            <div class="clearance-field field-year"><span>Year</span><b></b></div>
            <div class="clearance-field field-college"><span>College</span><b></b></div>
          </section>

          <table class="clearance-subject-table">
            <thead>
              <tr>
                <th scope="col">SUBJECT</th>
                <th scope="col">TEACHER</th>
                <th scope="col">SIGNATURE</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($subjectRows as $row): ?>
              <tr>
                <td></td>
                <td></td>
                <td></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>

          <section class="clearance-office-signoffs" aria-label="Office clearance signatures">
            <?php foreach ($offices as $office): ?>
            <div class="clearance-signoff">
              <span class="clearance-signature-line"></span>
              <span><?= htmlspecialchars($office) ?></span>
            </div>
            <?php endforeach; ?>
          </section>
        </article>
      </section>
    </main>
  </div>

  <div class="toast" id="toast" role="status" aria-live="polite"></div>
  <script src="assets/js/app.js"></script>
</body>
</html>
