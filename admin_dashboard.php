<?php
$adminName = 'System Administrator';
require_once __DIR__ . '/includes/clearance_schedule_store.php';

$schedule = clearance_schedule_load();
$scheduleMessage = '';
$scheduleMessageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_clearance_schedule'])) {
  $dates = [];
  foreach (['request_open_date', 'signing_start_date', 'signing_end_date'] as $field) {
    $dates[$field] = isset($_POST[$field]) && is_string($_POST[$field]) ? trim($_POST[$field]) : '';
  }

  if (!clearance_schedule_valid_date($dates['request_open_date'])
      || !clearance_schedule_valid_date($dates['signing_start_date'])
      || !clearance_schedule_valid_date($dates['signing_end_date'])) {
    $scheduleMessage = 'Enter a valid date for all three schedule fields.';
    $scheduleMessageType = 'error';
    $schedule = array_merge($schedule, $dates);
  } elseif ($dates['request_open_date'] > $dates['signing_start_date']
      || $dates['signing_start_date'] > $dates['signing_end_date']) {
    $scheduleMessage = 'Dates must be ordered: request opening, signing start, then signing end.';
    $scheduleMessageType = 'error';
    $schedule = array_merge($schedule, $dates);
  } else {
    try {
      $schedule = clearance_schedule_save(
        $dates['request_open_date'],
        $dates['signing_start_date'],
        $dates['signing_end_date']
      );
      $scheduleMessage = 'Clearance schedule saved.';
      $scheduleMessageType = 'success';
    } catch (RuntimeException $error) {
      $scheduleMessage = $error->getMessage();
      $scheduleMessageType = 'error';
      $schedule = array_merge($schedule, $dates);
    }
  }
}

$scheduleStatus = clearance_schedule_status(clearance_schedule_load());
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>E-Clearance | Admin Dashboard</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/notifications.css">
</head>
<body class="dashboard-page">
  <div class="app-shell">
    <aside class="sidebar" id="sidebar">
      <div class="sidebar-brand">
        <img src="assets/images/csa-logo.png" alt="Colegio San Agustin – Biñan" class="csa-logo">
        <div>
          <strong>E-Clearance</strong>
          <small>Admin Portal</small>
        </div>
      </div>

      <nav class="sidebar-nav">
        <a class="nav-item active" href="#overview"><span>⌂</span> Overview</a>
        <a class="nav-item" href="#monitoring"><span>▤</span> Clearance Monitoring</a>
        <a class="nav-item" href="#schedule"><span>▦</span> Clearance Schedule</a>
        <a class="nav-item" href="#users"><span>♙</span> Users &amp; Roles</a>
        <a class="nav-item" href="#routing"><span>↗</span> Routing Rules</a>
        <a class="nav-item" href="#history"><span>◷</span> Transaction History</a>
      </nav>

      <div class="sidebar-help">
        <span class="help-icon">?</span>
        <strong>Administrator tools</strong>
        <p>Set clearance dates, manage user access, and monitor routing.</p>
        <button class="text-button" data-toast="Administrator support is a demo feature.">Get help</button>
      </div>

      <a class="nav-item logout-link" href="index.php"><span>↪</span> Sign Out</a>
    </aside>

    <main class="main-content">
      <header class="topbar">
        <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu">☰</button>
        <div class="topbar-title">
          <p>Academic Year 2026–2027</p>
          <h1>Administrator Dashboard</h1>
        </div>
        <div class="topbar-actions">
          <button class="icon-button" type="button" aria-label="Notifications" data-toast="You have no new administrator notifications.">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path>
              <path d="M10 21h4"></path>
            </svg>
          </button>
          <div class="profile-chip">
            <div class="avatar">SA</div>
            <div><strong><?= htmlspecialchars($adminName) ?></strong><small>Administrator</small></div>
            <span>⌄</span>
          </div>
        </div>
      </header>

      <div class="dashboard-content">
        <section class="admin-nav-section" id="overview">
        <div class="welcome-card">
          <div class="welcome-copy">
            <span class="welcome-label">SYSTEM OVERVIEW</span>
            <h2>Clearance at a glance.</h2>
            <p>Monitor requests across offices and maintain the rules that determine each student's clearance route.</p>
            <a class="btn btn-light" href="#routing">Review Routing Rules <span>→</span></a>
          </div>
        </div>
        </section>

        <section class="panel admin-history-panel admin-nav-section" id="schedule">
          <div class="panel-header">
            <div><span class="section-kicker">Academic year 2026–2027</span><h3>Clearance Schedule</h3></div>
            <span class="status-pill active-status"><?= htmlspecialchars($scheduleStatus['label']) ?></span>
          </div>
          <div class="clearance-schedule-content">
            <p class="schedule-status-message"><?= htmlspecialchars($scheduleStatus['message']) ?></p>
            <?php if ($scheduleMessage !== ''): ?>
            <p class="schedule-feedback <?= htmlspecialchars($scheduleMessageType) ?>" role="<?= $scheduleMessageType === 'error' ? 'alert' : 'status' ?>">
              <?= htmlspecialchars($scheduleMessage) ?>
            </p>
            <?php endif; ?>
            <form class="clearance-schedule-form" method="post">
              <input type="hidden" name="save_clearance_schedule" value="1">
              <div class="form-group">
                <label for="requestOpenDate">Students can start requesting</label>
                <input type="date" id="requestOpenDate" name="request_open_date" value="<?= htmlspecialchars((string)$schedule['request_open_date']) ?>" required>
              </div>
              <div class="form-group">
                <label for="signingStartDate">Signing starts</label>
                <input type="date" id="signingStartDate" name="signing_start_date" value="<?= htmlspecialchars((string)$schedule['signing_start_date']) ?>" required>
              </div>
              <div class="form-group">
                <label for="signingEndDate">Signing ends</label>
                <input type="date" id="signingEndDate" name="signing_end_date" value="<?= htmlspecialchars((string)$schedule['signing_end_date']) ?>" required>
              </div>
              <button class="btn btn-primary" type="submit">Save Schedule</button>
            </form>
            <?php if ($schedule['updated_at'] !== null): ?>
            <small class="schedule-updated">Last updated <?= htmlspecialchars(clearance_schedule_format_date(substr($schedule['updated_at'], 0, 10))) ?></small>
            <?php endif; ?>
          </div>
        </section>

        <div class="admin-content-grid">
          <section class="panel admin-nav-section" id="monitoring">
            <div class="panel-header">
              <div><span class="section-kicker">Live monitoring</span><h3>Requests by Office</h3></div>
              <span class="status-pill active-status">Demo data</span>
            </div>
            <div class="admin-table-wrap">
              <table class="admin-table">
                <thead>
                  <tr><th>Office</th><th>Pending</th><th>Returned</th><th>Approved</th></tr>
                </thead>
                <tbody>
                  <tr><td>Registrar's Office</td><td>3</td><td>0</td><td>16</td></tr>
                  <tr><td>Library</td><td>2</td><td>1</td><td>18</td></tr>
                  <tr><td>Accounting Office</td><td>4</td><td>2</td><td>13</td></tr>
                  <tr><td>Student Affairs</td><td>3</td><td>1</td><td>10</td></tr>
                  <tr><td>Academic Department</td><td>2</td><td>1</td><td>12</td></tr>
                </tbody>
              </table>
            </div>
          </section>
        </div>

        <section class="panel admin-history-panel admin-nav-section" id="users">
          <div class="panel-header">
            <div><span class="section-kicker">Account directory</span><h3>Users and Roles</h3></div>
            <span class="status-pill active-status">Demo records</span>
          </div>
          <div class="admin-user-filters" role="search" aria-label="Filter users">
            <label class="sr-only" for="userRoleFilter">Filter by role</label>
            <select class="table-search" id="userRoleFilter">
              <option value="">All roles</option>
              <option value="administrator">Administrator</option>
              <option value="faculty">Faculty</option>
              <option value="clearing-officer">Clearing Officer</option>
              <option value="student">Student</option>
            </select>
            <label class="sr-only" for="userIdSearch">Search by ID number</label>
            <input class="table-search" type="search" id="userIdSearch" placeholder="Search ID number">
          </div>
          <div class="admin-table-wrap">
            <table class="admin-table" id="usersTable">
              <thead>
                <tr><th>Name</th><th>ID Number</th><th>Email</th><th>Role</th><th>Status</th></tr>
              </thead>
              <tbody>
                <tr data-role="administrator" data-id="ADM-0001"><td>Demo Administrator</td><td>ADM-0001</td><td>admin@example.test</td><td>Administrator</td><td><span class="mini-status success">Active</span></td></tr>
                <tr data-role="faculty" data-id="FAC-0001"><td>Demo Faculty</td><td>FAC-0001</td><td>faculty@example.test</td><td>Faculty</td><td><span class="mini-status success">Active</span></td></tr>
                <tr data-role="clearing-officer" data-id="OFF-0001"><td>Demo Clearing Officer</td><td>OFF-0001</td><td>officer@example.test</td><td>Clearing Officer</td><td><span class="mini-status success">Active</span></td></tr>
                <tr data-role="student" data-id="2026-10482"><td>Demo Student</td><td>2026-10482</td><td>student@example.test</td><td>Student</td><td><span class="mini-status success">Active</span></td></tr>
                <tr class="table-empty" id="usersEmpty" hidden><td colspan="5">No users match these filters.</td></tr>
              </tbody>
            </table>
          </div>
        </section>

        <section class="panel admin-history-panel admin-nav-section" id="routing">
          <div class="panel-header">
            <div><span class="section-kicker">Dynamic approval routing</span><h3>Routing Rules</h3></div>
            <span class="status-pill active-status">Sample configuration</span>
          </div>
          <div class="admin-table-wrap">
            <table class="admin-table">
              <thead>
                <tr><th>Order</th><th>Office</th><th>Route condition</th><th>When not applicable</th></tr>
              </thead>
              <tbody>
                <tr><td>1</td><td>Academic Department</td><td>Student's program matches the department</td><td>Skip this office</td></tr>
                <tr><td>2</td><td>Library</td><td>Student has a library obligation</td><td>Skip this office</td></tr>
                <tr><td>3</td><td>Accounting Office</td><td>Student has an outstanding balance check</td><td>Skip this office</td></tr>
                <tr><td>4</td><td>Registrar's Office</td><td>Required for all students</td><td>Do not skip</td></tr>
              </tbody>
            </table>
          </div>
        </section>

        <section class="panel admin-history-panel admin-nav-section" id="history">
          <div class="panel-header">
            <div><span class="section-kicker">Recent activity</span><h3>Transaction History</h3></div>
            <button type="button" class="text-button" data-toast="Full transaction history is a demo feature.">View all</button>
          </div>
          <div class="admin-table-wrap">
            <table class="admin-table">
              <thead>
                <tr><th>Time</th><th>Student</th><th>Office</th><th>Action</th><th>Status</th></tr>
              </thead>
              <tbody>
                <tr><td>Today, 10:42 AM</td><td>Alex Santos</td><td>Registrar's Office</td><td>Approved request</td><td><span class="mini-status success">Approved</span></td></tr>
                <tr><td>Today, 10:18 AM</td><td>Jamie Reyes</td><td>Accounting Office</td><td>Returned with remarks</td><td><span class="mini-status waiting">Returned</span></td></tr>
                <tr><td>Today, 9:56 AM</td><td>Sam Cruz</td><td>Library</td><td>Submitted clearance</td><td><span class="mini-status waiting">Pending</span></td></tr>
              </tbody>
            </table>
          </div>
        </section>
      </div>
    </main>
  </div>

  <div class="toast" id="toast" role="status" aria-live="polite"></div>
  <script src="assets/js/app.js"></script>
  <script src="assets/js/admin.js"></script>
</body>
</html>
