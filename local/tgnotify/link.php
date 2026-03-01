<?php
require(__DIR__ . '/../../config.php');

require_login();
$context = context_system::instance();
require_capability('local/tgnotify:link', $context);

$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/tgnotify/link.php'));
$PAGE->set_title(get_string('linktitle', 'local_tgnotify'));
$PAGE->set_heading(get_string('linktitle', 'local_tgnotify'));

echo $OUTPUT->header();

$token = get_config('local_tgnotify', 'bottoken');
$secret = get_config('local_tgnotify', 'webhooksecret');
if (empty($token) || empty($secret)) {
    echo $OUTPUT->notification(get_string('missingconfig', 'local_tgnotify'), 'notifyproblem');
    echo $OUTPUT->footer();
    exit;
}

require_once(__DIR__ . '/classes/manager.php');

$action = optional_param('action', '', PARAM_ALPHA);
$code = null;

if ($action === 'new') {
    $code = \local_tgnotify\manager::issue_link_code($USER->id);
} else {
    $code = \local_tgnotify\manager::get_active_link_code($USER->id);
}

echo html_writer::tag('p', get_string('linkintro', 'local_tgnotify'));

$botlink = 'https://t.me/' . \local_tgnotify\manager::get_bot_username_hint();
$cmd = '/start ' . s($code);

echo html_writer::tag('pre', $cmd, ['style' => 'font-size: 1.1em; padding: 12px; background:#f7f7f7; border:1px solid #ddd;']);

echo html_writer::div(
    html_writer::link($botlink, 'Open Telegram bot', ['target' => '_blank', 'rel' => 'noopener']),
    'mt-2'
);

$btnurl = new moodle_url('/local/tgnotify/link.php', ['action' => 'new']);
echo html_writer::div(html_writer::link($btnurl, get_string('linkbtn', 'local_tgnotify'), ['class' => 'btn btn-primary']), 'mt-3');

$linked = \local_tgnotify\manager::get_linked_chatid($USER->id);
if ($linked) {
    echo $OUTPUT->notification(get_string('linkedok', 'local_tgnotify') . ' (chat_id: ' . s($linked) . ')', 'notifysuccess');
}

echo $OUTPUT->footer();
