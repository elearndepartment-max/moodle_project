<?php
namespace local_analyticsplus\local;

use stdClass;

defined('MOODLE_INTERNAL') || die();

final class log_sessionizer {

    /**
     * Build sessions incrementally from mdl_logstore_standard_log.
     * Writes into ap_session and ap_user_course_daily, updates ap_log_cursor.
     */
    public static function run_incremental(int $limit = 200000): void {
        global $DB;

        $cursor = $DB->get_record('ap_log_cursor', ['id' => 1]);
        if (!$cursor) {
            $cursor = (object)['id' => 1, 'lastlogid' => 0, 'lasttimecreated' => 0];
            $DB->insert_record('ap_log_cursor', $cursor);
        }

        $cutoff = time() - config::log_lag_sec();


        // Fetch logs > lastlogid and <= cutoff
        $sql = "SELECT id, userid, courseid, timecreated
                  FROM {logstore_standard_log}
                 WHERE id > :lastid
                   AND timecreated <= :cutoff
                   AND courseid > 0
                   AND userid > 0
              ORDER BY userid ASC, courseid ASC, timecreated ASC, id ASC";
        $params = ['lastid' => $cursor->lastlogid, 'cutoff' => $cutoff];

        $rs = $DB->get_recordset_sql($sql, $params, 0, $limit);

        $currentkey = null;
        $prevtime = null;

        $session = null; // (object) current session being built
        $maxid = $cursor->lastlogid;
        $maxtime = $cursor->lasttimecreated;

        foreach ($rs as $row) {
            $maxid = max($maxid, (int)$row->id);
            $maxtime = max($maxtime, (int)$row->timecreated);

            $key = $row->userid . ':' . $row->courseid;

            if ($currentkey !== $key) {
                // flush previous session
                if ($session) {
                    self::flush_session($session);
                }
                $currentkey = $key;
                $prevtime = null;
                $session = self::new_session((int)$row->userid, (int)$row->courseid, (int)$row->timecreated);
            }

            // Same user+course stream
            if ($prevtime === null) {
                $prevtime = (int)$row->timecreated;
                $session->eventcount++;
                self::accumulate_daily($row->userid, $row->courseid, $row->timecreated, 0, 1, $row->timecreated);
                continue;
            }

            $gap = (int)$row->timecreated - $prevtime;

            if ($gap > config::session_timeout_sec()) {
                // end current session, start new
                self::flush_session($session);
                $session = self::new_session((int)$row->userid, (int)$row->courseid, (int)$row->timecreated);
                $prevtime = (int)$row->timecreated;
                $session->eventcount++;
                self::accumulate_daily($row->userid, $row->courseid, $row->timecreated, 0, 1, $row->timecreated);
                continue;
            }

            // within session: cap the gap
            $add = min(max(0, $gap), config::max_gap_count_sec());
            $session->durationsec += $add;
            $session->endtime = (int)$row->timecreated;
            $session->eventcount++;

            self::accumulate_daily($row->userid, $row->courseid, $row->timecreated, $add, 1, $row->timecreated);

            $prevtime = (int)$row->timecreated;
        }

        $rs->close();

        if ($session) {
            self::flush_session($session);
        }

        // Update cursor
        $cursor->lastlogid = $maxid;
        $cursor->lasttimecreated = $maxtime;
        $DB->update_record('ap_log_cursor', $cursor);
    }

    private static function new_session(int $userid, int $courseid, int $starttime): stdClass {
        $s = new stdClass();
        $s->userid = $userid;
        $s->courseid = $courseid;
        $s->starttime = $starttime;
        $s->endtime = $starttime;
        $s->durationsec = 0;
        $s->eventcount = 0;
        return $s;
    }

   private static function flush_session(\stdClass $session): void {
    global $DB;

    if ($session->eventcount <= 0) {
        return;
    }

    $now = time();
    $rec = (object)[
        'userid' => $session->userid,
        'courseid' => $session->courseid,
        'starttime' => $session->starttime,
        'endtime' => $session->endtime,
        'durationsec' => $session->durationsec,
        'eventcount' => $session->eventcount,
        'timecreated' => $now,
    ];
    $DB->insert_record('ap_session', $rec);

    // Increment sessionscount in daily aggregate for the start day
    $day = gmdate('Y-m-d', $session->starttime);
    $key = ['day' => $day, 'userid' => $session->userid, 'courseid' => $session->courseid];
    $existing = $DB->get_record('ap_user_course_daily', $key);

    if (!$existing) {
        // If daily record doesn't exist yet, create it with sessionscount=1
        $d = (object)($key + [
            'eventscount' => 0,
            'activesec' => 0,
            'sessionscount' => 1,
            'lasteventtime' => $session->endtime,
            'timemodified' => $now,
        ]);
        $DB->insert_record('ap_user_course_daily', $d);
        return;
    }

    $existing->sessionscount = ((int)$existing->sessionscount) + 1;
    $existing->lasteventtime = max((int)$existing->lasteventtime, (int)$session->endtime);
    $existing->timemodified = $now;
    $DB->update_record('ap_user_course_daily', $existing);
}


    /**
     * Upsert into ap_user_course_daily by (day, userid, courseid)
     */
    private static function accumulate_daily(int $userid, int $courseid, int $timecreated, int $addsec, int $addevents, int $lasteventtime): void {
        global $DB;

        $day = userdate($timecreated, '%Y-%m-%d', 99, false); // UTC-ish formatting independent
        // Moodle userdate is timezone-aware; safer: gmdate
        $day = gmdate('Y-m-d', $timecreated);

        $key = ['day' => $day, 'userid' => $userid, 'courseid' => $courseid];
        $existing = $DB->get_record('ap_user_course_daily', $key);

        if (!$existing) {
            $rec = (object)($key + [
                'eventscount' => $addevents,
                'activesec' => $addsec,
                'sessionscount' => 1, // approximate; session count computed per flush might be better
                'lasteventtime' => $lasteventtime,
                'timemodified' => time(),
            ]);
            // We don't really know sessionscount here; we'll keep "at least 1" and adjust later if needed.
            $DB->insert_record('ap_user_course_daily', $rec);
            return;
        }

        $existing->eventscount += $addevents;
        $existing->activesec += $addsec;
        $existing->lasteventtime = max((int)$existing->lasteventtime, $lasteventtime);
        $existing->timemodified = time();
        $DB->update_record('ap_user_course_daily', $existing);
    }
}
