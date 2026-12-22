<?php
$scheduleStatus = clearance_schedule_status($clearanceSchedule);
$scheduleFields = [
  'Requesting opens' => $clearanceSchedule['request_open_date'],
  'Signing starts' => $clearanceSchedule['signing_start_date'],
  'Signing ends' => $clearanceSchedule['signing_end_date'],
];
?>
<aside class="clearance-schedule-notice <?= htmlspecialchars($scheduleStatus['state']) ?>" aria-live="polite">
  <div class="schedule-notice-heading">
    <strong>Clearance schedule</strong>
    <span class="status-pill active-status"><?= htmlspecialchars($scheduleStatus['label']) ?></span>
  </div>
  <p><?= htmlspecialchars($scheduleStatus['message']) ?></p>
  <dl>
    <?php foreach ($scheduleFields as $label => $date): ?>
    <div>
      <dt><?= htmlspecialchars($label) ?></dt>
      <dd><?= $date === null ? 'To be announced' : htmlspecialchars(clearance_schedule_format_date($date)) ?></dd>
    </div>
    <?php endforeach; ?>
  </dl>
</aside>
