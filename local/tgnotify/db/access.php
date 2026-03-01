<?php
defined('MOODLE_INTERNAL') || die();

$capabilities = [
    'local/tgnotify:link' => [
        'riskbitmask' => RISK_PERSONAL,
        'captype' => 'read',
        'contextlevel' => CONTEXT_SYSTEM,
        'archetypes' => [
            'user' => CAP_ALLOW
        ],
    ],
];
