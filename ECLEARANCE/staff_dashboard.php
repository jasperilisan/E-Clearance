<?php
// Shared dashboard for Clearing Officers and Faculty Members.
// Open as staff_dashboard.php?role=officer or staff_dashboard.php?role=faculty.
// Demo data only. In the real system the office and role come from the logged-in account.
$role = (($_GET['role'] ?? 'officer') === 'faculty') ? 'faculty' : 'officer';

$profiles = [
  'officer' => [
    'name'        => 'Maria Lopez',
    'greet'       => 'Maria',
    'office'      => 'Library',
    'roleLabel'   => 'Clearing Officer',
    'portal'      => 'Clearing Officer Portal',
    'title'       => 'Clearing Officer Dashboard',
    'checks'      => ['No unreturned books', 'No unpaid library fines', 'Library card surrendered'],
    'types'       => ['Unreturned item', 'Unpaid fine', 'Missing document', 'Other'],
    'returnedRemark' => 'Library fine of the overdue book is still unpaid. Settle it at the library counter, then resubmit.',
    'deficiencies' => [
      ['name' => 'Mika Dela Cruz', 'type' => 'Unpaid fine',     'desc' => 'Overdue book "Database Systems", fine unpaid',   'date' => 'Dec 3, 2026', 'open' => true],
      ['name' => 'Paolo Garcia',   'type' => 'Unreturned item', 'desc' => 'Reference book "Networking Basics" not returned', 'date' => 'Dec 3, 2026', 'open' => true],
      ['name' => 'Jamie Reyes',    'type' => 'Unpaid fine',     'desc' => 'Lost library card replacement fee',               'date' => 'Dec 1, 2026', 'open' => false],
    ],
  ],
  'faculty' => [
    'name'        => 'Prof. Ramon Dela Peña',
    'greet'       => 'Prof. Dela Peña',
    'office'      => 'Academic Department',
    'roleLabel'   => 'Faculty Member',
    'portal'      => 'Faculty Portal',
    'title'       => 'Faculty Dashboard',
    'checks'      => ['Adviser confirmation submitted', 'Grades and class requirements complete', 'Thesis or project requirements submitted'],
    'types'       => ['Missing document', 'Incomplete requirement', 'Other'],
    'returnedRemark' => 'Adviser confirmation is missing. Upload the signed form, then resubmit.',
    'deficiencies' => [
      ['name' => 'Mika Dela Cruz', 'type' => 'Missing document',       'desc' => 'Signed adviser confirmation not submitted',   'date' => 'Dec 3, 2026', 'open' => true],
      ['name' => 'Paolo Garcia',   'type' => 'Incomplete requirement', 'desc' => 'Laboratory report for CS 214 incomplete',      'date' => 'Dec 3, 2026', 'open' => true],
      ['name' => 'Jamie Reyes',    'type' => 'Missing document',       'desc' => 'Unsigned grade slip',                         'date' => 'Dec 1, 2026', 'open' => false],
    ],
  ],
];
$p = $profiles[$role];
$personnelName = $p['name'];
$greetName     = $p['greet'];
$office        = $p['office'];
$roleLabel     = $p['roleLabel'];
$portalLabel   = $p['portal'];
$dashTitle     = $p['title'];
$checks        = $p['checks'];
$deficiencies  = $p['deficiencies'];
$initials      = '';
foreach (preg_split('/\s+/', preg_replace('/^Prof\.\s*/', '', $personnelName)) as $part) { $initials .= strtoupper(mb_substr($part, 0, 1)); }
$initials = mb_substr($initials, 0, 2);

// Sample requests, oldest first. flags: 1 = requirement met, 0 = not met
$requests = [
  ['name' => 'Paolo Garcia',    'id' => '2026-10152', 'program' => 'BS Information Technology', 'year' => '2nd Year', 'submitted' => 'Dec 3, 2026', 'status' => 'pending',  'flags' => '011', 'remarks' => ''],
  ['name' => 'Mika Dela Cruz',  'id' => '2026-10415', 'program' => 'BS Nursing',                'year' => '4th Year', 'submitted' => 'Dec 3, 2026', 'status' => 'returned', 'flags' => '101', 'remarks' => $p['returnedRemark']],
  ['name' => 'Sam Cruz',        'id' => '2026-10388', 'program' => 'BS Education',              'year' => '3rd Year', 'submitted' => 'Dec 4, 2026', 'status' => 'pending',  'flags' => '111', 'remarks' => ''],
  ['name' => 'Jamie Reyes',     'id' => '2026-10274', 'program' => 'BS Accountancy',            'year' => '4th Year', 'submitted' => 'Dec 5, 2026', 'status' => 'pending',  'flags' => '110', 'remarks' => ''],
  ['name' => 'Alex Santos',     'id' => '2026-10311', 'program' => 'BS Information Technology', 'year' => '4th Year', 'submitted' => 'Dec 5, 2026', 'status' => 'pending',  'flags' => '111', 'remarks' => ''],
  ['name' => 'Liza Mendoza',    'id' => '2026-10098', 'program' => 'BS Business Administration','year' => '4th Year', 'submitted' => 'Dec 2, 2026', 'status' => 'approved', 'flags' => '111', 'remarks' => ''],
  ['name' => 'Renz Aquino',     'id' => '2026-10207', 'program' => 'BS Information Technology', 'year' => '3rd Year', 'submitted' => 'Dec 2, 2026', 'status' => 'approved', 'flags' => '111', 'remarks' => ''],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>E-Clearance | <?= htmlspecialchars($dashTitle) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css?v=<?= @filemtime(__DIR__ . '/assets/css/style.css') ?>">
</head>
<body class="dashboard-page">
  <div class="app-shell">
    <aside class="sidebar" id="sidebar">
      <div class="sidebar-brand">
        <img src="assets/images/csa-logo.png" alt="Colegio San Agustin – Biñan" class="csa-logo">
        <div>
          <strong>E-Clearance</strong>
          <small><?= htmlspecialchars($portalLabel) ?></small>
        </div>
      </div>

      <nav class="sidebar-nav">
        <a class="nav-item active" href="#overview"><span>⌂</span> Overview</a>
        <a class="nav-item" href="#queue"><span>▤</span> Request Queue</a>
        <a class="nav-item" href="#deficiencies"><span>!</span> Deficiencies</a>
        <a class="nav-item" href="#activity"><span>◷</span> Recent Activity</a>
      </nav>

      <div class="sidebar-help">
        <span class="help-icon">?</span>
        <strong><?= htmlspecialchars($roleLabel) ?> account</strong>
        <p>Review clearance requests for the <?= htmlspecialchars($office) ?> and record deficiencies.</p>
        <button class="text-button" data-toast="Support contact is a demo feature.">Get help</button>
      </div>

      <a class="nav-item logout-link" href="index.php"><span>↪</span> Sign Out</a>
    </aside>

    <main class="main-content">
      <header class="topbar">
        <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu">☰</button>
        <div class="topbar-title">
          <p>Academic Year 2026–2027</p>
          <h1><?= htmlspecialchars($dashTitle) ?></h1>
        </div>
        <div class="topbar-actions">
          <button class="icon-button" aria-label="Notifications" data-toast="You have no new notifications.">🔔</button>
          <div class="profile-chip">
            <div class="avatar"><?= htmlspecialchars($initials) ?></div>
            <div><strong><?= htmlspecialchars($personnelName) ?></strong><small><?= htmlspecialchars($office) ?> · <?= htmlspecialchars($roleLabel) ?></small></div>
            <span>⌄</span>
          </div>
        </div>
      </header>

      <div class="dashboard-content">
        <section class="admin-nav-section" id="overview">
          <div class="welcome-card">
            <div class="welcome-copy">
              <span class="welcome-label"><?= strtoupper(htmlspecialchars($office)) ?> · CLEARANCE PERIOD</span>
              <h2>Good day, <?= htmlspecialchars($greetName) ?>.</h2>
              <p>Review incoming clearance requests, approve or return them with remarks, and record any deficiencies.</p>
              <div class="welcome-actions">
                <a class="btn btn-light" href="#queue">Open Request Queue <span>→</span></a>
                <div class="next-step" id="nextStep"><b>Oldest pending</b><strong>—</strong><em></em></div>
              </div>
            </div>
            <div class="progress-orb" id="reviewOrb" style="--progress: 0">
              <div class="orb-inner">
                <strong id="orbValue">0%</strong>
                <span>Reviewed</span>
              </div>
            </div>
          </div>

          <div class="stats-grid">
            <article class="stat-card">
              <div class="stat-icon pending">⌛</div>
              <div><span>Pending Review</span><strong data-stat="pending">0</strong><small>awaiting your action</small></div>
            </article>
            <article class="stat-card">
              <div class="stat-icon approved">✓</div>
              <div><span>Approved</span><strong data-stat="approved">0</strong><small>this clearance period</small></div>
            </article>
            <article class="stat-card">
              <div class="stat-icon action">↩</div>
              <div><span>Returned</span><strong data-stat="returned">0</strong><small>waiting on the student</small></div>
            </article>
            <article class="stat-card">
              <div class="stat-icon route">!</div>
              <div><span>Open Deficiencies</span><strong data-stat="deficiencies">0</strong><small>not yet resolved</small></div>
            </article>
          </div>
        </section>

        <div class="content-grid">
          <div class="personnel-main">
            <section class="panel admin-nav-section" id="queue">
              <div class="panel-header">
                <div><span class="section-kicker">Review, approve, return</span><h3>Request Queue</h3></div>
                <span class="status-pill active-status">Demo data</span>
              </div>

              <div class="queue-toolbar">
                <div class="filter-tabs" role="tablist" aria-label="Filter requests">
                  <button type="button" class="filter-tab active" data-filter="all">All <b data-count="all">0</b></button>
                  <button type="button" class="filter-tab" data-filter="pending">Pending <b data-count="pending">0</b></button>
                  <button type="button" class="filter-tab" data-filter="returned">Returned <b data-count="returned">0</b></button>
                  <button type="button" class="filter-tab" data-filter="approved">Approved <b data-count="approved">0</b></button>
                </div>
                <input type="search" class="table-search" id="queueSearch" placeholder="Search student or ID" aria-label="Search requests">
              </div>

              <div class="admin-table-wrap">
                <table class="admin-table queue-table">
                  <thead>
                    <tr><th>Student</th><th>Program</th><th>Submitted</th><th>Status</th><th><span class="sr-only">Action</span></th></tr>
                  </thead>
                  <tbody id="queueBody">
                    <?php foreach ($requests as $r): ?>
                    <tr data-status="<?= htmlspecialchars($r['status']) ?>"
                        data-name="<?= htmlspecialchars($r['name']) ?>"
                        data-id="<?= htmlspecialchars($r['id']) ?>"
                        data-program="<?= htmlspecialchars($r['program']) ?> · <?= htmlspecialchars($r['year']) ?>"
                        data-submitted="<?= htmlspecialchars($r['submitted']) ?>"
                        data-flags="<?= htmlspecialchars($r['flags']) ?>"
                        data-remarks="<?= htmlspecialchars($r['remarks']) ?>">
                      <td>
                        <div class="person-cell">
                          <span class="mini-avatar"><?= htmlspecialchars(strtoupper($r['name'][0] . explode(' ', $r['name'])[1][0])) ?></span>
                          <div><strong><?= htmlspecialchars($r['name']) ?></strong><small><?= htmlspecialchars($r['id']) ?></small></div>
                        </div>
                      </td>
                      <td><?= htmlspecialchars($r['program']) ?><small class="cell-sub"><?= htmlspecialchars($r['year']) ?></small></td>
                      <td><?= htmlspecialchars($r['submitted']) ?></td>
                      <td><span class="mini-status"></span></td>
                      <td class="row-action"><button type="button" class="btn btn-outline btn-sm review-btn">Review</button></td>
                    </tr>
                    <?php endforeach; ?>
                    <tr class="table-empty" id="queueEmpty" hidden><td colspan="5">No requests match your search.</td></tr>
                  </tbody>
                </table>
              </div>
            </section>

            <section class="panel admin-nav-section" id="deficiencies">
              <div class="panel-header">
                <div><span class="section-kicker">Records</span><h3>Recorded Deficiencies</h3></div>
              </div>
              <div class="admin-table-wrap">
                <table class="admin-table def-table">
                  <thead>
                    <tr><th>Student</th><th>Type</th><th>Details</th><th>Recorded</th><th>Status</th><th><span class="sr-only">Action</span></th></tr>
                  </thead>
                  <tbody id="defBody">
                    <?php foreach ($deficiencies as $d): ?>
                    <tr data-open="<?= $d['open'] ? '1' : '0' ?>">
                      <td><?= htmlspecialchars($d['name']) ?></td>
                      <td><?= htmlspecialchars($d['type']) ?></td>
                      <td class="wrap-cell"><?= htmlspecialchars($d['desc']) ?></td>
                      <td><?= htmlspecialchars($d['date']) ?></td>
                      <td><span class="mini-status"></span></td>
                      <td class="row-action"><button type="button" class="btn btn-outline btn-sm resolve-btn">Resolve</button></td>
                    </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            </section>
          </div>

          <aside class="right-column">
            <section class="panel" id="record">
              <div class="panel-header">
                <div><span class="section-kicker">New record</span><h3>Record Deficiency</h3></div>
              </div>
              <form class="def-form" id="defForm" novalidate>
                <div class="form-group">
                  <label for="defStudent">Student</label>
                  <select id="defStudent" name="student" required>
                    <option value="">Select a student</option>
                    <?php foreach ($requests as $r): ?>
                    <option value="<?= htmlspecialchars($r['name']) ?>"><?= htmlspecialchars($r['name']) ?> (<?= htmlspecialchars($r['id']) ?>)</option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="form-group">
                  <label for="defType">Deficiency type</label>
                  <select id="defType" name="type" required>
                    <?php foreach ($p['types'] as $t): ?>
                    <option><?= htmlspecialchars($t) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="form-group">
                  <label for="defDesc">Details</label>
                  <textarea id="defDesc" name="desc" rows="3" placeholder="Describe what the student needs to settle" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Record Deficiency</button>
              </form>
            </section>

            <section class="panel admin-nav-section" id="activity">
              <div class="panel-header">
                <div><span class="section-kicker">Latest</span><h3>Recent Activity</h3></div>
              </div>
              <ul class="activity-list" id="activityList">
                <li><span class="activity-dot ok"></span><div><strong>Approved Liza Mendoza</strong><small>Dec 5, 2026 · 2:10 PM</small></div></li>
                <li><span class="activity-dot ok"></span><div><strong>Approved Renz Aquino</strong><small>Dec 5, 2026 · 11:42 AM</small></div></li>
                <li><span class="activity-dot warn"></span><div><strong>Returned Mika Dela Cruz</strong><small>Dec 4, 2026 · 3:25 PM</small></div></li>
              </ul>
            </section>
          </aside>
        </div>
      </div>
    </main>
  </div>

  <dialog class="review-dialog" id="review-dialog" aria-labelledby="review-title">
    <div class="dialog-heading">
      <div>
        <span class="section-kicker">Review request · <?= htmlspecialchars($office) ?></span>
        <h2 id="review-title">Student name</h2>
        <p class="review-meta" id="reviewMeta"></p>
      </div>
      <button type="button" class="dialog-close" aria-label="Close dialog" data-close-review>×</button>
    </div>

    <div class="review-status" id="reviewStatus"></div>

    <fieldset class="review-checks">
      <legend>Requirements checked</legend>
      <?php foreach ($checks as $i => $label): ?>
      <label class="check-row"><input type="checkbox" data-check="<?= $i ?>"><span><?= htmlspecialchars($label) ?></span></label>
      <?php endforeach; ?>
    </fieldset>

    <div class="form-group">
      <label for="reviewRemarks">Remarks <span class="optional">(required when returning)</span></label>
      <textarea id="reviewRemarks" rows="3" placeholder="Tell the student what to fix before resubmitting"></textarea>
    </div>

    <div class="review-actions" id="reviewActions">
      <button type="button" class="btn btn-primary" id="approveBtn">Approve</button>
      <button type="button" class="btn btn-outline" id="returnBtn">Return with remarks</button>
      <button type="button" class="text-button" id="deficiencyBtn">Record deficiency instead</button>
    </div>
  </dialog>

  <div class="toast" id="toast" role="status" aria-live="polite"></div>
  <script src="assets/js/app.js?v=<?= @filemtime(__DIR__ . '/assets/js/app.js') ?>"></script>
  <script src="assets/js/staff.js?v=<?= @filemtime(__DIR__ . '/assets/js/staff.js') ?>"></script>
</body>
</html>
