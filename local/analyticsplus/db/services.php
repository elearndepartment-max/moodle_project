<?php
defined('MOODLE_INTERNAL') || die();

$functions = [
    'local_analyticsplus_user_search' => [
        'classname'   => 'local_analyticsplus\external\user_search',
        'methodname'  => 'execute',
        'description' => 'Search enrolled users in a course for interventions (AJAX autocomplete).',
        'type'        => 'read',
        'ajax'        => true,
        'capabilities'=> 'local/analyticsplus:intervene'
    ],
];
