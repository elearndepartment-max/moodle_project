<?php
defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_analyticsplus', get_string('settings_title', 'local_analyticsplus'));

    // ---- Sessionization
    $settings->add(new admin_setting_configtext(
        'local_analyticsplus/session_timeout_min',
        get_string('session_timeout_min', 'local_analyticsplus'),
        get_string('session_timeout_min_desc', 'local_analyticsplus'),
        15,
        PARAM_INT
    ));

    $settings->add(new admin_setting_configtext(
        'local_analyticsplus/max_gap_count_sec',
        get_string('max_gap_count_sec', 'local_analyticsplus'),
        get_string('max_gap_count_sec_desc', 'local_analyticsplus'),
        300,
        PARAM_INT
    ));

    $settings->add(new admin_setting_configtext(
        'local_analyticsplus/log_lag_sec',
        get_string('log_lag_sec', 'local_analyticsplus'),
        get_string('log_lag_sec_desc', 'local_analyticsplus'),
        180,
        PARAM_INT
    ));

    // ---- Risk thresholds
    $settings->add(new admin_setting_configtext(
        'local_analyticsplus/risk_high_min',
        get_string('risk_high_min', 'local_analyticsplus'),
        get_string('risk_high_min_desc', 'local_analyticsplus'),
        70,
        PARAM_INT
    ));

    $settings->add(new admin_setting_configtext(
        'local_analyticsplus/risk_medium_min',
        get_string('risk_medium_min', 'local_analyticsplus'),
        get_string('risk_medium_min_desc', 'local_analyticsplus'),
        40,
        PARAM_INT
    ));

    // ---- Pass threshold
    $settings->add(new admin_setting_configtext(
        'local_analyticsplus/pass_percent',
        get_string('pass_percent', 'local_analyticsplus'),
        get_string('pass_percent_desc', 'local_analyticsplus'),
        60,
        PARAM_INT
    ));

    // ---- Weights (sum to 100 recommended)
    $settings->add(new admin_setting_configtext('local_analyticsplus/w_recency', get_string('w_recency', 'local_analyticsplus'),
        get_string('w_recency_desc', 'local_analyticsplus'), 25, PARAM_INT));
    $settings->add(new admin_setting_configtext('local_analyticsplus/w_engagement', get_string('w_engagement', 'local_analyticsplus'),
        get_string('w_engagement_desc', 'local_analyticsplus'), 20, PARAM_INT));
    $settings->add(new admin_setting_configtext('local_analyticsplus/w_progress', get_string('w_progress', 'local_analyticsplus'),
        get_string('w_progress_desc', 'local_analyticsplus'), 25, PARAM_INT));
    $settings->add(new admin_setting_configtext('local_analyticsplus/w_performance', get_string('w_performance', 'local_analyticsplus'),
        get_string('w_performance_desc', 'local_analyticsplus'), 20, PARAM_INT));
    $settings->add(new admin_setting_configtext('local_analyticsplus/w_discipline', get_string('w_discipline', 'local_analyticsplus'),
        get_string('w_discipline_desc', 'local_analyticsplus'), 10, PARAM_INT));

    // ---- Engagement thresholds
    $settings->add(new admin_setting_configtext(
        'local_analyticsplus/eng_active7_low_sec',
        get_string('eng_active7_low_sec', 'local_analyticsplus'),
        get_string('eng_active7_low_sec_desc', 'local_analyticsplus'),
        600, // 10 min
        PARAM_INT
    ));
    $settings->add(new admin_setting_configtext(
        'local_analyticsplus/eng_events7_low',
        get_string('eng_events7_low', 'local_analyticsplus'),
        get_string('eng_events7_low_desc', 'local_analyticsplus'),
        20,
        PARAM_INT
    ));

    // ---- Alerts default cooldown
    $settings->add(new admin_setting_configtext(
        'local_analyticsplus/default_cooldown_hours',
        get_string('default_cooldown_hours', 'local_analyticsplus'),
        get_string('default_cooldown_hours_desc', 'local_analyticsplus'),
        24,
        PARAM_INT
    ));

    // ---- Scope options (teacher only vs category supervisor later)
    $settings->add(new admin_setting_configselect(
        'local_analyticsplus/scope_mode',
        get_string('scope_mode', 'local_analyticsplus'),
        get_string('scope_mode_desc', 'local_analyticsplus'),
        'teacheronly',
        [
            'teacheronly' => get_string('scope_teacheronly', 'local_analyticsplus'),
            'teacher_category' => get_string('scope_teacher_category', 'local_analyticsplus'),
        ]
    ));
    $settings->add(new admin_setting_configtext(
        'local_analyticsplus/intervention_window_days',
        get_string('intervention_window_days', 'local_analyticsplus'),
        get_string('intervention_window_days_desc', 'local_analyticsplus'),
        7,
        PARAM_INT
        ));
        $settings->add(new admin_setting_configtext(
        'local_analyticsplus/late_window_days',
        get_string('late_window_days', 'local_analyticsplus'),
        get_string('late_window_days_desc', 'local_analyticsplus'),
        14,
        PARAM_INT
    ));

    $settings->add(new admin_setting_configtext(
        'local_analyticsplus/late_medium_threshold',
        get_string('late_medium_threshold', 'local_analyticsplus'),
        get_string('late_medium_threshold_desc', 'local_analyticsplus'),
        1,
        PARAM_INT
    ));

    $settings->add(new admin_setting_configtext(
        'local_analyticsplus/late_high_threshold',
        get_string('late_high_threshold', 'local_analyticsplus'),
        get_string('late_high_threshold_desc', 'local_analyticsplus'),
        3,
        PARAM_INT
    ));
$settings->add(new admin_setting_configtext(
    'local_analyticsplus/summary_lookback_days',
    get_string('summary_lookback_days', 'local_analyticsplus'),
    get_string('summary_lookback_days_desc', 'local_analyticsplus'),
    90,
    PARAM_INT
));

$settings->add(new admin_setting_configtext(
    'local_analyticsplus/summary_max_interventions',
    get_string('summary_max_interventions', 'local_analyticsplus'),
    get_string('summary_max_interventions_desc', 'local_analyticsplus'),
    1000,
    PARAM_INT
));
$settings->add(new admin_setting_configtext(
    'local_analyticsplus/telegram_bot_token',
    'Telegram bot token',
    'Token from @BotFather.',
    '',
    PARAM_TEXT
));

$settings->add(new admin_setting_configtext(
    'local_analyticsplus/telegram_bot_username',
    'Telegram bot username',
    'Example: MyUniversityBot (without @).',
    '',
    PARAM_ALPHANUMEXT
));
// --- Messaging channels ---
$settings->add(new admin_setting_configcheckbox(
    'local_analyticsplus/notify_email_enabled',
    get_string('notify_email_enabled', 'local_analyticsplus'),
    get_string('notify_email_enabled_desc', 'local_analyticsplus'),
    1
));

$settings->add(new admin_setting_configcheckbox(
    'local_analyticsplus/notify_telegram_enabled',
    get_string('notify_telegram_enabled', 'local_analyticsplus'),
    get_string('notify_telegram_enabled_desc', 'local_analyticsplus'),
    0
));

$settings->add(new admin_setting_configtextarea(
    'local_analyticsplus/message_template',
    get_string('message_template', 'local_analyticsplus'),
    get_string('message_template_desc', 'local_analyticsplus'),
    "Hello {firstname},\n\nThis is a notice regarding course: {coursename}\n\n{body}\n\nRegards,\n{teachername}",
    PARAM_TEXT
));
// --- Notification queue ---
$settings->add(new admin_setting_configtext(
    'local_analyticsplus/notify_batch_size',
    get_string('notify_batch_size', 'local_analyticsplus'),
    get_string('notify_batch_size_desc', 'local_analyticsplus'),
    50,
    PARAM_INT
));

$settings->add(new admin_setting_configtext(
    'local_analyticsplus/notify_max_attempts',
    get_string('notify_max_attempts', 'local_analyticsplus'),
    get_string('notify_max_attempts_desc', 'local_analyticsplus'),
    5,
    PARAM_INT
));

$settings->add(new admin_setting_configtext(
    'local_analyticsplus/notify_retry_base_sec',
    get_string('notify_retry_base_sec', 'local_analyticsplus'),
    get_string('notify_retry_base_sec_desc', 'local_analyticsplus'),
    300, // 5 minutes
    PARAM_INT
));

// --- Telegram updates polling (enrollment) ---
$settings->add(new admin_setting_configtext(
    'local_analyticsplus/telegram_updates_poll_sec',
    get_string('telegram_updates_poll_sec', 'local_analyticsplus'),
    get_string('telegram_updates_poll_sec_desc', 'local_analyticsplus'),
    300,
    PARAM_INT
));


    $ADMIN->add('localplugins', $settings);
}
