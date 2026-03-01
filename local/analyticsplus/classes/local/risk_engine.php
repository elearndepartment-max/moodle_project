<?php
namespace local_analyticsplus\local;

defined('MOODLE_INTERNAL') || die();

final class risk_engine {

    /**
     * Scores all active enrolments (userid, courseid) and writes ap_risk_user_course.
     * Then evaluates alert rules and writes ap_alert_event.
     */
    public static function score_all_courses(): void {
        global $DB;

        // Active enrolments
        $sql = "SELECT DISTINCT ue.userid, e.courseid
                  FROM {user_enrolments} ue
                  JOIN {enrol} e ON e.id = ue.enrolid
                 WHERE ue.status = 0
                   AND e.status = 0";
        $pairs = $DB->get_records_sql($sql);

        foreach ($pairs as $p) {
            self::score_user_course((int)$p->userid, (int)$p->courseid);
        }
    }

    /**
     * Computes risk score for a single user in a course.
     * Writes/updates record in ap_risk_user_course.
     */
    public static function score_user_course(int $userid, int $courseid): void {
        global $DB;

        $now = time();

        // Dynamic config
        $wRec  = config::w_recency();
        $wEng  = config::w_engagement();
        $wProg = config::w_progress();
        $wPerf = config::w_performance();
        $wDisc = config::w_discipline();

        $highMin = config::risk_high_min();
        $medMin  = config::risk_medium_min();

        $activeLow = config::eng_active7_low_sec();
        $eventsLow = config::eng_events7_low();

        $lateDays = config::late_window_days();
        $lateMed  = config::late_medium_threshold();
        $lateHigh = config::late_high_threshold();

        // Measures
        $daysinactive = self::days_since_last_event($userid, $courseid);

        $comp = $DB->get_record('ap_completion_user_course', ['userid' => $userid, 'courseid' => $courseid]);
        $grade = $DB->get_record('ap_grade_user_course', ['userid' => $userid, 'courseid' => $courseid]);

        $completionpct = $comp ? (float)$comp->completionpct : 0.0;
        $gradepct      = $grade ? (float)$grade->gradepct : 0.0;

        $active7 = self::active_seconds_last_days($userid, $courseid, 7);
        $events7 = self::events_last_days($userid, $courseid, 7);

        $lateN = self::late_submissions_last_days($userid, $courseid, $lateDays);

        // Score + drivers
        $score = 0;
        $reasons = [];

        // 1) Recency (Inactivity) scaled to weight
        $rec = 0;
        if ($daysinactive >= 21) {
            $rec = $wRec;
        } else if ($daysinactive >= 14) {
            $rec = (int)round($wRec * 0.8);
        } else if ($daysinactive >= 7) {
            $rec = (int)round($wRec * 0.4);
        } else {
            $rec = 0;
        }
        if ($rec > 0) $reasons[] = 'Inactive';
        $score += $rec;

        // 2) Engagement (active seconds + events) scaled to weight
        $eng = 0;
        if ($active7 < $activeLow && $events7 < $eventsLow) {
            $eng = $wEng;
        } else if ($active7 < 3 * $activeLow) {
            $eng = (int)round($wEng * 0.6);
        } else if ($active7 < 6 * $activeLow) {
            $eng = (int)round($wEng * 0.3);
        } else {
            $eng = 0;
        }
        if ($eng > 0) $reasons[] = 'Low engagement';
        $score += $eng;

        // 3) Progress (completion %) scaled to weight
        $prog = 0;
        if ($completionpct < 20) {
            $prog = $wProg;
        } else if ($completionpct < 50) {
            $prog = (int)round($wProg * 0.6);
        } else if ($completionpct < 80) {
            $prog = (int)round($wProg * 0.2);
        } else {
            $prog = 0;
        }
        if ($prog > 0) $reasons[] = 'Low completion';
        $score += $prog;

        // 4) Performance (grade %) scaled to weight
        // If no grade yet (0), do not penalize heavily; keep 0.
        $perf = 0;
        if ($gradepct > 0) {
            if ($gradepct < 50) {
                $perf = $wPerf;
            } else if ($gradepct < 65) {
                $perf = (int)round($wPerf * 0.6);
            } else if ($gradepct < 80) {
                $perf = (int)round($wPerf * 0.2);
            } else {
                $perf = 0;
            }
        }
        if ($perf > 0) $reasons[] = 'Low grade';
        $score += $perf;

        // 5) Discipline (late submissions) scaled to weight + dynamic thresholds
        $disc = 0;
        if ($lateHigh > 0 && $lateN >= $lateHigh) {
            $disc = $wDisc;
        } else if ($lateMed > 0 && $lateN >= $lateMed) {
            $disc = (int)round($wDisc * 0.5);
        }
        if ($disc > 0) $reasons[] = 'Late submissions';
        $score += $disc;

        // Band
        $band = 'low';
        if ($score >= $highMin) $band = 'high';
        else if ($score >= $medMin) $band = 'medium';

        $drivers = [
            'last_activity_days' => $daysinactive,
            'active_sec_7d' => $active7,
            'events_7d' => $events7,
            'completion_pct' => $completionpct,
            'grade_pct' => $gradepct,
            'late_submissions_window_days' => $lateDays,
            'late_submissions_in_window' => $lateN,
            'main_reasons' => array_values(array_unique($reasons)),
            'weights' => [
                'recency' => $wRec,
                'engagement' => $wEng,
                'progress' => $wProg,
                'performance' => $wPerf,
                'discipline' => $wDisc,
            ],
        ];

        $rec = (object)[
            'userid' => $userid,
            'courseid' => $courseid,
            'riskscore' => (int)$score,
            'riskband' => $band,
            'driversjson' => json_encode($drivers, JSON_UNESCAPED_UNICODE),
            'scoredat' => $now,
        ];

        $existing = $DB->get_record('ap_risk_user_course', ['userid' => $userid, 'courseid' => $courseid]);
        if ($existing) {
            $rec->id = $existing->id;
            $DB->update_record('ap_risk_user_course', $rec);
        } else {
            $DB->insert_record('ap_risk_user_course', $rec);
        }
        // --- Write daily snapshot (risk history) ---
$day = gmdate('Y-m-d', $now);
$snap = (object)[
    'day' => $day,
    'userid' => $userid,
    'courseid' => $courseid,
    'riskscore' => $score,
    'riskband' => $band,
    'driversjson' => json_encode($drivers, JSON_UNESCAPED_UNICODE),
    'scoredat' => $now,
    'timemodified' => $now,
];

$existingSnap = $DB->get_record('ap_risk_user_course_daily', [
    'day' => $day,
    'userid' => $userid,
    'courseid' => $courseid
],'id', IGNORE_MISSING);

if ($existingSnap) {
    $snap->id = $existingSnap->id;
    $DB->update_record('ap_risk_user_course_daily', $snap);
} else {
    $DB->insert_record('ap_risk_user_course_daily', $snap);
}

    }

    /**
     * Evaluate enabled alert rules and insert ap_alert_event rows when triggered (with cooldown).
     */
    public static function evaluate_alert_rules(): void {
        global $DB;

        $rules = $DB->get_records('ap_alert_rule', ['enabled' => 1]);
        if (!$rules) {
            return;
        }

        foreach ($rules as $rule) {
            $cond = json_decode($rule->conditionjson ?? '{}', true) ?: [];
            self::apply_rule($rule, $cond);
        }
    }

    /**
     * Apply a single rule. Supported conditions:
     *  - inactive_days_gte: int
     *  - completion_below_pct: float
     *  - grade_below_pct: float
     *  - late_submissions_gte: int
     */
    private static function apply_rule(\stdClass $rule, array $cond): void {
        global $DB;

        // Scope filtering
        $coursefilter = '';
        $params = [];

        if (!empty($rule->courseid)) {
            $coursefilter = ' AND r.courseid = :courseid ';
            $params['courseid'] = (int)$rule->courseid;
        } else if (!empty($rule->categoryid)) {
            $coursefilter = ' AND c.category = :catid ';
            $params['catid'] = (int)$rule->categoryid;
        }

        $cooldownhours = (int)($rule->cooldownhours ?? config::default_cooldown_hours());
        $cooldownsince = time() - ($cooldownhours * 3600);

        $inactiveDays   = isset($cond['inactive_days_gte']) ? (int)$cond['inactive_days_gte'] : null;
        $completionBelow= isset($cond['completion_below_pct']) ? (float)$cond['completion_below_pct'] : null;
        $gradeBelow     = isset($cond['grade_below_pct']) ? (float)$cond['grade_below_pct'] : null;
        $lateGte        = isset($cond['late_submissions_gte']) ? (int)$cond['late_submissions_gte'] : null;

        $sql = "SELECT r.userid, r.courseid, r.riskband, r.riskscore, r.driversjson,
                       u.deleted AS udeleted, c.visible AS cvisible
                  FROM {ap_risk_user_course} r
                  JOIN {user} u ON u.id = r.userid
                  JOIN {course} c ON c.id = r.courseid
                 WHERE u.deleted = 0
                   AND c.visible = 1
                   $coursefilter";

        $recs = $DB->get_records_sql($sql, $params);

        foreach ($recs as $r) {
            $drivers = json_decode($r->driversjson ?? '{}', true) ?: [];
            $trigger = false;
            $why = [];

            if ($inactiveDays !== null) {
                $d = (int)($drivers['last_activity_days'] ?? 999);
                if ($d >= $inactiveDays) {
                    $trigger = true;
                    $why[] = "Inactive >= {$inactiveDays} days";
                }
            }

            if ($completionBelow !== null) {
                $cp = (float)($drivers['completion_pct'] ?? 0);
                if ($cp < $completionBelow) {
                    $trigger = true;
                    $why[] = "Completion < {$completionBelow}%";
                }
            }

            if ($gradeBelow !== null) {
                $gp = (float)($drivers['grade_pct'] ?? 0);
                // Only evaluate if there is a grade value (optional)
                if ($gp > 0 && $gp < $gradeBelow) {
                    $trigger = true;
                    $why[] = "Grade < {$gradeBelow}%";
                }
            }

            if ($lateGte !== null) {
                $ln = (int)($drivers['late_submissions_in_window'] ?? 0);
                if ($ln >= $lateGte) {
                    $trigger = true;
                    $why[] = "Late submissions >= {$lateGte}";
                }
            }

            if (!$trigger) {
                continue;
            }

            // Cooldown check: same rule + user + course within cooldown window
            $exists = $DB->get_record_sql(
                "SELECT id
                   FROM {ap_alert_event}
                  WHERE ruleid = :ruleid
                    AND userid = :userid
                    AND courseid = :courseid
                    AND timecreated >= :since
               ORDER BY timecreated DESC",
                [
                    'ruleid' => $rule->id,
                    'userid' => $r->userid,
                    'courseid' => $r->courseid,
                    'since' => $cooldownsince
                ]
            );
            if ($exists) {
                continue;
            }

            $event = (object)[
                'ruleid' => $rule->id,
                'userid' => $r->userid,
                'courseid' => $r->courseid,
                'severity' => $rule->severity ?? 'medium',
                'driversjson' => json_encode(['reasons' => $why], JSON_UNESCAPED_UNICODE),
                'status' => 'new',
                'timecreated' => time(),
            ];
            $DB->insert_record('ap_alert_event', $event);
        }
    }

    /**
     * Days since last event (based on ap_user_course_daily.lasteventtime).
     */
    private static function days_since_last_event(int $userid, int $courseid): int {
        global $DB;

        $rec = $DB->get_record_sql(
            "SELECT lasteventtime
               FROM {ap_user_course_daily}
              WHERE userid = :u AND courseid = :c
           ORDER BY day DESC",
            ['u' => $userid, 'c' => $courseid]
        );

        if (!$rec || empty($rec->lasteventtime)) {
            return 999;
        }

        $diff = time() - (int)$rec->lasteventtime;
        return (int)floor($diff / 86400);
    }

    private static function active_seconds_last_days(int $userid, int $courseid, int $days): int {
        global $DB;

        $since = gmdate('Y-m-d', time() - ($days * 86400));
        $rec = $DB->get_record_sql(
            "SELECT COALESCE(SUM(activesec),0) AS s
               FROM {ap_user_course_daily}
              WHERE userid = :u AND courseid = :c AND day >= :since",
            ['u' => $userid, 'c' => $courseid, 'since' => $since]
        );

        return (int)($rec->s ?? 0);
    }

    private static function events_last_days(int $userid, int $courseid, int $days): int {
        global $DB;

        $since = gmdate('Y-m-d', time() - ($days * 86400));
        $rec = $DB->get_record_sql(
            "SELECT COALESCE(SUM(eventscount),0) AS e
               FROM {ap_user_course_daily}
              WHERE userid = :u AND courseid = :c AND day >= :since",
            ['u' => $userid, 'c' => $courseid, 'since' => $since]
        );

        return (int)($rec->e ?? 0);
    }

    /**
     * Returns number of late submissions in the last N days based on ap_assign_user_course_daily.
     * Requires task build_assign_agg to be running.
     */
    private static function late_submissions_last_days(int $userid, int $courseid, int $days): int {
        global $DB;

        $since = gmdate('Y-m-d', time() - ($days * 86400));
        $rec = $DB->get_record_sql(
            "SELECT COALESCE(SUM(latecount),0) AS l
               FROM {ap_assign_user_course_daily}
              WHERE userid = :u AND courseid = :c AND day >= :since",
            ['u' => $userid, 'c' => $courseid, 'since' => $since]
        );

        return (int)($rec->l ?? 0);
    }
}
