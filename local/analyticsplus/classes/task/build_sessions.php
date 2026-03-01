<?php
namespace local_analyticsplus\task;

use core\task\scheduled_task;
use local_analyticsplus\local\log_sessionizer;

defined('MOODLE_INTERNAL') || die();

class build_sessions extends scheduled_task {
    public function get_name(): string {
        return get_string('task_build_sessions', 'local_analyticsplus');
    }

    public function execute(): void {
        mtrace('[analyticsplus] build_sessions started');
        log_sessionizer::run_incremental();
        mtrace('[analyticsplus] build_sessions finished');
    }
}
