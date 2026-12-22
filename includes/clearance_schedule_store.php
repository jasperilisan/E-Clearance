<?php
date_default_timezone_set('Asia/Manila');

function clearance_schedule_defaults()
{
  return [
    'request_open_date' => null,
    'signing_start_date' => null,
    'signing_end_date' => null,
    'updated_at' => null,
  ];
}

function clearance_schedule_load()
{
  $path = dirname(__DIR__) . '/database/clearance_schedule.json';
  if (!file_exists($path)) {
    return clearance_schedule_defaults();
  }

  $contents = file_get_contents($path);
  if ($contents === false) {
    throw new RuntimeException('Unable to read the clearance schedule.');
  }

  $schedule = json_decode($contents, true);
  if (!is_array($schedule)) {
    throw new RuntimeException('The saved clearance schedule is invalid.');
  }

  foreach (['request_open_date', 'signing_start_date', 'signing_end_date'] as $field) {
    if (!isset($schedule[$field]) || !clearance_schedule_valid_date($schedule[$field])) {
      throw new RuntimeException('The saved clearance schedule contains an invalid date.');
    }
  }

  if ($schedule['request_open_date'] > $schedule['signing_start_date']
      || $schedule['signing_start_date'] > $schedule['signing_end_date']) {
    throw new RuntimeException('The saved clearance schedule dates are out of order.');
  }

  $schedule['updated_at'] = isset($schedule['updated_at']) && is_string($schedule['updated_at'])
    ? $schedule['updated_at']
    : null;

  return $schedule;
}

function clearance_schedule_valid_date($value)
{
  if (!is_string($value)) {
    return false;
  }

  $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
  $errors = DateTimeImmutable::getLastErrors();

  return $date !== false
    && $date->format('Y-m-d') === $value
    && ($errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0));
}

function clearance_schedule_save($requestOpenDate, $signingStartDate, $signingEndDate)
{
  $schedule = [
    'request_open_date' => $requestOpenDate,
    'signing_start_date' => $signingStartDate,
    'signing_end_date' => $signingEndDate,
    'updated_at' => date(DATE_ATOM),
  ];

  $contents = json_encode($schedule, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
  if ($contents === false) {
    throw new RuntimeException('Unable to encode the clearance schedule.');
  }

  $path = dirname(__DIR__) . '/database/clearance_schedule.json';
  $temporaryPath = tempnam(dirname($path), 'clearance-schedule-');
  if ($temporaryPath === false) {
    throw new RuntimeException('Unable to save the clearance schedule. Check that the database folder is writable.');
  }

  $fileContents = $contents . PHP_EOL;
  $written = file_put_contents($temporaryPath, $fileContents, LOCK_EX);
  if ($written !== strlen($fileContents)) {
    @unlink($temporaryPath);
    throw new RuntimeException('Unable to save the clearance schedule. Check that the database folder is writable.');
  }

  if (!rename($temporaryPath, $path)) {
    @unlink($temporaryPath);
    throw new RuntimeException('Unable to replace the saved clearance schedule.');
  }

  return $schedule;
}

function clearance_schedule_format_date($date)
{
  return (new DateTimeImmutable($date))->format('F j, Y');
}

function clearance_schedule_status($schedule, $today = null)
{
  if ($today === null) {
    $today = date('Y-m-d');
  }

  if ($schedule['request_open_date'] === null) {
    return [
      'state' => 'not-announced',
      'label' => 'Not announced',
      'message' => 'The clearance schedule has not been announced yet.',
    ];
  }

  if ($today < $schedule['request_open_date']) {
    return [
      'state' => 'upcoming',
      'label' => 'Upcoming',
      'message' => 'Clearance requests open on ' . clearance_schedule_format_date($schedule['request_open_date']) . '.',
    ];
  }

  if ($today < $schedule['signing_start_date']) {
    return [
      'state' => 'requests-open',
      'label' => 'Requests open',
      'message' => 'Requests are open. Signing begins on ' . clearance_schedule_format_date($schedule['signing_start_date']) . '.',
    ];
  }

  if ($today <= $schedule['signing_end_date']) {
    return [
      'state' => 'signing-open',
      'label' => 'Signing in progress',
      'message' => 'Signing is open through ' . clearance_schedule_format_date($schedule['signing_end_date']) . '.',
    ];
  }

  return [
    'state' => 'signing-ended',
    'label' => 'Signing ended',
    'message' => 'The signing period ended on ' . clearance_schedule_format_date($schedule['signing_end_date']) . '.',
  ];
}

function clearance_schedule_signing_message($schedule, $today = null)
{
  if ($today === null) {
    $today = date('Y-m-d');
  }

  if ($schedule['signing_start_date'] === null) {
    return 'Signing is unavailable until the schedule is announced.';
  }

  if ($today < $schedule['signing_start_date']) {
    return 'Signing opens on ' . clearance_schedule_format_date($schedule['signing_start_date']) . '.';
  }

  if ($today > $schedule['signing_end_date']) {
    return 'The signing period ended on ' . clearance_schedule_format_date($schedule['signing_end_date']) . '.';
  }

  return 'Signing is currently open.';
}
