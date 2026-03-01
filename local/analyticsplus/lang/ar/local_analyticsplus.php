<?php
$string['pluginname'] = 'AnalyticsPlus (تحليلات تعليمية متقدمة)';
$string['settings_title'] = 'إعدادات AnalyticsPlus';

$string['session_timeout_min'] = 'مهلة الجلسة (بالدقائق)';
$string['session_timeout_min_desc'] = 'الفاصل الزمني الأكبر من هذه القيمة يبدأ جلسة جديدة.';

$string['max_gap_count_sec'] = 'أقصى فاصل محسوب (بالثواني)';
$string['max_gap_count_sec_desc'] = 'يتم تحديد الحد الأعلى للفواصل داخل الجلسة لتجنب تضخيم وقت التفاعل.';

$string['log_lag_sec'] = 'هامش تأخير السجلات (بالثواني)';
$string['log_lag_sec_desc'] = 'تجاهل أحدث السجلات ضمن هذا الهامش لتفادي الأحداث المتأخرة.';

$string['risk_high_min'] = 'حد الخطر المرتفع';
$string['risk_high_min_desc'] = 'الدرجة الأكبر أو المساوية لهذه القيمة تُصنَّف خطر مرتفع.';

$string['risk_medium_min'] = 'حد الخطر المتوسط';
$string['risk_medium_min_desc'] = 'الدرجة الأكبر أو المساوية لهذه القيمة تُصنَّف خطر متوسط.';

$string['pass_percent'] = 'نسبة النجاح';
$string['pass_percent_desc'] = 'تُستخدم لتحديد حالة النجاح من خلال مجموع درجات المقرر.';

$string['w_recency'] = 'الوزن: الحداثة (عدم النشاط)';
$string['w_recency_desc'] = 'عدد النقاط المخصصة لقلة الدخول أو الانقطاع (يُنصح أن يكون مجموع الأوزان = 100).';

$string['w_engagement'] = 'الوزن: التفاعل';
$string['w_engagement_desc'] = 'عدد النقاط المخصصة لمستوى التفاعل (الوقت / عدد الأحداث).';

$string['w_progress'] = 'الوزن: التقدم';
$string['w_progress_desc'] = 'عدد النقاط المخصصة للإكمال والتقدم في الأنشطة.';

$string['w_performance'] = 'الوزن: الأداء';
$string['w_performance_desc'] = 'عدد النقاط المخصصة للدرجات والأداء الأكاديمي.';

$string['w_discipline'] = 'الوزن: الالتزام';
$string['w_discipline_desc'] = 'عدد النقاط المخصصة للتأخر في التسليم أو ضعف الالتزام.';

$string['eng_active7_low_sec'] = 'انخفاض التفاعل: الوقت النشط (آخر 7 أيام)';
$string['eng_active7_low_sec_desc'] = 'أقل من هذه القيمة (مع قلة الأحداث) يُعتبر تفاعلًا منخفضًا جدًا.';

$string['eng_events7_low'] = 'انخفاض التفاعل: عدد الأحداث (آخر 7 أيام)';
$string['eng_events7_low_desc'] = 'أقل من هذا العدد (مع قلة الوقت النشط) يُعتبر تفاعلًا منخفضًا جدًا.';

$string['default_cooldown_hours'] = 'فترة التهدئة الافتراضية للتنبيهات (بالساعات)';
$string['default_cooldown_hours_desc'] = 'الحد الأدنى للوقت قبل إعادة إطلاق نفس التنبيه لنفس الطالب في نفس المقرر.';

$string['scope_mode'] = 'نطاق العرض والصلاحيات';
$string['scope_mode_desc'] = 'تحديد من يمكنه عرض التقارير: المدرس فقط أو المدرس مع مشرف التصنيف.';

$string['scope_teacheronly'] = 'المدرس فقط';
$string['scope_teacher_category'] = 'المدرس + مشرف التصنيف';

$string['task_build_sessions'] = 'بناء الجلسات والتجميع اليومي';
$string['task_build_completion_grades'] = 'بناء تجميعات الإكمال والدرجات';
$string['task_score_risk_and_alerts'] = 'حساب مستوى الخطر وتشغيل التنبيهات';

$string['intervention_window_days'] = 'نافذة قياس أثر التدخل (بالأيام)';
$string['intervention_window_days_desc'] = 'عدد الأيام للمقارنة قبل وبعد التدخل (مثال: 7).';

$string['late_window_days'] = 'نافذة التأخر في التسليم (بالأيام)';
$string['late_window_days_desc'] = 'عدد الأيام المستخدمة لحساب حالات التأخر في تسليم الواجبات.';

$string['late_medium_threshold'] = 'حد التأخر (مستوى متوسط)';
$string['late_medium_threshold_desc'] = 'عند بلوغ هذا العدد من حالات التأخر، يُحسب خطر متوسط في الالتزام.';

$string['late_high_threshold'] = 'حد التأخر (مستوى مرتفع)';
$string['late_high_threshold_desc'] = 'عند بلوغ هذا العدد من حالات التأخر، يُحسب خطر مرتفع في الالتزام.';

$string['summary_lookback_days'] = 'فترة الرجوع لملخص التدخلات (بالأيام)';
$string['summary_lookback_days_desc'] = 'عدد الأيام السابقة التي يتم تضمينها في ملخص فعالية التدخلات.';

$string['summary_max_interventions'] = 'الحد الأقصى للتدخلات في الملخص';
$string['summary_max_interventions_desc'] = 'أقصى عدد تدخلات يتم تحميلها لحساب ملخص الفعالية.';
$string['atrisk_title'] = 'الطلاب المعرضون للخطر';
$string['atrisk_heading'] = 'الطلاب المعرضون للخطر (جميع مقرراتي)';

$string['atrisk_what_title'] = 'ماذا يقدم هذا التقرير';
$string['atrisk_what_item1'] = 'توزيع الطلاب حسب مستوى الخطر (مرتفع / متوسط / منخفض)';
$string['atrisk_what_item2'] = 'عرض أكثر الطلاب عرضة للخطر مع أسباب واضحة';
$string['atrisk_what_item3'] = 'قائمة عملية لبدء التدخل المبكر';

$string['atrisk_overview'] = 'نظرة عامة';

$string['risk_high'] = 'مرتفع';
$string['risk_medium'] = 'متوسط';
$string['risk_low'] = 'منخفض';

$string['atrisk_top_students'] = 'أكثر الطلاب عرضة للخطر (جميع مقرراتي)';

$string['col_user'] = 'الطالب';
$string['col_course'] = 'المقرر';
$string['col_score'] = 'درجة الخطر';
$string['col_band'] = 'مستوى الخطر';
$string['col_reasons'] = 'الأسباب';
$string['col_details'] = 'التفاصيل';

$string['detail_inactive_days'] = 'أيام بدون نشاط: {$a}';
$string['detail_completion'] = 'نسبة الإكمال: {$a}%';
$string['detail_grade'] = 'الدرجة: {$a}%';
$string['detail_active_7d'] = 'الوقت النشط (آخر 7 أيام): {$a} دقيقة';
// ===== Common columns/buttons =====
$string['choose'] = 'اختر...';
$string['select_course_first'] = 'اختر المقرر أولاً';
$string['btn_load_users'] = 'تحميل الطلاب';
$string['btn_add_intervention'] = 'إضافة تدخل';

$string['col_time'] = 'الوقت';
$string['col_rule'] = 'القاعدة';
$string['col_status'] = 'الحالة';
$string['col_severity'] = 'الخطورة';
$string['col_conditions'] = 'الشروط';
$string['col_cooldown'] = 'التهدئة (ساعة)';
$string['col_rule_name'] = 'الاسم';
$string['col_actorid'] = 'معرف المنفذ';
$string['col_type'] = 'النوع';
$string['col_notes'] = 'ملاحظات';

// ===== Alerts page =====
$string['alerts_title'] = 'التنبيهات';
$string['alerts_heading'] = 'التنبيهات المبكرة (جميع مقرراتي)';
$string['alerts_what_title'] = 'ماذا يقدم هذا التقرير';
$string['alerts_what_item1'] = 'تنبيهات تشغيلية تُطلق عبر قواعد (وليس عرضًا تحليليًا فقط)';
$string['alerts_what_item2'] = 'فترة التهدئة تمنع تكرار نفس التنبيه بشكل مزعج';
$string['alerts_what_item3'] = 'قائمة عمل للمدرس/الدعم لاتخاذ إجراء';
$string['alerts_rules_active'] = 'القواعد المفعلة (على مستوى الموقع)';
$string['alerts_recent'] = 'أحدث التنبيهات (مقرراتي)';

$string['rule_inactive_14'] = 'غير نشط لمدة 14 يوم';
$string['rule_completion_below_20'] = 'الإكمال أقل من 20%';

// ===== Time-on-task =====
$string['timeontask_title'] = 'الوقت النشط';
$string['timeontask_heading'] = 'الوقت النشط (جميع مقرراتي)';
$string['timeontask_what_title'] = 'ماذا يقدم هذا التقرير';
$string['timeontask_what_item1'] = 'وقت تفاعل تقديري مبني على الجلسات (logstore_standard)';
$string['timeontask_what_item2'] = 'ترتيب المقررات حسب ساعات النشاط (آخر 7 أيام)';
$string['timeontask_what_item3'] = 'لاحقًا: خرائط حرارية، اكتشاف الانقطاع، وتفاصيل على مستوى الطالب';
$string['timeontask_top_courses'] = 'أعلى المقررات نشاطًا (آخر 7 أيام)';
$string['timeontask_my_courses'] = 'مقرراتي حسب النشاط (آخر 7 أيام)';
$string['timeontask_col_active_hours'] = 'ساعات النشاط (7 أيام)';
$string['timeontask_col_events_7d'] = 'عدد الأحداث (7 أيام)';

// ===== Interventions page =====
$string['interventions_title'] = 'التدخلات';
$string['interventions_heading'] = 'التدخلات (جميع مقرراتي)';
$string['interventions_what_title'] = 'ماذا تفعل هذه الصفحة';
$string['interventions_what_item1'] = 'تمكن المدرس من تسجيل تدخل لكل طالب داخل المقرر';
$string['interventions_what_item2'] = 'تنشئ سجلًا موثقًا لدعم التدخل المبكر';
$string['interventions_what_item3'] = 'الخطوة التالية: تقرير أثر التدخل قبل/بعد';
$string['interventions_add_title'] = 'إضافة تدخل';
$string['interventions_recent_site'] = 'أحدث التدخلات (على مستوى الموقع)';
$string['interventions_recent_mine'] = 'أحدث التدخلات (مقرراتي)';

$string['label_course'] = 'المقرر';
$string['label_user'] = 'الطالب';
$string['label_type'] = 'نوع التدخل';
$string['label_notes'] = 'ملاحظات';

$string['type_message'] = 'رسالة';
$string['type_call'] = 'اتصال';
$string['type_meeting'] = 'اجتماع';
$string['type_email'] = 'بريد';
$string['type_other'] = 'أخرى';

$string['msg_select_course'] = 'يرجى اختيار مقرر.';
$string['msg_select_user'] = 'يرجى اختيار طالب.';
$string['msg_user_not_enrolled'] = 'الطالب المحدد غير مسجل في هذا المقرر.';
$string['msg_intervention_added'] = 'تمت إضافة التدخل بنجاح.';
// ===== Outcomes page =====
$string['outcomes_title'] = 'أثر التدخلات';
$string['outcomes_heading'] = 'أثر التدخلات (قبل/بعد {$a} أيام)';
$string['outcomes_what_title'] = 'ماذا يقدم هذا التقرير';
$string['outcomes_what_item1'] = 'لكل تدخل: مقارنة قبل التدخل وبعده خلال {$a} أيام.';
$string['outcomes_what_item2'] = 'يقيس التفاعل ونتائج التعلم (الإكمال، الدرجات).';
$string['outcomes_what_item3'] = 'يعرض أيضًا تغير مستوى الخطر بعد التدخل (تغير درجة الخطر).';
$string['outcomes_none'] = 'لا توجد تدخلات ضمن نطاقك حتى الآن.';
$string['outcomes_table_title'] = 'أثر التدخلات (آخر {$a})';
$string['outcomes_window_note'] = 'النافذة: {$a} أيام قبل مقابل {$a} أيام بعد (أيام UTC). الإكمال/الدرجة قياسات تراكمية حتى نهاية النافذة.';

// Outcome columns
$string['col_intervention_time'] = 'وقت التدخل';
$string['col_before_active_min'] = 'قبل: وقت نشط (دقيقة)';
$string['col_after_active_min'] = 'بعد: وقت نشط (دقيقة)';
$string['col_delta_active_min'] = 'التغير في الوقت (دقيقة)';
$string['col_before_events'] = 'قبل: عدد الأحداث';
$string['col_after_events'] = 'بعد: عدد الأحداث';
$string['col_delta_events'] = 'التغير في الأحداث';
$string['col_before_completion'] = 'قبل: نسبة الإكمال %';
$string['col_after_completion'] = 'بعد: نسبة الإكمال %';
$string['col_delta_completion'] = 'التغير في الإكمال %';
$string['col_before_grade'] = 'قبل: الدرجة %';
$string['col_after_grade'] = 'بعد: الدرجة %';
$string['col_delta_grade'] = 'التغير في الدرجة %';

$string['col_before_risk_score'] = 'قبل: درجة الخطر';
$string['col_before_risk_band'] = 'قبل: مستوى الخطر';
$string['col_after_risk_score'] = 'بعد: درجة الخطر';
$string['col_after_risk_band'] = 'بعد: مستوى الخطر';
$string['col_delta_risk'] = 'التغير في درجة الخطر';
$string['col_risk_change'] = 'تغير الخطر';

$string['risk_change_improved'] = 'تحسّن';
$string['risk_change_worsened'] = 'تدهور';
$string['risk_change_nochange'] = 'بدون تغيير';

// ===== Summary page =====
$string['summary_title'] = 'ملخص التدخلات';
$string['summary_heading'] = 'ملخص فعالية التدخلات';

$string['summary_what_title'] = 'ماذا يقدم هذا التقرير';
$string['summary_what_item1'] = 'ملخص تنفيذي لفعالية التدخلات (قبل/بعد).';
$string['summary_what_item2'] = 'تفصيل حسب نوع التدخل وحسب المقرر.';
$string['summary_what_item3'] = 'يساعد على معرفة أي الإجراءات تقلل الخطر وتحسن النتائج.';

$string['summary_params'] = 'النافذة: {$a->window} أيام، الرجوع: {$a->lookback} أيام، الحد الأقصى للتدخلات: {$a->max}.';

$string['summary_no_courses'] = 'لا توجد مقررات ضمن نطاق صلاحياتك.';
$string['summary_none'] = 'لا توجد تدخلات ضمن فترة الرجوع المحددة.';

$string['summary_overall_title'] = 'ملخص عام';
$string['summary_interventions_analyzed'] = 'عدد التدخلات المحللة: {$a}';
$string['summary_risk_change_counts'] = 'تغير الخطر: تحسن={$a->improved}، تدهور={$a->worsened}، بدون تغيير={$a->nochange}، غير معروف={$a->unknown}.';
$string['summary_avg_delta_risk'] = 'متوسط التغير في درجة الخطر: {$a} (القيمة السالبة أفضل)';
$string['summary_avg_delta_completion'] = 'متوسط التغير في الإكمال%: {$a}';
$string['summary_avg_delta_grade'] = 'متوسط التغير في الدرجة%: {$a}';
$string['summary_avg_delta_active'] = 'متوسط التغير في الدقائق النشطة: {$a}';
$string['summary_avg_delta_events'] = 'متوسط التغير في عدد الأحداث: {$a}';

$string['summary_by_type_title'] = 'الفعالية حسب نوع التدخل';
$string['summary_top_courses_title'] = 'أفضل المقررات (حسب تحسن الخطر)';

// Summary columns
$string['col_count'] = 'العدد';
$string['col_improved'] = 'تحسن';
$string['col_worsened'] = 'تدهور';
$string['col_nochange'] = 'بدون تغيير';
$string['col_unknown'] = 'غير معروف';
$string['col_avg_delta_risk'] = 'متوسط تغير الخطر';
$string['col_avg_delta_completion'] = 'متوسط تغير الإكمال%';
$string['col_avg_delta_grade'] = 'متوسط تغير الدرجة%';
$string['col_avg_delta_active'] = 'متوسط تغير الدقائق';
$string['col_avg_delta_events'] = 'متوسط تغير الأحداث';
// Page titles
$string['intervention_outcomes_title'] = 'نتائج التدخلات';
$string['intervention_outcomes_heading'] = 'نتائج التدخلات (قبل / بعد {$a} أيام)';

// Intro
$string['intervention_outcomes_intro_title'] = 'ماذا يقدم هذا التقرير؟';
$string['intervention_outcomes_intro_1'] = 'يقارن مستوى التفاعل قبل وبعد كل تدخل خلال فترة زمنية محددة.';
$string['intervention_outcomes_intro_2'] = 'يعرض نتائج التعلم: نسبة الإكمال ونسبة الدرجات قبل وبعد التدخل.';
$string['intervention_outcomes_intro_3'] = 'هذا التقرير يمثل مرحلة قياس الأثر (رصد → تدخل → قياس).';

// Messages
$string['intervention_outcomes_empty'] = 'لا توجد تدخلات ضمن نطاق صلاحياتك حتى الآن.';
$string['intervention_outcomes_footer'] = 'الفترة الزمنية: قبل {$a} أيام مقابل بعد {$a} أيام (بناءً على أيام UTC).';

// Table headers
$string['th_intervention_time'] = 'وقت التدخل';
$string['th_student'] = 'الطالب';
$string['th_course'] = 'المقرر';
$string['th_type'] = 'نوع التدخل';

$string['th_before_active'] = 'قبل: دقائق التفاعل';
$string['th_after_active'] = 'بعد: دقائق التفاعل';
$string['th_delta_active'] = 'التغير في التفاعل';

$string['th_before_events'] = 'قبل: عدد الأحداث';
$string['th_after_events'] = 'بعد: عدد الأحداث';
$string['th_delta_events'] = 'التغير في الأحداث';

$string['th_before_completion'] = 'قبل: نسبة الإكمال';
$string['th_after_completion'] = 'بعد: نسبة الإكمال';
$string['th_delta_completion'] = 'التغير في الإكمال';

$string['th_before_grade'] = 'قبل: نسبة الدرجة';
$string['th_after_grade'] = 'بعد: نسبة الدرجة';
$string['th_delta_grade'] = 'التغير في الدرجة';

$string['th_before_risk_score'] = 'قبل: درجة الخطر';
$string['th_before_risk_band'] = 'قبل: مستوى الخطر';
$string['th_after_risk_score'] = 'بعد: درجة الخطر';
$string['th_after_risk_band'] = 'بعد: مستوى الخطر';
$string['th_delta_risk'] = 'التغير في درجة الخطر';
$string['th_risk_change'] = 'اتجاه الخطر';

// Risk change labels
$string['risk_improved'] = 'تحسن';
$string['risk_worsened'] = 'تدهور';
$string['risk_nochange'] = 'بدون تغيير';

$string['interventions_title'] = 'التدخلات';
$string['interventions_heading'] = 'التدخلات (جميع مقرراتي)';

$string['interventions_intro_title'] = 'ماذا تفعل هذه الصفحة؟';
$string['interventions_intro_1'] = 'تسمح للمدرس بتسجيل تدخلات (رسالة/بريد/تيليجرام/مكالمة/اجتماع) للطلاب ضمن مقرراته.';
$string['interventions_intro_2'] = 'عند اختيار البريد أو تيليجرام: تُضاف الرسالة إلى طابور الإرسال ap_notify_queue وسيقوم Cron بإرسالها لاحقًا.';
$string['interventions_intro_3'] = 'لاحقًا يمكنك قياس أثر التدخل (قبل/بعد) وربطه بتغيرات مستوى الخطر.';

$string['interventions_add_title'] = 'إضافة تدخل';

$string['field_course'] = 'المقرر';
$string['field_user'] = 'الطالب';
$string['field_type'] = 'نوع التدخل';
$string['field_notes'] = 'نص الرسالة/الملاحظات';

$string['choose'] = 'اختر...';
$string['select_course_first'] = 'اختر مقررًا أولًا';

$string['btn_load_users'] = 'تحميل الطلاب';
$string['btn_save_intervention'] = 'حفظ التدخل';

$string['type_message'] = 'رسالة (تسجيل فقط)';
$string['type_email'] = 'بريد إلكتروني (طابور إرسال)';
$string['type_telegram'] = 'تيليجرام (طابور إرسال)';
$string['type_call'] = 'مكالمة (تسجيل فقط)';
$string['type_meeting'] = 'اجتماع (تسجيل فقط)';
$string['type_other'] = 'أخرى (تسجيل فقط)';

$string['err_select_course'] = 'يرجى اختيار مقرر.';
$string['err_select_user'] = 'يرجى اختيار طالب.';
$string['err_user_not_enrolled'] = 'الطالب المحدد غير مسجل في هذا المقرر.';
$string['err_no_course_access'] = 'لا تملك صلاحية الوصول إلى هذا المقرر.';

$string['msg_intervention_saved'] = 'تم حفظ التدخل.';
$string['msg_email_queued'] = 'تمت إضافة البريد إلى طابور الإرسال (سيتم الإرسال عبر Cron).';
$string['msg_telegram_queued'] = 'تمت إضافة رسالة تيليجرام إلى طابور الإرسال (سيتم الإرسال عبر Cron).';

$string['email_subject_prefix'] = 'تنبيه بخصوص مقرر: {$a}';

$string['recent_interventions_site'] = 'آخر التدخلات (الموقع بالكامل)';
$string['recent_interventions_mycourses'] = 'آخر التدخلات (مقرراتي)';

$string['col_time'] = 'الوقت';
$string['col_user'] = 'الطالب';
$string['col_course'] = 'المقرر';
$string['col_actorid'] = 'معرف المنفذ';
$string['col_type'] = 'النوع';
$string['col_notes'] = 'الملاحظات';
$string['hint_many_users_autocomplete'] = 'ملاحظة: استخدم مربع البحث لاختيار الطالب بسرعة (بحث تلقائي).';
$string['select_user_placeholder'] = 'ابحث عن الطالب...';
