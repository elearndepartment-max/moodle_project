<?php
namespace local_tgnotify\task;

defined('MOODLE_INTERNAL') || die();

class cleanup_links extends \core\task\scheduled_task {
    public function get_name(): string {
        return 'Cleanup Telegram link codes';
    }

    public function execute(): void {
        require_once(__DIR__ . '/../manager.php');
        \local_tgnotify\manager::cleanup_expired_links();
    }
}
