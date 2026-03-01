<?php
defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_tgnotify', get_string('pluginname', 'local_tgnotify'));

    $settings->add(new admin_setting_configtext(
        'local_tgnotify/bottoken',
        get_string('bottoken', 'local_tgnotify'),
        get_string('bottoken_desc', 'local_tgnotify'),
        ''
    ));

    $settings->add(new admin_setting_configtext(
        'local_tgnotify/webhooksecret',
        get_string('webhooksecret', 'local_tgnotify'),
        get_string('webhooksecret_desc', 'local_tgnotify'),
        ''
    ));

    $settings->add(new admin_setting_configduration(
        'local_tgnotify/code_ttl',
        get_string('code_ttl', 'local_tgnotify'),
        get_string('code_ttl_desc', 'local_tgnotify'),
        600 // 10 minutes
    ));

    $ADMIN->add('localplugins', $settings);
}
