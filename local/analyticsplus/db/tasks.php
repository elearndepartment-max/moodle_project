<?php
defined('MOODLE_INTERNAL') || die();

$tasks = [
    [
        'classname' => 'local_analyticsplus\task\build_sessions',
        'blocking'  => 0,
        'minute'    => '*/15',
        'hour'      => '*',
        'day'       => '*',
        'dayofweek' => '*',
        'month'     => '*',
    ],
    [
        'classname' => 'local_analyticsplus\task\build_completion_grades',
        'blocking'  => 0,
        'minute'    => '15',
        'hour'      => '*/6',
        'day'       => '*',
        'dayofweek' => '*',
        'month'     => '*',
    ],
    [
        'classname' => 'local_analyticsplus\task\score_risk_and_alerts',
        'blocking'  => 0,
        'minute'    => '30',
        'hour'      => '*/1',
        'day'       => '*',
        'dayofweek' => '*',
        'month'     => '*',
    ],
    [
  'classname' => 'local_analyticsplus\task\build_assign_agg',
  'blocking'  => 0,
  'minute'    => '45',
  'hour'      => '*/1',
  'day'       => '*',
  'dayofweek' => '*',
  'month'     => '*',
],
[
  'classname' => 'local_analyticsplus\task\telegram_enrollment_poll',
  'blocking'  => 0,
  'minute'    => '*/2',
  'hour'      => '*',
  'day'       => '*',
  'dayofweek' => '*',
  'month'     => '*',
],
[
  'classname' => 'local_analyticsplus\task\send_notifications',
  'blocking'  => 0,
  'minute'    => '*/5',
  'hour'      => '*',
  'day'       => '*',
  'dayofweek' => '*',
  'month'     => '*',
],

];
