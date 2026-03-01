<?php
$string['pluginname'] = 'AnalyticsPlus (IntelliBoard-like)';
$string['settings_title'] = 'AnalyticsPlus settings';

$string['session_timeout_min'] = 'Session timeout (minutes)';
$string['session_timeout_min_desc'] = 'Gap bigger than this starts a new session.';
$string['max_gap_count_sec'] = 'Max gap counted (seconds)';
$string['max_gap_count_sec_desc'] = 'Each gap inside session is capped to this value to avoid inflated time.';
$string['log_lag_sec'] = 'Log lag buffer (seconds)';
$string['log_lag_sec_desc'] = 'Ignore the most recent logs by this buffer to avoid late events.';

$string['risk_high_min'] = 'High risk threshold';
$string['risk_high_min_desc'] = 'Score >= this is High risk.';
$string['risk_medium_min'] = 'Medium risk threshold';
$string['risk_medium_min_desc'] = 'Score >= this is Medium risk.';

$string['pass_percent'] = 'Pass percentage';
$string['pass_percent_desc'] = 'Used to set pass_flag in grade aggregate (MVP uses course total).';

$string['w_recency'] = 'Weight: Recency';
$string['w_recency_desc'] = 'Points allocated to inactivity/recency (recommended total weights = 100).';
$string['w_engagement'] = 'Weight: Engagement';
$string['w_engagement_desc'] = 'Points allocated to engagement (time/events).';
$string['w_progress'] = 'Weight: Progress';
$string['w_progress_desc'] = 'Points allocated to completion/progress.';
$string['w_performance'] = 'Weight: Performance';
$string['w_performance_desc'] = 'Points allocated to grades/performance.';
$string['w_discipline'] = 'Weight: Discipline';
$string['w_discipline_desc'] = 'Points allocated to late submissions / missed (if enabled later).';

$string['eng_active7_low_sec'] = 'Engagement low: active seconds (7d)';
$string['eng_active7_low_sec_desc'] = 'Below this seconds (and low events) will score as very low engagement.';
$string['eng_events7_low'] = 'Engagement low: events (7d)';
$string['eng_events7_low_desc'] = 'Below this events (and low active time) will score as very low engagement.';

$string['default_cooldown_hours'] = 'Default alert cooldown (hours)';
$string['default_cooldown_hours_desc'] = 'Minimum time before triggering the same rule again for same user/course.';

$string['scope_mode'] = 'Visibility scope mode';
$string['scope_mode_desc'] = 'Teacher-only: teacher sees their courses. Teacher+Category: allow category supervisor in later phase.';
$string['scope_teacheronly'] = 'Teacher only';
$string['scope_teacher_category'] = 'Teacher + Category supervisor';

$string['task_build_sessions'] = 'Build sessions and daily aggregates';
$string['task_build_completion_grades'] = 'Build completion and grades aggregates';
$string['task_score_risk_and_alerts'] = 'Score risk and evaluate alert rules';
$string['intervention_window_days'] = 'Intervention outcome window (days)';
$string['intervention_window_days_desc'] = 'Number of days to compare before and after intervention (e.g., 7).';
$string['late_window_days'] = 'Late submissions window (days)';
$string['late_window_days_desc'] = 'Count late assignment submissions within the last N days (e.g., 14).';

$string['late_medium_threshold'] = 'Late submissions threshold (medium)';
$string['late_medium_threshold_desc'] = 'If late submissions >= this threshold, discipline score increases (medium).';

$string['late_high_threshold'] = 'Late submissions threshold (high)';
$string['late_high_threshold_desc'] = 'If late submissions >= this threshold, discipline score increases (high).';
$string['summary_lookback_days'] = 'Intervention summary lookback (days)';
$string['summary_lookback_days_desc'] = 'How many days back to include interventions in the summary (e.g., 90).';

$string['summary_max_interventions'] = 'Summary max interventions';
$string['summary_max_interventions_desc'] = 'Max number of interventions to load for summary calculation (e.g., 1000).';
$string['atrisk_title'] = 'At-risk';
$string['atrisk_heading'] = 'At-risk (All my courses)';

$string['atrisk_what_title'] = 'What this report gives you';
$string['atrisk_what_item1'] = 'High / Medium / Low risk distribution across your courses';
$string['atrisk_what_item2'] = 'Top at-risk students with clear reasons (drivers)';
$string['atrisk_what_item3'] = 'A practical list to start early intervention';

$string['atrisk_overview'] = 'Overview';

$string['risk_high'] = 'High';
$string['risk_medium'] = 'Medium';
$string['risk_low'] = 'Low';

$string['atrisk_top_students'] = 'Top at-risk students (across all my courses)';

$string['col_user'] = 'User';
$string['col_course'] = 'Course';
$string['col_score'] = 'Score';
$string['col_band'] = 'Risk level';
$string['col_reasons'] = 'Reasons';
$string['col_details'] = 'Details';

$string['detail_inactive_days'] = 'Inactive days: {$a}';
$string['detail_completion'] = 'Completion: {$a}%';
$string['detail_grade'] = 'Grade: {$a}%';
$string['detail_active_7d'] = 'Active (7d): {$a} min';

// ===== Common columns/buttons =====
$string['choose'] = 'Choose...';
$string['select_course_first'] = 'Select a course first';
$string['btn_load_users'] = 'Load users';
$string['btn_add_intervention'] = 'Add intervention';

$string['col_time'] = 'Time';
$string['col_rule'] = 'Rule';
$string['col_status'] = 'Status';
$string['col_severity'] = 'Severity';
$string['col_conditions'] = 'Conditions';
$string['col_cooldown'] = 'Cooldown (h)';
$string['col_rule_name'] = 'Name';
$string['col_actorid'] = 'Actor ID';
$string['col_type'] = 'Type';
$string['col_notes'] = 'Notes';

// ===== Alerts page =====
$string['alerts_title'] = 'Alerts';
$string['alerts_heading'] = 'Early Alerts (All my courses)';
$string['alerts_what_title'] = 'What this report gives you';
$string['alerts_what_item1'] = 'Operational alerts triggered by rules (not just analytics)';
$string['alerts_what_item2'] = 'Cooldown prevents repeated alerts spam';
$string['alerts_what_item3'] = 'A queue for teacher/support to act on';
$string['alerts_rules_active'] = 'Active rules (site-wide)';
$string['alerts_recent'] = 'Recent alerts (my courses)';

$string['rule_inactive_14'] = 'Inactive 14 days';
$string['rule_completion_below_20'] = 'Completion < 20%';

// ===== Time-on-task =====
$string['timeontask_title'] = 'Time-on-task';
$string['timeontask_heading'] = 'Time-on-task (All my courses)';
$string['timeontask_what_title'] = 'What this report gives you';
$string['timeontask_what_item1'] = 'Estimated active time built from sessions (logstore_standard)';
$string['timeontask_what_item2'] = 'Courses ranked by active hours (last 7 days)';
$string['timeontask_what_item3'] = 'Later: heatmaps, drop detection, and student drill-down';
$string['timeontask_top_courses'] = 'Top courses by active time (last 7 days)';
$string['timeontask_my_courses'] = 'My courses by active time (last 7 days)';
$string['timeontask_col_active_hours'] = 'Active hours (7d)';
$string['timeontask_col_events_7d'] = 'Events (7d)';

// ===== Interventions page =====
$string['interventions_title'] = 'Interventions';
$string['interventions_heading'] = 'Interventions (All my courses)';
$string['interventions_what_title'] = 'What this page does';
$string['interventions_what_item1'] = 'Lets teachers record an intervention per student, per course';
$string['interventions_what_item2'] = 'Creates an auditable log to support early intervention workflows';
$string['interventions_what_item3'] = 'Next: Before vs After effect reports';
$string['interventions_add_title'] = 'Add intervention';
$string['interventions_recent_site'] = 'Recent interventions (site-wide)';
$string['interventions_recent_mine'] = 'Recent interventions (my courses)';

$string['label_course'] = 'Course';
$string['label_user'] = 'User';
$string['label_type'] = 'Type';
$string['label_notes'] = 'Notes';

$string['type_message'] = 'Message';
$string['type_call'] = 'Call';
$string['type_meeting'] = 'Meeting';
$string['type_email'] = 'Email';
$string['type_other'] = 'Other';

$string['msg_select_course'] = 'Please select a course.';
$string['msg_select_user'] = 'Please select a user.';
$string['msg_user_not_enrolled'] = 'Selected user is not enrolled in that course.';
$string['msg_intervention_added'] = 'Intervention added.';
// ===== Outcomes page =====
$string['outcomes_title'] = 'Intervention Outcomes';
$string['outcomes_heading'] = 'Intervention Outcomes (Before/After {$a} days)';
$string['outcomes_what_title'] = 'What this report gives you';
$string['outcomes_what_item1'] = 'For each intervention: compares BEFORE vs AFTER for {$a} days.';
$string['outcomes_what_item2'] = 'Measures engagement and learning outcomes (completion, grades).';
$string['outcomes_what_item3'] = 'Also shows risk movement (risk score change) after intervention.';
$string['outcomes_none'] = 'No interventions found for your scope yet.';
$string['outcomes_table_title'] = 'Intervention Outcomes (last {$a})';
$string['outcomes_window_note'] = 'Windows: BEFORE {$a} days vs AFTER {$a} days (UTC days). Completion/Grade are cumulative snapshots up to window end.';

// Outcome columns
$string['col_intervention_time'] = 'Intervention time';
$string['col_before_active_min'] = 'Before: active (min)';
$string['col_after_active_min'] = 'After: active (min)';
$string['col_delta_active_min'] = 'Δ active (min)';
$string['col_before_events'] = 'Before: events';
$string['col_after_events'] = 'After: events';
$string['col_delta_events'] = 'Δ events';
$string['col_before_completion'] = 'Before: completion %';
$string['col_after_completion'] = 'After: completion %';
$string['col_delta_completion'] = 'Δ completion %';
$string['col_before_grade'] = 'Before: grade %';
$string['col_after_grade'] = 'After: grade %';
$string['col_delta_grade'] = 'Δ grade %';

$string['col_before_risk_score'] = 'Before: risk score';
$string['col_before_risk_band'] = 'Before: risk band';
$string['col_after_risk_score'] = 'After: risk score';
$string['col_after_risk_band'] = 'After: risk band';
$string['col_delta_risk'] = 'Δ risk score';
$string['col_risk_change'] = 'Risk change';

$string['risk_change_improved'] = 'Improved';
$string['risk_change_worsened'] = 'Worsened';
$string['risk_change_nochange'] = 'No change';

// ===== Summary page =====
$string['summary_title'] = 'Intervention Summary';
$string['summary_heading'] = 'Intervention Effectiveness Summary';

$string['summary_what_title'] = 'What this report gives you';
$string['summary_what_item1'] = 'Executive summary of intervention effectiveness (Before/After).';
$string['summary_what_item2'] = 'Breakdown by intervention type and by course.';
$string['summary_what_item3'] = 'Helps identify which actions reduce risk and improve outcomes.';

$string['summary_params'] = 'Window: {$a->window} days, Lookback: {$a->lookback} days, Max interventions: {$a->max}.';

$string['summary_no_courses'] = 'No courses in your scope.';
$string['summary_none'] = 'No interventions found in this lookback window.';

$string['summary_overall_title'] = 'Overall summary';
$string['summary_interventions_analyzed'] = 'Interventions analyzed: {$a}';
$string['summary_risk_change_counts'] = 'Risk change: Improved={$a->improved}, Worsened={$a->worsened}, No change={$a->nochange}, Unknown={$a->unknown}.';
$string['summary_avg_delta_risk'] = 'Avg Δ Risk score: {$a} (negative is better)';
$string['summary_avg_delta_completion'] = 'Avg Δ Completion%: {$a}';
$string['summary_avg_delta_grade'] = 'Avg Δ Grade%: {$a}';
$string['summary_avg_delta_active'] = 'Avg Δ Active minutes: {$a}';
$string['summary_avg_delta_events'] = 'Avg Δ Events: {$a}';

$string['summary_by_type_title'] = 'Effectiveness by intervention type';
$string['summary_top_courses_title'] = 'Top courses (by avg risk improvement)';

// Summary columns
$string['col_count'] = 'Count';
$string['col_improved'] = 'Improved';
$string['col_worsened'] = 'Worsened';
$string['col_nochange'] = 'No change';
$string['col_unknown'] = 'Unknown';
$string['col_avg_delta_risk'] = 'Avg Δ Risk';
$string['col_avg_delta_completion'] = 'Avg Δ Completion%';
$string['col_avg_delta_grade'] = 'Avg Δ Grade%';
$string['col_avg_delta_active'] = 'Avg Δ Active (min)';
$string['col_avg_delta_events'] = 'Avg Δ Events';


$string['notify_email_enabled'] = 'Enable email notifications';
$string['notify_email_enabled_desc'] = 'If enabled, interventions of type email will send an email to the student.';
$string['notify_telegram_enabled'] = 'Enable Telegram notifications';
$string['notify_telegram_enabled_desc'] = 'If enabled, interventions of type telegram will send a Telegram message to the student.';

$string['telegram_bot_token'] = 'Telegram bot token';
$string['telegram_bot_token_desc'] = 'Bot token from @BotFather (keep it secret).';

$string['telegram_chatid_profilefield'] = 'Telegram chat id profile field';
$string['telegram_chatid_profilefield_desc'] = 'Shortname of a custom user profile field that stores the Telegram chat_id, default: telegram_chatid';

$string['message_template'] = 'Message template';
$string['message_template_desc'] = 'Template supports variables: {firstname} {lastname} {coursename} {teachername} {body}';
// Page titles
$string['intervention_outcomes_title'] = 'Intervention Outcomes';
$string['intervention_outcomes_heading'] = 'Intervention Outcomes (Before / After {$a} days)';

// Intro
$string['intervention_outcomes_intro_title'] = 'What this report provides';
$string['intervention_outcomes_intro_1'] = 'For each intervention, it compares learner engagement BEFORE vs AFTER within a defined time window.';
$string['intervention_outcomes_intro_2'] = 'It adds learning outcomes: Completion percentage and Grade percentage before and after the intervention.';
$string['intervention_outcomes_intro_3'] = 'This represents the impact measurement phase (detect → intervene → measure).';

// Messages
$string['intervention_outcomes_empty'] = 'No interventions found within your access scope yet.';
$string['intervention_outcomes_footer'] = 'Time windows: BEFORE {$a} days vs AFTER {$a} days (UTC-based days). Completion and grades are cumulative snapshots up to the end of each window.';

// Table headers
$string['th_intervention_time'] = 'Intervention time';
$string['th_student'] = 'Student';
$string['th_course'] = 'Course';
$string['th_type'] = 'Intervention type';

$string['th_before_active'] = 'Before: active minutes';
$string['th_after_active'] = 'After: active minutes';
$string['th_delta_active'] = 'Δ active minutes';

$string['th_before_events'] = 'Before: events';
$string['th_after_events'] = 'After: events';
$string['th_delta_events'] = 'Δ events';

$string['th_before_completion'] = 'Before: completion %';
$string['th_after_completion'] = 'After: completion %';
$string['th_delta_completion'] = 'Δ completion %';

$string['th_before_grade'] = 'Before: grade %';
$string['th_after_grade'] = 'After: grade %';
$string['th_delta_grade'] = 'Δ grade %';

$string['th_before_risk_score'] = 'Before: risk score';
$string['th_before_risk_band'] = 'Before: risk band';
$string['th_after_risk_score'] = 'After: risk score';
$string['th_after_risk_band'] = 'After: risk band';
$string['th_delta_risk'] = 'Δ risk score';
$string['th_risk_change'] = 'Risk change';

// Risk change labels
$string['risk_improved'] = 'Improved';
$string['risk_worsened'] = 'Worsened';
$string['risk_nochange'] = 'No change';


$string['interventions_title'] = 'Interventions';
$string['interventions_heading'] = 'Interventions (All my courses)';

$string['interventions_intro_title'] = 'What does this page do?';
$string['interventions_intro_1'] = 'Allows teachers to record interventions (message/email/telegram/call/meeting) for students within their courses.';
$string['interventions_intro_2'] = 'If Email or Telegram is selected, the message is queued in ap_notify_queue and will be sent by cron.';
$string['interventions_intro_3'] = 'Later you can measure the impact (Before/After) and compare with risk changes.';

$string['interventions_add_title'] = 'Add intervention';

$string['field_course'] = 'Course';
$string['field_user'] = 'Student';
$string['field_type'] = 'Intervention type';
$string['field_notes'] = 'Message/Notes';

$string['choose'] = 'Choose...';
$string['select_course_first'] = 'Select a course first';

$string['btn_load_users'] = 'Load users';
$string['btn_save_intervention'] = 'Save intervention';

$string['type_message'] = 'Message (log only)';
$string['type_email'] = 'Email (queued)';
$string['type_telegram'] = 'Telegram (queued)';
$string['type_call'] = 'Call (log only)';
$string['type_meeting'] = 'Meeting (log only)';
$string['type_other'] = 'Other (log only)';

$string['err_select_course'] = 'Please select a course.';
$string['err_select_user'] = 'Please select a student.';
$string['err_user_not_enrolled'] = 'Selected user is not enrolled in this course.';
$string['err_no_course_access'] = 'You do not have access to this course.';

$string['msg_intervention_saved'] = 'Intervention saved.';
$string['msg_email_queued'] = 'Email notification queued (will be sent by cron).';
$string['msg_telegram_queued'] = 'Telegram notification queued (will be sent by cron).';

$string['email_subject_prefix'] = 'Course notice: {$a}';

$string['recent_interventions_site'] = 'Recent interventions (site-wide)';
$string['recent_interventions_mycourses'] = 'Recent interventions (my courses)';

$string['col_time'] = 'Time';
$string['col_user'] = 'Student';
$string['col_course'] = 'Course';
$string['col_actorid'] = 'ActorID';
$string['col_type'] = 'Type';
$string['col_notes'] = 'Notes';
$string['hint_many_users_autocomplete'] = 'Tip: use the search box to quickly find a student (autocomplete).';
$string['select_user_placeholder'] = 'Search student...';
