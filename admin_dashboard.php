<?php
$adminName = 'System Administrator';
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
        <a class="nav-item" href="#management"><span>⚙</span> System Setup</a>
        <a class="nav-item" href="#users"><span>♙</span> Users &amp; Roles</a>
        <a class="nav-item" href="#offices"><span>▣</span> Offices &amp; Requirements</a>
        <a class="nav-item" href="#routing"><span>↗</span> Routing Rules</a>
        <a class="nav-item" href="#history"><span>◷</span> Transaction History</a>
      </nav>

      <div class="sidebar-help">
        <span class="help-icon">?</span>
        <strong>Administrator tools</strong>
        <p>Manage users, offices, requirements, and clearance routing.</p>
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
          <div class="progress-orb admin-orb" style="--progress: 55">
            <div class="orb-inner">
              <strong>55%</strong>
              <span>Completed</span>
            </div>
          </div>
        </div>

        <div class="stats-grid">
          <article class="stat-card">
            <div class="stat-icon route">▤</div>
            <div><span>Total Requests</span><strong>42</strong><small>this clearance period</small></div>
          </article>
          <article class="stat-card">
            <div class="stat-icon pending">◷</div>
            <div><span>Pending</span><strong>14</strong><small>awaiting office review</small></div>
          </article>
          <article class="stat-card">
            <div class="stat-icon action">!</div>
            <div><span>Returned</span><strong>5</strong><small>student action required</small></div>
          </article>
          <article class="stat-card">
            <div class="stat-icon approved">✓</div>
            <div><span>Completed</span><strong>23</strong><small>all applicable offices approved</small></div>
          </article>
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

          <section class="panel admin-management-panel admin-nav-section" id="management">
            <div class="panel-header">
              <div><span class="section-kicker">Configuration</span><h3>System Setup</h3></div>
            </div>
            <div class="admin-management-list">
              <a class="admin-management-item" href="#users">
                <span class="admin-management-icon">♙</span>
                <span><strong>Users and Roles</strong><small>Manage student, faculty, officer, and admin accounts</small></span>
                <span class="admin-management-arrow">→</span>
              </a>
              <a class="admin-management-item" href="#offices">
                <span class="admin-management-icon">▣</span>
                <span><strong>Offices and Requirements</strong><small>Maintain participating offices and clearance requirements</small></span>
                <span class="admin-management-arrow">→</span>
              </a>
              <a class="admin-management-item" href="#routing">
                <span class="admin-management-icon">↗</span>
                <span><strong>Routing Rules</strong><small>Set conditions by program, year level, and requirements</small></span>
                <span class="admin-management-arrow">→</span>
              </a>
            </div>
          </section>
        </div>

        <section class="panel admin-history-panel admin-nav-section" id="users">
          <div class="panel-header">
            <div><span class="section-kicker">Account directory</span><h3>Users and Roles</h3></div>
            <span class="status-pill active-status">Demo records</span>
          </div>
          <div class="admin-table-wrap">
            <table class="admin-table">
              <thead>
                <tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th></tr>
              </thead>
              <tbody>
                <tr><td>Demo Administrator</td><td>admin@example.test</td><td>Administrator</td><td><span class="mini-status success">Active</span></td></tr>
                <tr><td>Demo Faculty</td><td>faculty@example.test</td><td>Faculty</td><td><span class="mini-status success">Active</span></td></tr>
                <tr><td>Demo Clearing Officer</td><td>officer@example.test</td><td>Clearing Officer</td><td><span class="mini-status success">Active</span></td></tr>
                <tr><td>Demo Student</td><td>student@example.test</td><td>Student</td><td><span class="mini-status success">Active</span></td></tr>
              </tbody>
            </table>
          </div>
        </section>

        <section class="panel admin-history-panel admin-nav-section" id="offices">
          <div class="panel-header">
            <div><span class="section-kicker">Clearance setup</span><h3>Offices and Requirements</h3></div>
            <span class="status-pill active-status">Demo rules</span>
          </div>
          <div class="admin-table-wrap">
            <table class="admin-table">
              <thead>
                <tr><th>Office</th><th>Requirement</th><th>Applies to</th></tr>
              </thead>
              <tbody>
                <tr><td>Registrar's Office</td><td>Student record verification</td><td>All students</td></tr>
                <tr><td>Library</td><td>Books and penalties</td><td>Students with library obligations</td></tr>
                <tr><td>Accounting Office</td><td>Account balance</td><td>Students with outstanding balances</td></tr>
                <tr><td>Academic Department</td><td>Department approval</td><td>Student's academic program</td></tr>
                <tr><td>Laboratory / Equipment Office</td><td>Equipment accountability</td><td>Applicable programs and records</td></tr>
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
</body>
</html>
