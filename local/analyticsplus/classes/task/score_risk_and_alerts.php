<?php
namespace local_analyticsplus\task;

use core\task\scheduled_task;
use local_analyticsplus\local\risk_engine;

defined('MOODLE_INTERNAL') || die();

class score_risk_and_alerts extends scheduled_task {
    public function get_name(): string {
        return get_string('task_score_risk_and_alerts', 'local_analyticsplus');
    }

    public function execute(): void {
        mtrace('[analyticsplus] score_risk_and_alerts started');
        risk_engine::score_all_courses();
        risk_engine::evaluate_alert_rules();
        mtrace('[analyticsplus] score_risk_and_alerts finished');
    }
}
