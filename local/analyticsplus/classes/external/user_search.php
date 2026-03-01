<?php
namespace local_analyticsplus\external;

defined('MOODLE_INTERNAL') || die();

require_once($GLOBALS['CFG']->libdir . '/externallib.php');

use external_api;
use external_function_parameters;
use external_value;
use external_single_structure;
use external_multiple_structure;

class user_search extends external_api {

    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'courseid' => new external_value(PARAM_INT, 'Course ID'),
            'query'    => new external_value(PARAM_RAW_TRIMMED, 'Search term', VALUE_DEFAULT, ''),
            'page'     => new external_value(PARAM_INT, 'Page number (0-based)', VALUE_DEFAULT, 0),
            'pagesize' => new external_value(PARAM_INT, 'Page size', VALUE_DEFAULT, 20),
        ]);
    }

    public static function execute_returns() {
        return new external_single_structure([
            'results' => new external_multiple_structure(
                new external_single_structure([
                    'id'   => new external_value(PARAM_INT, 'User ID'),
                    'text' => new external_value(PARAM_TEXT, 'Label'),
                ])
            ),
            'more' => new external_value(PARAM_BOOL, 'Whether more results exist'),
        ]);
    }

    public static function execute(int $courseid, string $query = '', int $page = 0, int $pagesize = 20): array {
        global $DB, $USER;

        $params = self::validate_parameters(self::execute_parameters(), [
            'courseid' => $courseid,
            'query' => $query,
            'page' => $page,
            'pagesize' => $pagesize,
        ]);

        $courseid = (int)$params['courseid'];
        $query = trim((string)$params['query']);
        $page = max(0, (int)$params['page']);
        $pagesize = max(5, min(50, (int)$params['pagesize']));

        // Capability check in course context.
        $context = \context_course::instance($courseid);
        self::validate_context($context);
        require_capability('local/analyticsplus:intervene', $context);

        // Search only enrolled users (active enrolments).
        // We also exclude deleted users.
        $wheresearch = '';
        $sqlparams = ['courseid' => $courseid];

        if ($query !== '') {
            // Basic search on firstname/lastname/email
            $wheresearch = " AND ( " .
                $DB->sql_like('u.firstname', ':q1', false, false) . " OR " .
                $DB->sql_like('u.lastname',  ':q2', false, false) . " OR " .
                $DB->sql_like('u.email',     ':q3', false, false) .
            " )";
            $like = '%' . $DB->sql_like_escape($query) . '%';
            $sqlparams['q1'] = $like;
            $sqlparams['q2'] = $like;
            $sqlparams['q3'] = $like;
        }

        $offset = $page * $pagesize;

        // Fetch one extra row to detect "more".
        $limit = $pagesize + 1;

        $sql = "
            SELECT DISTINCT u.id, u.firstname, u.lastname, u.email
              FROM {user} u
              JOIN {user_enrolments} ue ON ue.userid = u.id AND ue.status = 0
              JOIN {enrol} e ON e.id = ue.enrolid AND e.courseid = :courseid AND e.status = 0
             WHERE u.deleted = 0
                   $wheresearch
          ORDER BY u.lastname, u.firstname
        ";

        // moodle DB layer doesn't accept LIMIT/OFFSET placeholders for all drivers; inject ints safely:
        $sql .= " LIMIT " . (int)$limit . " OFFSET " . (int)$offset;

        $rows = $DB->get_records_sql($sql, $sqlparams);

        $results = [];
        foreach ($rows as $r) {
            $results[] = [
                'id' => (int)$r->id,
                'text' => trim($r->lastname . ' ' . $r->firstname) . ' (' . $r->email . ')',
            ];
        }

        $more = false;
        if (count($results) > $pagesize) {
            $more = true;
            $results = array_slice($results, 0, $pagesize);
        }

        return ['results' => $results, 'more' => $more];
    }
}
