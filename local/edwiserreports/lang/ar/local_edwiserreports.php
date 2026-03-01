<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.
/**
 * Plugin strings are defined here.
 *
 * @package     local_edwiserreports
 * @category    string
 * @copyright   2019 wisdmlabs <support@wisdmlabs.com>
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use function Complex\ln;

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'تقارير إدوايزر';
$string['reportsdashboard'] = 'تقارير إدوايزر';
$string['reportsandanalytics'] = 'التقارير والتحليلات';
$string['all'] = 'الكل';
$string['refresh'] = 'تحديث';
$string['noaccess'] = 'عذرًا. ليست لديك صلاحيات للوصول إلى هذه الصفحة.';
$string['showdatafor'] = 'عرض البيانات لـ';
$string['showingdatafor'] = 'يتم عرض البيانات لـ';
$string['dashboard'] = 'لوحة تحكم تقارير إدوايزر';
$string['permissionwarning'] = 'لقد سمحت للمستخدمين التاليين برؤية هذا البلوك وهذا غير موصى به. يرجى إخفاء هذا البلوك عن هؤلاء المستخدمين. بمجرد إخفاء هذا البلوك، لن يظهر مرة أخرى.';
$string['showentries'] = 'عرض الإدخالات';
$string['viewdetails'] = 'عرض التفاصيل';
$string['invalidreport'] = 'تقرير غير صالح';
$string['reportnotexist'] = 'التقرير غير موجود';
$string['noaccess'] = "لا يمكنك الوصول. إما أنك غير مسجل في أي مقرر أو أن الوصول إلى جميع المجموعات ممنوع، وأنت لست ضمن أي مجموعة.";

// Filter strings.
$string['cohort'] = 'دفعة';
$string['group'] = 'مجموعة';
$string['user'] = 'مستخدم';
$string['search'] = 'بحث';
$string['courseandcategories'] = 'المقررات والتصنيفات';
$string['enrollment'] = 'التسجيل';
$string['show'] = 'عرض';
$string['section'] = 'قسم';
$string['activity'] = 'نشاط';
$string['inactive'] = 'غير نشط';
$string['certificate'] = 'شهادة';

/* Blocks Name */
$string['realtimeusers'] = 'مستخدمون في الوقت الحقيقي';
$string['activeusersheader'] = 'حالة نظرة عامة على الموقع';
$string['courseprogress'] = 'تقدم المقرر';
$string['courseprogressheader'] = 'تقدم المقرر';
$string['studentengagementheader'] = 'تفاعل المتعلم';
$string['gradeheader'] = 'الدرجات';
$string['learnerheader'] = 'بلوك المتعلم';
$string['courseengagement'] = 'تفاعل المقرر';
$string['activecoursesheader'] = 'المقررات الشائعة';
$string['certificatestats'] = 'إحصاءات الشهادات';
$string['certificatestatsheader'] = 'إحصاءات الشهادات';
$string['certificatesheader'] = 'إحصاءات الشهادات';
$string['accessinfo'] = 'معلومات دخول الموقع';
$string['siteaccessheader'] = 'معلومات دخول الموقع';
$string['inactiveusers'] = 'قائمة المستخدمين غير النشطين';
$string['inactiveusersheader'] = 'قائمة المستخدمين غير النشطين';
$string['inactiveusersexportheader'] = 'تقرير المستخدمين غير النشطين';
$string['inactiveusersblockexportheader'] = 'تقرير المستخدمين غير النشطين';
$string['date'] = 'التاريخ';
$string['time'] = 'الوقت';
$string['venue'] = 'المكان';
$string['signups'] = 'التسجيلات';
$string['attendees'] = 'الحضور';
$string['name'] = 'الاسم';
$string['course'] = 'المقرر';
$string['issued'] = 'تم الإصدار';
$string['notissued'] = 'لم يتم الإصدار';
$string['nocertificates'] = 'لا توجد شهادة تم إنشاؤها';
$string['nocertificatesawarded'] = 'لم يتم منح أي شهادات';
$string['unselectall'] = 'إلغاء تحديد الكل';
$string['selectall'] = 'تحديد الكل';
$string['activity'] = 'نشاط';
$string['cohorts'] = 'الدفعات';
$string['nographdata'] = 'لا توجد بيانات';

// Breakdown the tooltip string to display in 2 lines.
$string['cpblocktooltip1'] = 'تم إكمال {$a->per} من المقرر';
$string['cpblocktooltip2'] = 'بواسطة {$a->val} مستخدم';
$string['fullname'] = 'الاسم الكامل';
$string['onlinesince'] = 'متصل منذ';
$string['status'] = 'الحالة';
$string['todayslogin'] = 'تسجيل الدخول';
$string['learner'] = 'متعلم';
$string['learners'] = 'المتعلمون';
$string['teachers'] = 'المعلمون';
$string['eventtoday'] = 'أحداث اليوم';
$string['value'] = 'القيمة';
$string['count'] = 'العدد';
$string['enrollments'] = 'التسجيلات';
$string['activitycompletion'] = 'إكمال الأنشطة';
$string['coursecompletion'] = 'إكمال المقرر';
$string['newregistration'] = 'تسجيلات جديدة';
$string['timespent'] = 'الوقت المستغرق';
$string['sessions'] = 'الجلسات';
$string['totalusers'] = 'إجمالي المستخدمين';
$string['sitevisits'] = 'زيارات الموقع لكل ساعة';
$string['lastupdate'] = 'آخر تحديث منذ <span class="minute">0</span> دقيقة';
$string['loading'] = 'جارٍ التحميل...';
$string['last7days'] = 'آخر 7 أيام';
$string['lastweek'] = 'الأسبوع الماضي';
$string['lastmonth'] = 'الشهر الماضي';
$string['lastyear'] = 'العام الماضي';
$string['customdate'] = 'تاريخ مخصص';
$string['rank'] = 'الترتيب';
$string['enrolments'] = 'التسجيلات';
$string['visits'] = 'الزيارات';
$string['totalvisits'] = 'إجمالي الزيارات';
$string['averagevisits'] = 'متوسط الزيارات';
$string['completions'] = 'الإكمالات';
$string['selectdate'] = 'اختر التاريخ';
$string['never'] = 'أبدًا';
$string['before1month'] = 'قبل شهر';
$string['before3month'] = 'قبل 3 أشهر';
$string['before6month'] = 'قبل 6 أشهر';
$string['recipient'] = 'المستلم';
$string['duplicateemail'] = 'بريد إلكتروني مكرر';
$string['invalidemail'] = 'بريد إلكتروني غير صالح';
$string['subject'] = 'الموضوع';
$string['message'] = 'الرسالة';
$string['reset'] = 'إعادة ضبط';
$string['send'] = 'إرسال الآن';
$string['filterdata'] = 'إرسال البيانات المُرشَّحة';
$string['editblocksetting'] = 'تعديل إعدادات البلوك';
$string['editblockcapabilities'] = 'تعديل صلاحيات البلوك';
$string['editreportcapabilities'] = 'تعديل صلاحيات التقرير';
$string['hour'] = 'ساعة';
$string['hours'] = 'ساعات';
$string['minute'] = 'دقيقة';
$string['minutes'] = 'دقائق';
$string['second'] = 'ثانية';
$string['seconds'] = 'ثوانٍ';
$string['hourshort'] = 'س';
$string['minuteshort'] = 'د';
$string['secondshort'] = 'ث';
$string['zerorecords'] = 'لا توجد سجلات مطابقة';
$string['nodata'] = 'لا توجد بيانات';
$string['tableinfo'] = 'عرض _START_ إلى _END_ من أصل _TOTAL_ إدخال';
$string['infoempty'] = 'عرض 0 إلى 0 من أصل 0 إدخال';
$string['allgroups'] = 'جميع المجموعات';
$string['nogroups'] = 'لا توجد مجموعات';
$string['pleaseselectcourse'] = 'يرجى اختيار مقرر لعرض المجموعات';
$string['lastaccess'] = 'آخر وصول';
$string['progress'] = 'التقدم';
$string['avgprogress'] = 'متوسط التقدم';
$string['notyet'] = 'ليس بعد';

/* Block help tooltips */
$string['activeusersblocktitlehelp'] = 'نظرة عامة على النشاط اليومي في موقعك. مهم للمشرفين/المديرين لمتابعة النشاط العام في الموقع.';
$string['activeusersblockhelp'] = 'يعرض هذا البلوك مخططًا للمستخدمين النشطين خلال الفترة مع التسجيلات وإكمال المقررات.';
$string['courseprogressblockhelp'] = 'يعرض هذا البلوك مخططًا دائريًا لتقدم مقرر بنسبة مئوية.';
$string['activecoursesblockhelp'] = 'يعرض هذا البلوك أكثر المقررات نشاطًا بناءً على الزيارات والتسجيلات والإكمالات.';
$string['studentengagementblockhelp'] = 'تعرض تقارير تفاعل المتعلم الوقت الذي يقضيه الطلاب على الموقع والمقررات وإجمالي زيارات المقرر.';
$string['gradeblockhelp'] = 'يعرض هذا البلوك الدرجات.';
$string['learnerblockhelp'] = 'تتبّع تقدمك في المقرر والوقت الذي تقضيه على الموقع.';
$string['certificatestatsblockhelp'] = 'يعرض هذا البلوك جميع الشهادات المخصصة التي تم إنشاؤها وعدد المستخدمين المسجلين الذين حصلوا عليها.';
$string['realtimeusersblockhelp'] = 'يعرض هذا البلوك جميع المستخدمين الذين قاموا بتسجيل الدخول حاليًا في الموقع.';
$string['accessinfoblockhelp'] = 'يعرض هذا البلوك متوسط استخدام الموقع خلال الأسبوع.';
$string['todaysactivityblockhelp'] = 'يعرض هذا البلوك الأنشطة اليومية التي تمت في الموقع.';
$string['inactiveusersblockhelp'] = 'يعرض هذا البلوك قائمة المستخدمين غير النشطين في الموقع.';
$string['inactiveusersexporthelp'] = 'يعرض هذا التقرير عدم نشاط المستخدمين في الموقع';
$string['none'] = 'لا شيء';

/* Block Course Progress */
$string['averagecourseprogress'] = 'متوسط تقدم المقرر';
$string['nocourses'] = 'لم يتم العثور على مقررات';
$string['activity'] = 'نشاط';
$string['activities'] = 'الأنشطة';
$string['student'] = 'طالب';
$string['students'] = 'الطلاب';

/* Block Learning Program */
$string['nolearningprograms'] = 'لم يتم العثور على برامج تعلم';

/* Block Site access information */
$string['siteaccessinformationtask'] = 'حساب معلومات دخول الموقع';
$string['siteaccessrecalculate'] = 'تمت ترقية الإضافة للتو. يرجى <a target="_blank" href="{$a}">تشغيل</a> مهمة <strong>حساب معلومات دخول الموقع</strong> لرؤية النتائج.';
$string['siteaccessinformationcronwarning'] = '<strong>يجب تشغيل</strong> مهمة <strong>حساب معلومات دخول الموقع</strong> كل 24 ساعة. يرجى <a target="_blank" href="{$a}">تشغيلها الآن</a> لرؤية نتائج دقيقة.';
$string['busiest'] = 'الأكثر ازدحامًا';
$string['quietest'] = 'الأقل ازدحامًا';

/* Block Inactive Users */
$string['siteaccess'] = 'دخول الموقع:';
$string['before1month'] = 'قبل شهر';
$string['before3month'] = 'قبل 3 أشهر';
$string['before6month'] = 'قبل 6 أشهر';
$string['noinactiveusers'] = 'لا توجد أي مستخدمين غير نشطين';

/* Site Overview block */
$string['activeuserstask'] = 'حساب بيانات بلوك المستخدمين النشطين';
$string['averageactiveusers'] = 'متوسط المستخدمين النشطين';
$string['totalactiveusers'] = 'إجمالي المستخدمين النشطين';
$string['noactiveusers'] = 'لا يوجد مستخدمون نشطون';
$string['nousers'] = 'لا يوجد مستخدمون';
$string['courseenrolment'] = 'تسجيلات المقرر';
$string['coursecompletionrate'] = 'معدل إكمال المقرر';
$string['totalcourseenrolments'] = 'إجمالي تسجيلات المقرر';
$string['totalcoursecompletions'] = 'إجمالي إكمالات المقرر';
$string['clickondatapoint'] = 'انقر على نقاط البيانات لمزيد من المعلومات';

/* Student Engagement block */
$string['alllearnersummary'] = 'ملخص جميع المتعلمين';
$string['studentengagementexportheader'] = 'ملخص جميع المتعلمين';
$string['visitsonlms'] = 'زيارات الموقع';
$string['timespentonlms'] = 'الوقت المستغرق على الموقع';
$string['timespentonsite'] = 'الوقت المستغرق على الموقع';
$string['timespentoncourse'] = 'الوقت المستغرق على المقرر';
$string['assignmentsubmitted'] = 'الواجبات المرسلة';
$string['visitsoncourse'] = 'زيارات المقرر';
$string['studentengagementtask'] = 'بيانات تفاعل المتعلم';
$string['searchuser'] = 'حسب المستخدم';
$string['emptytable'] = 'لا توجد سجلات للعرض';
$string['courseactivitystatus'] = 'تم تسليم الواجبات، تم إكمال الأنشطة';
$string['courseactivitystatus-submissions'] = 'تم تسليم الواجبات';
$string['courseactivitystatus-completions'] = 'تم إكمال الأنشطة';
$string['lastaccesson'] = 'آخر وصول في';
$string['enrolledcourses'] = 'المقررات المسجل بها';
$string['inprogresscourse'] = 'مقررات قيد التقدم';
$string['completecourse'] = 'مقررات مكتملة';
$string['completionprogress'] = 'تقدم الإكمال';
$string['completedassign'] = 'واجبات مكتملة';
$string['completedquiz'] = 'اختبارات مكتملة';
$string['completedscorm'] = 'حزم SCORM مكتملة';

/* Learner block */
$string['learnercourseprogressreport'] = 'تقرير تقدم المتعلم في المقرر';
$string['learnercourseprogress'] = 'تقدم المتعلم في المقرر';
$string['learnercourseprogressexportheader'] = 'تقدم المتعلم في المقرر';
$string['learnercourseprogressheader'] = 'تقدم المتعلم في المقرر';
$string['learnerreportexportheader'] = 'تقرير المتعلم';
$string['learnerreportheader'] = 'تقرير المتعلم';
$string['searchcourse'] = 'حسب المقرر';
$string['own'] = 'خاصتي';

/* Active Users Page */
$string['noofactiveusers'] = 'عدد المستخدمين النشطين';
$string['noofenrolledusers'] = 'عدد التسجيلات';
$string['noofcompletedusers'] = 'عدد الإكمالات';
$string['email'] = 'البريد الإلكتروني';
$string['emailscheduled'] = 'تمت جدولة البريد';
$string['usersnotavailable'] = 'لا يوجد مستخدمون متاحون لهذا اليوم';
$string['activeusersmodaltitle'] = 'المستخدمون النشطون في {$a->date}';
$string['enrolmentsmodaltitle'] = 'المستخدمون الذين سجلوا في المقررات بتاريخ {$a->date}';
$string['completionsmodaltitle'] = 'المستخدمون الذين أكملوا مقررًا بتاريخ {$a->date}';
$string['recordnotfound'] = 'لم يتم العثور على السجل';
$string['jsondecodefailed'] = 'فشل فك ترميز JSON';
$string['emaildataisnotasarray'] = 'بيانات البريد ليست مصفوفة';
$string['sceduledemailnotexist'] = 'البريد المجدول غير موجود';
$string['searchdate'] = 'حسب التاريخ';
$string['january'] = 'يناير';
$string['february'] = 'فبراير';
$string['march'] = 'مارس';
$string['april'] = 'أبريل';
$string['may'] = 'مايو';
$string['june'] = 'يونيو';
$string['july'] = 'يوليو';
$string['august'] = 'أغسطس';
$string['september'] = 'سبتمبر';
$string['october'] = 'أكتوبر';
$string['november'] = 'نوفمبر';
$string['december'] = 'ديسمبر';

/* Active courses block */
$string['activecoursestask'] = 'حساب بيانات المقررات النشطة';

/* Grades block */
$string['allcompletions'] = 'جميع الإكمالات';
$string['gradeblockview'] = 'عرض بلوك الدرجات';
$string['gradeblockeditadvance'] = 'تعديل متقدم لبلوك الدرجات';
$string['coursegrades'] = 'درجات المقرر';
$string['studentgrades'] = 'درجات الطلاب';
$string['activitygrades'] = 'درجات الأنشطة';
$string['averagegrade'] = 'متوسط الدرجة';
$string['completedassignments'] = 'واجبات مكتملة';
$string['completedquizzes'] = 'اختبارات مكتملة';
$string['completedscorms'] = 'حزم SCORM مكتملة';
$string['clickonchartformoreinfo'] = 'انقر على المخطط لمزيد من المعلومات';

/* Course Progress Page */
$string['coursename'] = 'اسم المقرر';
$string['category'] = 'التصنيف';
$string['notstarted'] = 'لم يبدأ';
$string['inprogress'] = 'قيد التقدم';
$string['atleastoneactivitystarted'] = 'بدأ نشاط واحد على الأقل';
$string['totalactivities'] = 'إجمالي الأنشطة';
$string['avgprogress'] = 'متوسط التقدم';
$string['avggrade'] = 'متوسط الدرجة';
$string['highestgrade'] = 'أعلى درجة';
$string['lowestgrade'] = 'أقل درجة';
$string['totaltimespent'] = 'إجمالي الوقت المستغرق';
$string['avgtimespent'] = 'متوسط الوقت المستغرق';
$string['enrolled'] = 'مسجل';
$string['completed'] = 'مكتمل';
$string['activitycompletion'] = 'إكمال النشاط';
$string['inprogress'] = 'قيد التقدم';

/* Certificates Page */
$string['username'] = 'اسم المستخدم';
$string['useremail'] = 'بريد المستخدم';
$string['dateofissue'] = 'تاريخ الإصدار';
$string['dateofenrol'] = 'تاريخ التسجيل';
$string['grade'] = 'الدرجة';
$string['courseprogress'] = 'تقدم المقرر';
$string['notenrolled'] = 'المستخدم غير مسجل';
$string['searchcertificates'] = 'حسب المتعلم';

/* Site Access Block*/
$string['sun'] = 'الأحد';
$string['mon'] = 'الاثنين';
$string['tue'] = 'الثلاثاء';
$string['wed'] = 'الأربعاء';
$string['thu'] = 'الخميس';
$string['fri'] = 'الجمعة';
$string['sat'] = 'السبت';
$string['time00'] = '12:00 ص';
$string['time01'] = '01:00 ص';
$string['time02'] = '02:00 ص';
$string['time03'] = '03:00 ص';
$string['time04'] = '04:00 ص';
$string['time05'] = '05:00 ص';
$string['time06'] = '06:00 ص';
$string['time07'] = '07:00 ص';
$string['time08'] = '08:00 ص';
$string['time09'] = '09:00 ص';
$string['time10'] = '10:00 ص';
$string['time11'] = '11:00 ص';
$string['time12'] = '12:00 م';
$string['time13'] = '01:00 م';
$string['time14'] = '02:00 م';
$string['time15'] = '03:00 م';
$string['time16'] = '04:00 م';
$string['time17'] = '05:00 م';
$string['time18'] = '06:00 م';
$string['time19'] = '07:00 م';
$string['time20'] = '08:00 م';
$string['time21'] = '09:00 م';
$string['time22'] = '10:00 م';
$string['time23'] = '11:00 م';
$string['siteaccessinfo'] = 'متوسط دخول المستخدمين';

/* Export Strings */
$string['csv'] = 'CSV';
$string['excel'] = 'Excel';
$string['pdf'] = 'PDF';
$string['email'] = 'البريد الإلكتروني';
$string['exporttocsv'] = 'تصدير إلى CSV';
$string['exporttoexcel'] = 'تصدير إلى Excel';
$string['exporttopdf'] = 'تصدير إلى PDF';
$string['exporttopng'] = 'تصدير إلى PNG';
$string['exporttojpeg'] = 'تصدير إلى JPEG';
$string['exporttosvg'] = 'تصدير إلى SVG';
$string['sendoveremail'] = 'إرسال عبر البريد';
$string['copy'] = 'نسخ';
$string['activeusers_status'] = 'مستخدم نشط';
$string['enrolments_status'] = 'مستخدم مسجل';
$string['completions_status'] = 'تم إكمال المقرر';
$string['completedactivity'] = 'نشاط مكتمل';
$string['coursecompletedusers'] = 'تم إكمال المقرر بواسطة المستخدمين';
$string['emailsent'] = 'تم إرسال البريد إلى حساب بريدك';
$string['reportemailhelp'] = 'سيتم إرسال التقرير إلى هذا البريد الإلكتروني.';
$string['emailnotsent'] = 'فشل إرسال البريد';
$string['subject'] = 'الموضوع';
$string['content'] = 'المحتوى';
$string['emailexample'] = 'example1.mail.com, example2.mail.com;';
$string['format'] = 'الصيغة';
$string['formatcsv'] = 'قيمة مفصولة بفواصل (.csv)';
$string['formatexcel'] = 'ملف Excel (.xlsx)';
$string['formatpdf'] = 'تنسيق مستند محمول (.pdf)';
$string['formatpdfimage'] = $string['formatpdf'];
$string['formatpng'] = 'رسوميات الشبكة المحمولة (.png)';
$string['formatjpeg'] = 'مجموعة خبراء التصوير المشتركة (.jpeg)';
$string['formatsvg'] = 'رسوميات متجهة قابلة للتحجيم (.svg)';
$string['link'] = 'رابط';
$string['exportlink'] = 'انقر على {$a} لتنزيل صورة الرسم البياني.';
$string['inavalidkey'] = 'مفتاح تنزيل غير صالح';
$string['supportedformats'] = 'الصيغ المدعومة';
$string['unsupportedformat'] = 'صيغة غير مدعومة';

$string['activeusersblockexportheader'] = 'نظرة عامة على نشاط الموقع';
$string['activeusersblockexporthelp'] = 'يعرض هذا التقرير المستخدمين النشطين وتسجيلات المقرر وإكمالاته خلال الفترة.';
$string['courseprogressblockexportheader'] = 'ملخص جميع المقررات';
$string['courseprogressblockexporthelp'] = 'يعرض هذا التقرير ملخص جميع المقررات.';
$string['activecoursesblockexportheader'] = 'تقرير أكثر المقررات نشاطًا';
$string['activecoursesblockexporthelp'] = 'يعرض هذا التقرير أكثر المقررات نشاطًا بناءً على التسجيلات والزيارات والإكمالات.';
$string['certificatesblockexportheader'] = 'تقرير الشهادات الممنوحة';
$string['certificatesblockexporthelp'] = 'يعرض هذا التقرير الشهادات التي تم إصدارها أو لم يتم إصدارها للمستخدمين المسجلين.';
$string['courseengageblockexportheader'] = 'تقرير تفاعل المقرر';
$string['courseengageblockexporthelp'] = 'يعرض هذا التقرير تفاعل المقرر بواسطة المستخدمين.';
$string['completionblockexportheader'] = 'تقرير إكمال المقرر';
$string['completionexportheader'] = 'تقرير إكمال المقرر';
$string['completionblockexporthelp'] = 'يوفر فكرة عامة عن جميع الأنشطة التي يتم تنفيذها في المقرر بواسطة المتعلمين وإكمالها.';
$string['completionexporthelp'] = 'يوفر فكرة عامة عن جميع الأنشطة التي يتم تنفيذها في المقرر بواسطة المتعلمين وإكمالها.';
$string['studentengagementblockexportheader'] = 'ملخص جميع المتعلمين';
$string['gradeblockexportheader'] = 'أنشطة المتعلم في المقرر';
$string['gradeblockexporthelp'] = 'يعرض هذا التقرير أنشطة المتعلم في المقرر.';
$string['studentengagementexporthelp'] = 'يوفر فكرة عامة عن حالة المتعلم في المقررات المسجل بها مثل الوقت المستغرق والأنشطة المكتملة والواجبات المكتملة والاختبارات وSCORM وغيرها.';
$string['exportlpdetailedreports'] = 'تصدير تقارير تفصيلية';
$string['inactiveusersblockexporthelp'] = 'يعرض هذا التقرير عدم نشاط المستخدمين في الموقع';

$string['times_0'] = '06:30 ص';
$string['times_1'] = '10:00 ص';
$string['times_2'] = '04:30 م';
$string['times_3'] = '10:30 م';
$string['week_0'] = 'الأحد';
$string['week_1'] = 'الاثنين';
$string['week_2'] = 'الثلاثاء';
$string['week_3'] = 'الأربعاء';
$string['week_4'] = 'الخميس';
$string['week_5'] = 'الجمعة';
$string['week_6'] = 'السبت';
$string['monthly_0'] = 'بداية الشهر';
$string['monthly_1'] = 'منتصف الشهر';
$string['monthly_2'] = 'نهاية الشهر';
$string['weeks_on'] = 'الأسبوع في';
$string['emailthisreport'] = 'إرسال هذا التقرير بالبريد';
$string['onevery'] = 'في كل';
$string['duration_0'] = 'يوميًا';
$string['duration_1'] = 'أسبوعيًا';
$string['duration_2'] = 'شهريًا';
$string['everydays'] = 'كل يوم {$a->time}';
$string['everyweeks'] = 'كل {$a->day}';
$string['everymonths'] = 'كل شهر عند {$a->time}';
$string['schedule'] = 'جدولة البريد';
$string['downloadreport'] = 'تنزيل التقرير';
$string['scheduledlist'] = 'جميع التقارير المجدولة';
$string['reset'] = 'إعادة ضبط';
$string['confirmemailremovaltitle'] = 'حذف بريد مجدول';
$string['confirmemailremovalquestion'] = '<p class="px-20">هل تريد حقًا حذف هذا البريد المجدول</p>';

/* Course Engagement Block */
$string['activitystart'] = 'بدأ نشاط واحد على الأقل';
$string['completedhalf'] = 'أكمل 50% من المقررات';
$string['coursecompleted'] = 'تم إكمال المقرر';
$string['nousersavailable'] = 'لا يوجد مستخدمون متاحون';

/* Course Completion Page */
$string['nostudentsenrolled'] = 'لا يوجد مستخدمون مسجلون كطلاب';
$string['completionheader'] = 'إكمال المقرر';
$string['completionreports'] = 'تقارير الإكمال';
$string['completionpercantage'] = 'نسبة الإكمال';
$string['activitycompleted'] = '{$a->completed} من أصل {$a->total}';
$string['allusers'] = 'جميع المستخدمين';
$string['since1week'] = 'منذ أسبوع';
$string['since2weeks'] = 'منذ أسبوعين';
$string['since1month'] = 'منذ شهر';
$string['since1year'] = 'منذ سنة';


/* Course Analytics Page */
$string['lastvisit'] = 'آخر زيارة';
$string['enrolledon'] = 'تم التسجيل في';
$string['enrolltype'] = 'نوع التسجيل';
$string['noofvisits'] = 'عدد الزيارات';
$string['completiontime'] = 'وقت الإكمال';
$string['spenttime'] = 'الوقت المستغرق';
$string['completedon'] = 'اكتمل في';
$string['recentcompletion'] = 'إكمالات حديثة';
$string['recentenrolment'] = 'تسجيلات حديثة';
$string['nousersincourse'] = 'لا يوجد مستخدمون مسجلون في هذا المقرر';
$string['nouserscompleted'] = 'لا يوجد مستخدمون أكملوا هذا المقرر';
$string['nousersvisited'] = 'لا يوجد مستخدمون زاروا هذا المقرر';

/* Cron Task Strings */
$string['updatetables'] = 'تحديث جداول التقارير والتحليلات';
$string['updatingrecordstarted'] = 'بدأ تحديث سجل التقارير والتحليلات...';
$string['updatingrecordended'] = 'انتهى تحديث سجل التقارير والتحليلات...';
$string['updatinguserrecord'] = 'تحديث userid {$a->userid} في courseid {$a->courseid}';
$string['deletingguserrecord'] = 'حذف userid {$a->userid} في courseid {$a->courseid}';
$string['gettinguserrecord'] = 'جلب userid {$a->userid} في courseid {$a->courseid}';
$string['creatinguserrecord'] = 'إنشاء سجلات إكمالات المستخدمين';
$string['sendscheduledemails'] = 'إرسال الرسائل المجدولة';
$string['sendingscheduledemails'] = 'جارٍ إرسال الرسائل المجدولة...';
$string['sending'] = 'جارٍ الإرسال';

/* Cache Strings */
$string['cachedef_edwiserReport'] = 'هذه هي ذاكرة التخزين المؤقت لتقارير إدوايزر';

/* Capabilties */
$string['edwiserReport:view'] = 'عرض لوحة تحكم التقارير والتحليلات';

/* Custom report block */
$string['downloadcustomtreport'] = 'تنزيل تقرير تقدم المستخدمين';
$string['selectdaterange'] = 'اختر نطاق التاريخ';
$string['learningprograms'] = 'برامج التعلم';
$string['courses'] = 'المقررات';
$string['shortname'] = 'الاسم المختصر';
$string['downloadreportincsv'] = 'تنزيل التقارير بصيغة CSV';
$string['startdate'] = 'تاريخ البداية';
$string['enddate'] = 'تاريخ النهاية';
$string['select'] = 'اختيار';
$string['selectreporttype'] = 'اختر نوع التقرير';
$string['completedactivities'] = 'نشاط مكتمل';
$string['completionspercentage'] = 'الإكمال (%)';
$string['firstname'] = 'الاسم الأول';
$string['lastname'] = 'اسم العائلة';
$string['average'] = 'المتوسط (%)';
$string['enrolmentstartdate'] = 'تاريخ بداية التسجيل';
$string['enrolmentenddate'] = 'تاريخ نهاية التسجيل';
$string['enrolmentrangeselector'] = 'محدد نطاق تاريخ التسجيل';
$string['category'] = 'التصنيف';
$string['customreportselectfailed'] = '<h4><i class="fa fa-check" aria-hidden="true"></i> فشل!</h4>حدد أيًا من مربعات الاختيار للحصول على التقارير.';
$string['customreportdatefailed'] = '<h4><i class="fa fa-check" aria-hidden="true"></i> فشل!</h4>حدد تاريخًا صالحًا للتسجيل.';
$string['customreportsuccess'] = '<h4><i class="fa fa-check" aria-hidden="true"></i> تم بنجاح!</h4>تم إرسال الإشعارات بنجاح.';
$string['customreportfailed'] = '<h4><i class="fa fa-check" aria-hidden="true"></i> فشل!</h4>حدد أيًا من مربعات الاختيار للحصول على التقارير.';
$string['duration'] = 'المدة';
$string['na'] = 'غير متاح';
$string['activityname'] = 'اسم النشاط';
$string['searchall'] = 'في جميع الأعمدة';
$string['custom'] = 'مخصص';

// Setting.
$string['edwiserReport_settings'] = 'إعدادات لوحة تحكم تقارير وتحليلات إدوايزر';
$string['selectblocks'] = 'حدد البلوكات التي ستظهر لمدراء التقارير: ';
$string['rpmblocks'] = 'بلوكات مدير التقارير';
$string['addblocks'] = 'إضافة بلوكات';
$string['notselected'] = 'غير محدد';
$string['colortheme'] = 'سمة الألوان';
$string['colorthemehelp'] = 'اختر سمة الألوان للوحة التحكم.';
$string['theme'] = 'السمة';

/* ERROR string */
$string['completiondatealert'] = 'حدد نطاق تاريخ الإكمال الصحيح';
$string['enroldatealert'] = 'حدد نطاق تاريخ التسجيل الصحيح';

/* Report name */
$string['reportname'] = 'custom_reports_{$a->date}.csv';
$string['totalgrade'] = 'إجمالي الدرجة';
$string['attempt'] = 'المحاولة';
$string['attemptstart'] = 'بداية المحاولة';
$string['attemptfinish'] = 'نهاية المحاولة';

$string['editblockview'] = 'تعديل عرض البلوك';
$string['hide'] = 'إخفاء البلوك';
$string['unhide'] = 'إظهار البلوك';
$string['editcapability'] = 'تغيير الصلاحية';

$string['desktopview'] = 'عرض سطح المكتب';
$string['tabletview'] = 'عرض الجهاز اللوحي';
$string['large'] = 'كبير';
$string['medium'] = 'متوسط';
$string['small'] = 'صغير';
$string['position'] = 'الموضع';

$string['capabilties'] = 'الصلاحيات';
$string['activeusersblockview'] = 'عرض حالة نظرة عامة على الموقع';
$string['activeusersblockedit'] = 'تعديل حالة نظرة عامة على الموقع';
$string['activeusersblockeditadvance'] = 'تعديل متقدم لحالة نظرة عامة على الموقع';
$string['activecoursesblockview'] = 'عرض بلوك المقررات الشائعة';
$string['activecoursesblockedit'] = 'تعديل بلوك المقررات الشائعة';
$string['activecoursesblockeditadvance'] = 'تعديل متقدم لبلوك المقررات الشائعة';
$string['studentengagementblockview'] = 'عرض بلوك تفاعل المتعلم';
$string['studentengagementblockedit'] = 'تعديل بلوك تفاعل المتعلم';
$string['studentengagementblockeditadvance'] = 'تعديل متقدم لبلوك تفاعل المتعلم';
$string['learnerblockview'] = 'عرض بلوك المتعلم';
$string['learnerblockedit'] = 'تعديل بلوك المتعلم';
$string['learnerblockeditadvance'] = 'تعديل متقدم لبلوك المتعلم';
$string['courseprogressblockview'] = 'عرض بلوك تقدم المقرر';
$string['courseprogressblockedit'] = 'تعديل بلوك تقدم المقرر';
$string['courseprogressblockeditadvance'] = 'تعديل متقدم لبلوك تقدم المقرر';
$string['certificatesblockview'] = 'عرض بلوك الشهادات';
$string['certificatesblockedit'] = 'تعديل بلوك الشهادات';
$string['certificatesblockeditadvance'] = 'تعديل متقدم لبلوك الشهادات';
$string['liveusersblockview'] = 'عرض بلوك المستخدمين في الوقت الحقيقي';
$string['liveusersblockedit'] = 'تعديل بلوك المستخدمين في الوقت الحقيقي';
$string['liveusersblockeditadvance'] = 'تعديل متقدم لبلوك المستخدمين في الوقت الحقيقي';
$string['siteaccessblockview'] = 'عرض بلوك معلومات دخول الموقع';
$string['siteaccessblockedit'] = 'تعديل بلوك معلومات دخول الموقع';
$string['siteaccessblockeditadvance'] = 'تعديل متقدم لبلوك معلومات دخول الموقع';
$string['todaysactivityblockview'] = 'عرض بلوك نشاط اليوم';
$string['todaysactivityblockedit'] = 'تعديل بلوك نشاط اليوم';
$string['todaysactivityblockeditadvance'] = 'تعديل متقدم لبلوك نشاط اليوم';
$string['inactiveusersblockview'] = 'عرض بلوك المستخدمين غير النشطين';
$string['inactiveusersblockedit'] = 'تعديل بلوك المستخدمين غير النشطين';
$string['inactiveusersblockeditadvance'] = 'تعديل متقدم لبلوك المستخدمين غير النشطين';

/* Course progress manager strings */
$string['update_course_progress_data'] = 'تحديث بيانات تقدم المقرر';

/* Course Completion Event */
$string['coursecompletionevent'] = 'حدث إكمال المقرر';
$string['courseprogessupdated'] = 'تم تحديث تقدم المقرر';

/* Error Strings */
$string['invalidparam'] = 'تم العثور على معامل غير صالح';
$string['moduleidnotdefined'] = 'معرف الموديول غير مُعرّف';
$string['clicktogetuserslist'] = 'انقر على الأرقام للحصول على قائمة المستخدمين';

/* Email Schedule Strings */
$string['enabledisableemail'] = 'تمكين/تعطيل البريد';
$string['scheduleerrormsg'] = '<div class="alert alert-danger"><b>خطأ:</b> حدث خطأ أثناء جدولة البريد</div>';
$string['schedulesuccessmsg'] = '<div class="alert alert-success"><b>تم:</b> تمت جدولة البريد بنجاح</div>';
$string['deletesuccessmsg'] = '<div class="alert alert-success"><b>تم:</b> تم حذف البريد بنجاح</div>';
$string['deleteerrormsg'] = '<div class="alert alert-danger"><b>خطأ:</b> فشل حذف البريد</div>';
$string['emptyerrormsg'] = '<div class="alert alert-danger"><b>خطأ:</b> حقلا الاسم والمستلم لا يمكن أن يكونا فارغين</div>';
$string['emailinvaliderrormsg'] = '<div class="alert alert-danger"><b>خطأ:</b> عناوين بريد غير صالحة (لا يُسمح بالمسافات)</div>';
$string['scheduledemaildisbled'] = '<div class="alert alert-success"><b>تم:</b> تم تعطيل البريد المجدول</div>';
$string['scheduledemailenabled'] = '<div class="alert alert-success"><b>تم:</b> تم تمكين البريد المجدول</div>';
$string['noscheduleemails'] = 'لا توجد رسائل مجدولة';
$string['nextrun'] = 'التشغيل التالي';
$string['frequency'] = 'التكرار';
$string['manage'] = 'إدارة';
$string['scheduleemailfor'] = 'جدولة البريد لـ';
$string['edit'] = 'تعديل';
$string['delete'] = 'حذف';
$string['report/edwiserreports_activeusersblock:editadvance'] = 'تعديل متقدم';

/* Custom Reports block related strings */
$string['customreport'] = 'تقرير مخصص';
$string['customreportedit'] = 'تقارير مخصصة';
$string['customreportexportpdfnote'] = 'إذا لم تكن جميع الأعمدة مرئية، يمكنك استخدام CSV أو Excel لتصدير التقرير.';
$string['reportspreview'] = 'معاينة التقارير';
$string['reportsfilter'] = 'تصفية التقارير';
$string['noreportspreview'] = 'لا توجد معاينة متاحة';
$string['userfields'] = 'حقول المستخدم';
$string['coursefields'] = 'حقول المقرر';
$string['activityfields'] = 'حقول النشاط';
$string['reportslist'] = 'قائمة التقارير المخصصة';
$string['noreportslist'] = 'لا توجد تقارير مخصصة';
$string['allcohorts'] = 'جميع الدفعات';
$string['allstudents'] = 'جميع الطلاب';
$string['allactivities'] = 'جميع الأنشطة';
$string['save'] = 'حفظ';
$string['reportname'] = 'اسم التقرير';
$string['reportshortname'] = 'الاسم المختصر';
$string['savecustomreport'] = 'حفظ التقرير المخصص';
$string['downloadenable'] = 'تمكين التنزيل';
$string['emptyfullname'] = 'حقل اسم التقرير مطلوب';
$string['emptyshortname'] = 'حقل الاسم المختصر للتقرير مطلوب';
$string['nospecialchar'] = 'حقل الاسم المختصر للتقرير لا يسمح بالرموز الخاصة';
$string['reportssavesuccess'] = 'تم حفظ التقارير المخصصة بنجاح';
$string['reportssaveerror'] = 'فشل حفظ التقارير المخصصة';
$string['shortnameexist'] = 'الاسم المختصر موجود مسبقًا';
$string['createdby'] = 'الكاتب';
$string['sno'] = 'م.';
$string['datecreated'] = 'تاريخ الإنشاء';
$string['datemodified'] = 'تاريخ التعديل';
$string['enabledesktop'] = 'مفعّل لسطح المكتب';
$string['noresult'] = 'لا توجد نتائج';
$string['enabledesktop'] = 'إضافة إلى لوحة التقارير';
$string['disabledesktop'] = 'إزالة من لوحة التقارير';
$string['editreports'] = 'تعديل التقارير';
$string['deletereports'] = 'حذف التقارير';
$string['deletesuccess'] = 'تم حذف التقارير بنجاح';
$string['deletefailed'] = 'فشل حذف التقارير';
$string['deletecustomreportstitle'] = 'عنوان حذف التقارير المخصصة';
$string['deletecustomreportsquestion'] = 'هل تريد حقًا حذف هذه التقارير المخصصة؟';
$string['createcustomreports'] = 'إنشاء/إدارة بلوك التقارير المخصصة';
$string['searchreports'] = 'حسب التقارير';
$string['title'] = 'العنوان';
$string['createreports'] = 'إنشاء تقرير جديد';
$string['updatereports'] = 'تحديث التقارير';
$string['courseformat'] = 'تنسيق المقرر';
$string['completionenable'] = 'تمكين إكمال المقرر';
$string['guestaccess'] = 'وصول الضيف للمقرر';
$string['selectcourses'] = 'اختر المقررات';
$string['selectcohorts'] = 'اختر الدفعات';
$string['createnewcustomreports'] = 'إنشاء تقرير جديد';
$string['coursestartdate'] = 'تاريخ بداية المقرر';
$string['courseenddate'] = 'تاريخ نهاية المقرر';
$string['totalactivities'] = 'إجمالي الأنشطة';
$string['incompletedactivities'] = 'أنشطة غير مكتملة';
$string['coursecategory'] = 'تصنيف المقرر';
$string['courseenroldate'] = 'تاريخ التسجيل بالمقرر';
$string['coursecompletionstatus'] = 'حالة إكمال المقرر';
$string['learninghours'] = 'ساعات التعلم';
$string['invalidsecretkey'] = 'مفتاح سري غير صالح. يرجى تسجيل الخروج ثم تسجيل الدخول مرة أخرى.';
$string['newselectcohort'] = 'اختر الدفعة';
$string['selectcourse'] = 'اختر المقرر';
$string['selectuserfields'] = 'اختر حقول المستخدم';
$string['selectcoursefields'] = 'اختر حقول المقرر';

// Old log.
$string['oldloginfo'] = 'حدد تاريخ البداية واضبط الحد الأقصى للوقت بين نقرتين في الجلسة نفسها';
$string['oldlogmintime'] = 'تحديد تاريخ البداية';
$string['oldlogmintime_help'] = 'وصف تاريخ البداية - اختر أي تاريخ من الفترة السابقة قبل تثبيت Edwiser Reports، لجلب وتجميع بيانات سجلات المستخدم القديمة من موقع مودل إلى Edwiser Reports. سيضيف ذلك ويعالج جميع البيانات التاريخية لموقعك كجزء من Edwiser Reports. <br><strong>مثال:</strong> إذا أردت سحب سجلات المستخدم القديمة من شهر أكتوبر في العام السابق من موقع مودل. تأكد من حفظها ومعالجتها بعد تثبيت الإضافة. يمكنك ضبط هذا التاريخ كـ 1 أكتوبر 2020. وبالمثل يمكن ضبط أي تاريخ سابق.';
$string['oldloglimit'] = 'الحد الأقصى للوقت المنقضي بين نقرتين';
$string['oldloglimit_help'] = 'يساعدك هذا على تحديد مدة الجلسة، أي عدد الدقائق أو الثواني أو الساعات بين نقرتين.';
$string['fetcholdlogs'] = 'جلب سجلات مودل القديمة';
$string['fetchingoldlogs'] = 'جارٍ جلب السجلات القديمة';
$string['fetcholdlogsquestion'] = 'سيتم تنظيف بيانات السجل لجميع الأوقات وإعادة حسابها باستخدام سجلات مودل. قد يستغرق ذلك وقتًا مع بيانات سجلات كبيرة. يجب تشغيل هذه المهمة مرة واحدة فقط.';
$string['fetch'] = 'جلب';
$string['calculate'] = 'حساب';
$string['oldlognote'] = 'ملاحظة: يتم تحويل سجل موقعك من {$a->from} إلى {$a->to} ليصبح متوافقًا مع تتبع الوقت في Edwiser Reports. تخطي هذه العملية سيؤدي إلى عدم التقاط سجلات مودل القديمة في لوحة Edwiser Reports.';
$string['fetcholdlogsdescription'] = 'جلب بيانات سجلات المستخدم القديمة (البيانات المحفوظة في مودل قبل تثبيت Edwiser Reports)';
$string['fetchmodalcontent'] = 'يبدو أن موقعك يحتوي على سجلات قديمة يمكن تحويلها إلى بيانات تتبع الوقت في Edwiser Reports. ستكون عملية لمرة واحدة.<br>
رابط صفحة التحويل متاح دائمًا في إدارة الموقع -> الإضافات -> قائمة Edwiser Reports.<br>
<strong>متابعة:</strong> المتابعة لإجراء التحويل. <br>
<strong>لاحقًا:</strong> عرض هذه النافذة المنبثقة بعد 7 أيام. <br>
<strong>أبدًا:</strong> عدم التحويل وعدم عرض هذه النافذة مرة أخرى.';
$string['overallprogress'] = 'التقدم العام';
$string['later'] = 'لاحقًا';
$string['time'] = 'الوقت';
$string['oldlogmysqlwarning'] = 'إصدار MySQL لديك هو {$a}. سيتم استرجاع السجل ببطء. يتطلب الأمر MySQL 8.0.0 أو أعلى لاسترجاع أسرع.';

// Settings.
$string['generalsettings'] = 'الإعدادات العامة';
$string['blockssettings'] = 'إعدادات البلوكات';
$string['trackfrequency'] = 'تكرار تحديث سجل الوقت';
$string['trackfrequencyhelp'] = 'يساعدك هذا الإعداد على تحديد تكرار تحديث سجل وقت المستخدم (تسلسل تفصيلي لأنشطة المستخدم مع طابع زمني) في قاعدة البيانات.
';
$string['precalculated'] = 'عرض البيانات المحسوبة مسبقًا';
$string['precalculatedhelp'] = 'عند التمكين، يتم تحميل تقارير الأسبوع/الشهر/السنة بشكل أسرع لأنها تُحسب مسبقًا باستمرار وتُخزّن في الخلفية لتسريع تحميل التقارير.

عند التعطيل، تتوقف عملية التوليد المسبق في الخلفية، وبالتالي ستقوم لوحة التقارير بجلب البيانات ومعالجتها وحسابها عند الطلب فقط (عند تطبيق الفلاتر)، ما يزيد زمن تحميل التقارير.

نوصي بتمكين هذه الميزة.

<strong>ملاحظة:</strong> يجب جدولة مهمة Cron لتعمل كل ساعة للحصول على بيانات دقيقة. قم بإيقاف هذا الإعداد إذا لم يتم إعداد Cron للتشغيل بشكل متكرر.
';
$string['positionhelp'] = 'تحديد موضع البلوك على لوحة التحكم.';
$string['positionhelpupgrade'] = '<br><strong>ملاحظة: لا تعدّل هذا الإعداد في صفحة الترقية. يمكنك إعادة ترتيب البلوكات من لوحة التحكم وصفحة إعدادات الإدارة.</strong>';
$string['desktopsize'] = 'الحجم في سطح المكتب';
$string['desktopsizehelp'] = 'حجم البلوك في أجهزة سطح المكتب';
$string['tabletsize'] = 'الحجم في الجهاز اللوحي';
$string['tabletsizehelp'] = 'حجم البلوك في أجهزة الجهاز اللوحي';
$string['rolesetting'] = 'الأدوار المسموح بها';
$string['rolesettinghelp'] = 'حدّد المستخدمين الذين يمكنهم رؤية هذا البلوك';
$string['confignotfound'] = 'لم يتم العثور على إعدادات لهذه الإضافة';

// Settings for plugin upgrade.
$string['activeusersrolesetting'] = 'الأدوار المسموح بها لبلوك حالة نظرة عامة على الموقع';
$string['courseprogressrolesetting'] = 'الأدوار المسموح بها لبلوك تقدم المقرر';
$string['studentengagementrolesetting'] = 'الأدوار المسموح بها لبلوك تفاعل المتعلم';
$string['learnerrolesetting'] = 'الأدوار المسموح بها لبلوك المتعلم';
$string['activecoursesrolesetting'] = 'الأدوار المسموح بها لبلوك المقررات الشائعة';
$string['certificatesrolesetting'] = 'الأدوار المسموح بها لبلوك الشهادات';
$string['liveusersrolesetting'] = 'الأدوار المسموح بها لبلوك المستخدمين في الوقت الحقيقي';
$string['siteaccessrolesetting'] = 'الأدوار المسموح بها لبلوك معلومات دخول الموقع';
$string['todaysactivityrolesetting'] = 'الأدوار المسموح بها لبلوك نشاط اليوم';
$string['inactiveusersrolesetting'] = 'الأدوار المسموح بها لبلوك المستخدمين غير النشطين';
$string['graderolesetting'] = 'الأدوار المسموح بها لبلوك الدرجات';

$string['activeusersdesktopsize'] = 'حجم بلوك حالة نظرة عامة على الموقع في سطح المكتب';
$string['courseprogressdesktopsize'] = 'حجم بلوك تقدم المقرر في سطح المكتب';
$string['studentengagementdesktopsize'] = 'حجم بلوك تفاعل المتعلم في سطح المكتب';
$string['learnerdesktopsize'] = 'حجم بلوك المتعلم في سطح المكتب';
$string['activecoursesdesktopsize'] = 'حجم بلوك المقررات الشائعة في سطح المكتب';
$string['certificatesdesktopsize'] = 'حجم بلوك الشهادات في سطح المكتب';
$string['liveusersdesktopsize'] = 'حجم بلوك المستخدمين في الوقت الحقيقي في سطح المكتب';
$string['siteaccessdesktopsize'] = 'حجم بلوك معلومات دخول الموقع في سطح المكتب';
$string['todaysactivitydesktopsize'] = 'حجم بلوك نشاط اليوم في سطح المكتب';
$string['inactiveusersdesktopsize'] = 'حجم بلوك المستخدمين غير النشطين في سطح المكتب';
$string['gradedesktopsize'] = 'حجم بلوك الدرجات في سطح المكتب';

$string['activeuserstabletsize'] = 'حجم بلوك حالة نظرة عامة على الموقع في الجهاز اللوحي';
$string['courseprogresstabletsize'] = 'حجم بلوك تقدم المقرر في الجهاز اللوحي';
$string['studentengagementtabletsize'] = 'حجم بلوك تفاعل المتعلم في الجهاز اللوحي';
$string['learnertabletsize'] = 'حجم بلوك المتعلم في الجهاز اللوحي';
$string['activecoursestabletsize'] = 'حجم بلوك المقررات الشائعة في الجهاز اللوحي';
$string['certificatestabletsize'] = 'حجم بلوك الشهادات في الجهاز اللوحي';
$string['liveuserstabletsize'] = 'حجم بلوك المستخدمين في الوقت الحقيقي في الجهاز اللوحي';
$string['siteaccesstabletsize'] = 'حجم بلوك معلومات دخول الموقع في الجهاز اللوحي';
$string['todaysactivitytabletsize'] = 'حجم بلوك نشاط اليوم في الجهاز اللوحي';
$string['inactiveuserstabletsize'] = 'حجم بلوك المستخدمين غير النشطين في الجهاز اللوحي';
$string['gradetabletsize'] = 'حجم بلوك الدرجات في الجهاز اللوحي';

$string['activeusersposition'] = 'موضع بلوك حالة نظرة عامة على الموقع';
$string['courseprogressposition'] = 'موضع بلوك تقدم المقرر';
$string['studentengagementposition'] = 'موضع بلوك تفاعل المتعلم';
$string['learnerposition'] = 'موضع بلوك المتعلم';
$string['activecoursesposition'] = 'موضع بلوك المقررات الشائعة';
$string['certificatesposition'] = 'موضع بلوك الشهادات';
$string['liveusersposition'] = 'موضع بلوك المستخدمين في الوقت الحقيقي';
$string['siteaccessposition'] = 'موضع بلوك معلومات دخول الموقع';
$string['todaysactivityposition'] = 'موضع بلوك نشاط اليوم';
$string['inactiveusersposition'] = 'موضع بلوك المستخدمين غير النشطين';
$string['gradeposition'] = 'موضع بلوك الدرجات';

// License.
$string['licensestatus'] = 'إدارة الترخيص';
$string['licensenotactive'] = '<strong>تنبيه!</strong> الترخيص غير مفعّل، يرجى <strong>تفعيل</strong> الترخيص من إعدادات Edwiser Reports.';
$string['licensenotactiveadmin'] = '<strong>تنبيه!</strong> الترخيص غير مفعّل، يرجى <strong>تفعيل</strong> الترخيص <a href="'.$CFG->wwwroot.'/admin/settings.php?section=local_edwiserreports" >هنا</a>.';
$string['activatelicense'] = 'تفعيل الترخيص';
$string['deactivatelicense'] = 'إلغاء تفعيل الترخيص';
$string['renewlicense'] = 'تجديد الترخيص';
$string['active'] = 'نشط';
$string['suspended'] = 'معلّق';
$string['notactive'] = 'غير نشط';
$string['expired'] = 'منتهي';
$string['no_activations_left'] = 'تجاوز الحد';
$string['licensekey'] = 'مفتاح الترخيص';
$string['noresponsereceived'] = 'لم يتم تلقي رد من الخادم. يرجى المحاولة لاحقًا.';
$string['licensekeydeactivated'] = 'تم إلغاء تفعيل مفتاح الترخيص.';
$string['siteinactive'] = 'الموقع غير نشط (اضغط تفعيل الترخيص لتفعيل الإضافة).';
$string['entervalidlicensekey'] = 'يرجى إدخال مفتاح ترخيص صالح.';
$string['nolicenselimitleft'] = 'تم الوصول إلى الحد الأقصى للتفعيل، لا توجد تفعيلات متبقية.';
$string['licensekeyisdisabled'] = 'مفتاح الترخيص معطّل.';
$string['licensekeyhasexpired'] = 'انتهت صلاحية مفتاح الترخيص. يرجى التجديد.';
$string['licensekeyactivated'] = 'تم تفعيل مفتاح الترخيص.';
$string['enterlicensekey'] = 'يرجى إدخال مفتاح الترخيص الصحيح.';

// Visits On Site block.
$string['visitsonsiteheader'] = 'زيارات الموقع';
$string['visitsonsiteblockhelp'] = 'عدد زيارات المستخدمين لموقعك ضمن جلسة مستخدم واحدة. مدة الجلسة تُحدد من إعدادات Edwiser Reports.';
$string['visitsonsiteblockview'] = 'عرض زيارات الموقع';
$string['visitsonsiteblockedit'] = 'تعديل زيارات الموقع';
$string['visitsonsiterolesetting'] = 'الأدوار المسموح بها لزيارات الموقع';
$string['visitsonsitedesktopsize'] = 'حجم زيارات الموقع في سطح المكتب';
$string['visitsonsitetabletsize'] = 'حجم زيارات الموقع في الجهاز اللوحي';
$string['visitsonsiteposition'] = 'موضع زيارات الموقع';
$string['visitsonsiteblockexportheader'] = 'تقرير زيارات الموقع';
$string['visitsonsiteblockexporthelp'] = 'يعرض هذا التقرير البيانات المصدّرة لزيارات الموقع.';
$string['visitsonsiteblockeditadvance'] = 'تعديل متقدم لبلوك زيارات الموقع';
$string['averagesitevisits'] = 'متوسط زيارات الموقع';
$string['totalsitevisits'] = 'إجمالي زيارات الموقع';

// Time spent on site block.
$string['timespentonsiteheader'] = 'الوقت المستغرق على الموقع';
$string['timespentonsiteblockhelp'] = 'الوقت الذي يقضيه المستخدمون على موقعك في اليوم.';
$string['timespentonsiteblockview'] = 'عرض الوقت المستغرق على الموقع';
$string['timespentonsiteblockedit'] = 'تعديل الوقت المستغرق على الموقع';
$string['timespentonsiterolesetting'] = 'الأدوار المسموح بها للوقت المستغرق على الموقع';
$string['timespentonsitedesktopsize'] = 'حجم الوقت المستغرق على الموقع في سطح المكتب';
$string['timespentonsitetabletsize'] = 'حجم الوقت المستغرق على الموقع في الجهاز اللوحي';
$string['timespentonsiteposition'] = 'موضع الوقت المستغرق على الموقع';
$string['timespentonsiteblockexportheader'] = 'تقرير الوقت المستغرق على الموقع';
$string['timespentonsiteblockexporthelp'] = 'يعرض هذا التقرير البيانات المصدّرة للوقت المستغرق على الموقع.';
$string['timespentonsiteblockeditadvance'] = 'تعديل متقدم لبلوك الوقت المستغرق على الموقع';
$string['averagetimespent'] = 'متوسط الوقت المستغرق';

// Time spent on course block.
$string['timespentoncourseheader'] = 'الوقت المستغرق على المقرر';
$string['timespentoncourseblockhelp'] = 'الوقت الذي يقضيه المتعلمون في مقررات محددة خلال اليوم.';
$string['timespentoncourseblockview'] = 'عرض الوقت المستغرق على المقرر';
$string['timespentoncourseblockedit'] = 'تعديل الوقت المستغرق على المقرر';
$string['timespentoncourserolesetting'] = 'الأدوار المسموح بها للوقت المستغرق على المقرر';
$string['timespentoncoursedesktopsize'] = 'حجم الوقت المستغرق على المقرر في سطح المكتب';
$string['timespentoncoursetabletsize'] = 'حجم الوقت المستغرق على المقرر في الجهاز اللوحي';
$string['timespentoncourseposition'] = 'موضع الوقت المستغرق على المقرر';
$string['timespentoncourseblockexportheader'] = 'تقرير الوقت المستغرق على المقرر';
$string['timespentoncourseblockexporthelp'] = 'يعرض هذا التقرير البيانات المصدّرة للوقت المستغرق على المقرر.';
$string['timespentoncourseblockeditadvance'] = 'تعديل متقدم لبلوك الوقت المستغرق على المقرر';

// Course activity block.
$string['courseactivitystatusheader'] = 'حالة نشاط المقرر';
$string['courseactivitystatusblockhelp'] = 'أنشطة المقرر التي ينفذها المتعلمون. وهو مزيج من مخططات خطية للأنشطة المكتملة والواجبات المُرسلة.';
$string['courseactivitystatusblockview'] = 'عرض حالة نشاط المقرر';
$string['courseactivitystatusblockedit'] = 'تعديل حالة نشاط المقرر';
$string['courseactivitystatusrolesetting'] = 'الأدوار المسموح بها لحالة نشاط المقرر';
$string['courseactivitystatusdesktopsize'] = 'حجم حالة نشاط المقرر في سطح المكتب';
$string['courseactivitystatustabletsize'] = 'حجم حالة نشاط المقرر في الجهاز اللوحي';
$string['courseactivitystatusposition'] = 'موضع حالة نشاط المقرر';
$string['courseactivitystatusblockexportheader'] = 'تقرير حالة نشاط المقرر';
$string['courseactivitystatusblockexporthelp'] = 'يعرض هذا التقرير البيانات المصدّرة لحالة نشاط المقرر.';
$string['courseactivitystatusblockeditadvance'] = 'تعديل متقدم لبلوك حالة نشاط المقرر';
$string['averagecompletion'] = 'متوسط الأنشطة المكتملة';
$string['totalassignment'] = 'إجمالي الواجبات المُرسلة';
$string['totalcompletion'] = 'إجمالي الأنشطة المكتملة';

// Learner Course Progress block.
$string['learnercourseprogressheader'] = 'تقدمي في المقرر';
$string['learnercourseprogressblockhelp'] = 'تقدم إكمالك لمقرر محدد.';
$string['learnercourseprogressblockview'] = 'عرض تقدمي في المقرر';
$string['learnercourseprogressblockedit'] = 'تعديل تقدمي في المقرر';
$string['learnercourseprogressrolesetting'] = 'الأدوار المسموح بها لتقدمي في المقرر';
$string['learnercourseprogressdesktopsize'] = 'حجم تقدمي في المقرر في سطح المكتب';
$string['learnercourseprogresstabletsize'] = 'حجم تقدمي في المقرر في الجهاز اللوحي';
$string['learnercourseprogressposition'] = 'موضع تقدمي في المقرر';
$string['learnercourseprogressblockexportheader'] = 'تقرير تقدمي في المقرر';
$string['learnercourseprogressblockexporthelp'] = 'يعرض هذا التقرير البيانات المصدّرة لتقدمي في المقرر.';
$string['learnercourseprogressblockeditadvance'] = 'تعديل متقدم لبلوك تقدمي في المقرر';

// Learner Time spent on site block.
$string['learnertimespentonsiteheader'] = 'وقتي على الموقع';
$string['learnertimespentonsiteblockhelp'] = 'الوقت الذي تقضيه على الموقع في اليوم.';
$string['learnertimespentonsiteblockview'] = 'عرض وقتي على الموقع';
$string['learnertimespentonsiteblockedit'] = 'تعديل وقتي على الموقع';
$string['learnertimespentonsiterolesetting'] = 'الأدوار المسموح بها لوقتي على الموقع';
$string['learnertimespentonsitedesktopsize'] = 'حجم وقتي على الموقع في سطح المكتب';
$string['learnertimespentonsitetabletsize'] = 'حجم وقتي على الموقع في الجهاز اللوحي';
$string['learnertimespentonsiteposition'] = 'موضع وقتي على الموقع';
$string['learnertimespentonsiteblockexportheader'] = 'تقرير وقتي على الموقع';
$string['learnertimespentonsiteblockexporthelp'] = 'يعرض هذا التقرير البيانات المصدّرة لوقتي على الموقع.';
$string['learnertimespentonsiteblockeditadvance'] = 'تعديل متقدم لبلوك وقتي على الموقع';
$string['site'] = 'الموقع';
$string['completed-y'] = 'مكتمل';
$string['completed-n'] = 'غير مكتمل';

// Course Engagement block.
$string['courseengagementheader'] = 'بلوك تفاعل المقرر';
$string['courseengagementblockhelp'] = 'يعرض هذا البلوك بيانات تفاعل المقرر.';
$string['courseengagementblockview'] = 'عرض بلوك تفاعل المقرر';
$string['courseengagementblockedit'] = 'تعديل بلوك تفاعل المقرر';
$string['courseengagementrolesetting'] = 'الأدوار المسموح بها لبلوك تفاعل المقرر';
$string['courseengagementdesktopsize'] = 'حجم بلوك تفاعل المقرر في سطح المكتب';
$string['courseengagementtabletsize'] = 'حجم بلوك تفاعل المقرر في الجهاز اللوحي';
$string['courseengagementposition'] = 'موضع بلوك تفاعل المقرر';
$string['courseengagementblockexportheader'] = 'تقرير بلوك تفاعل المقرر';
$string['courseengagementblockexporthelp'] = 'يعرض هذا التقرير البيانات المصدّرة لبلوك تفاعل المقرر.';
$string['courseengagementblockeditadvance'] = 'تعديل متقدم لبلوك تفاعل المقرر';
$string['categoryname'] = 'اسم التصنيف';

// Top page insights.
$string['newregistrations'] = 'تسجيلات جديدة';
$string['courseenrolments'] = 'تسجيلات المقرر';
$string['coursecompletions'] = 'إكمالات المقرر';
$string['activeusers'] = 'مستخدمون نشطون';
$string['activitycompletions'] = 'إكمالات الأنشطة';
$string['timespentoncourses'] = 'الوقت المستغرق على المقررات';
$string['totalcoursesenrolled'] = 'إجمالي المقررات المسجل بها';
$string['coursecompleted'] = 'تم إكمال المقرر';
$string['activitiescompleted'] = 'أنشطة مكتملة';

// Course activities summary report page.
$string['courseactivitiessummaryview'] = 'عرض ملخص أنشطة المقرر';
$string['courseactivitiessummaryeditadvance'] = 'تعديل متقدم لملخص أنشطة المقرر';
$string['courseactivitiessummary'] = 'ملخص أنشطة المقرر';
$string['courseactivitiessummaryexportheader'] = 'ملخص أنشطة المقرر';
$string['courseactivitiessummaryheader'] = 'ملخص أنشطة المقرر';
$string['courseactivitiessummaryexporthelp'] = 'هنا يمكن للمدراء/المعلمين فهم أي الأنشطة وأنواع الأنشطة تعمل جيدًا وأيها لا.';
$string['allsections'] = 'جميع الأقسام';
$string['allmodules'] = 'جميع الوحدات';
$string['exclude'] = 'استبعاد';
$string['notstarted'] = 'لم يبدأ';
$string['inactivesince1month'] = 'مستخدمون غير نشطين منذ شهر';
$string['inactivesince1year'] = 'مستخدمون غير نشطين منذ سنة';
$string['learnerscompleted'] = 'المتعلمون المكتملون';
$string['completionrate'] = 'معدل الإكمال';
$string['passgrade'] = 'درجة النجاح';
$string['averagegrade'] = 'متوسط الدرجة';
$string['searchactivity'] = 'حسب النشاط';
$string['alltime'] = 'كل الأوقات';

// Learner Course Progress Reports.
$string['learnercourseprogressexporthelp'] = 'يمكن للمدراء والمعلمين رؤية تقرير بجميع المقررات المسجل بها متعلم محدد.';
$string['learnercourseprogressview'] = 'عرض تقدم المتعلم في المقرر';
$string['learnercourseprogresseditadvance'] = 'تعديل تقدم المتعلم في المقرر';
$string['learnerview'] = 'عرض تقدم المتعلم في المقرر (للمتعلم)';
$string['learnereditadvance'] = 'تعديل تقدم المتعلم في المقرر (للمتعلم)';
$string['completedactivities'] = 'أنشطة مكتملة';
$string['attemptedactivities'] = 'أنشطة تمّت محاولتها';
$string['notenrolledincourse'] = 'المستخدم {$a->user} غير مسجل في المقرر {$a->course}';
$string['gradedon'] = 'تم التقييم في';
$string['attempts'] = 'المحاولات';
$string['firstaccess'] = 'أول وصول';
$string['notyetstarted'] = 'لم يبدأ بعد';

// All courses summary.
$string['allcoursessummary'] = 'ملخص جميع المقررات';
$string['allcoursessummaryexportheader'] = 'ملخص جميع المقررات';
$string['allcoursessummaryheader'] = 'ملخص جميع المقررات';
$string['allcoursessummaryview'] = 'عرض ملخص جميع المقررات';
$string['allcoursessummaryeditadvance'] = 'تعديل متقدم لملخص جميع المقررات';
$string['allcoursessummaryexporthelp'] = 'تقرير نظرة عامة على المقرر لفهم التفاعل والنشاط العام مثل إجمالي تسجيلات المتعلمين والإكمالات وغيرها.';

// Learner Course Activities.
$string['learnercourseactivities'] = 'أنشطة المتعلم في المقرر';
$string['learnercourseactivitiesheader'] = 'أنشطة المتعلم في المقرر';
$string['learnercourseactivitiesexportheader'] = 'أنشطة المتعلم في المقرر';
$string['learnercourseactivitiesexporthelp'] = 'يوفر فكرة عن جميع الدرجات المستلمة في جميع الأنشطة القابلة للتقييم في المقرر.';
$string['learnercourseactivitiespdfcontent'] = 'المقرر: {$a->course} <br>الطالب: {$a->student}';
$string['learnercourseactivitiesview'] = 'عرض أنشطة المتعلم في المقرر';
$string['learnercourseactivitieseditadvance'] = 'تعديل متقدم لأنشطة المتعلم في المقرر';
$string['completionstatus'] = 'حالة الإكمال';

// Course Activity Completion.
$string['courseactivitycompletion'] = 'إكمال نشاط المقرر';
$string['courseactivitycompletionheader'] = 'إكمال نشاط المقرر';
$string['courseactivitycompletionexportheader'] = 'إكمال نشاط المقرر';
$string['courseactivitycompletionexporthelp'] = 'يوفر فكرة عن جميع الدرجات في جميع الأنشطة القابلة للتقييم حسب المقرر.';
$string['courseactivitycompletionview'] = 'عرض إكمال نشاط المقرر';
$string['courseactivitycompletioneditadvance'] = 'تعديل متقدم لإكمال نشاط المقرر';


// Summary card.
$string['avgvisits'] = 'متوسط الزيارات';
$string['avgtimespent'] = 'متوسط الوقت المستغرق';
$string['totalsections'] = 'إجمالي الأقسام';
$string['highgrade'] = 'أعلى درجة';
$string['lowgrade'] = 'أقل درجة';
$string['totallearners'] = 'إجمالي المتعلمين';
$string['totalmarks'] = 'إجمالي العلامات';
$string['marks'] = 'العلامات';
$string['enrolmentdate'] = 'تاريخ التسجيل';
$string['activitytype'] = 'نوع النشاط';
$string['totaltimespentoncourse'] = 'إجمالي الوقت المستغرق على المقرر (المقررات)';
$string['avgtimespentoncourse'] = 'متوسط الوقت المستغرق على المقرر (المقررات)';

// Breadcrumbs strings.


// AnalyticsPlus At Risk.
$string['analyticsplusatrisk'] = 'AnalyticsPlus – الطلاب المعرّضون للخطر';
$string['analyticsplusatriskheader'] = 'الطلاب المعرّضون للخطر';
$string['analyticsplusatriskexportheader'] = 'تصدير تقرير الطلاب المعرّضين للخطر';
$string['analyticsplusatriskexporthelp'] = 'يعرض الطلاب مع درجة الخطر وأسبابها حسب المقرر.';
$string['analyticsplusatriskview'] = 'عرض تقرير الطلاب المعرّضين للخطر';
$string['analyticsplusatriskeditadvance'] = 'إعدادات متقدمة لتقرير الطلاب المعرّضين للخطر';

$string['riskscore'] = 'درجة الخطر';
$string['riskband'] = 'مستوى الخطر';
$string['reasons'] = 'أسباب الخطر';
$string['details'] = 'التفاصيل';

$string['detail_inactive_days'] = 'عدم نشاط لمدة {$a} يوم';
$string['detail_completion'] = 'نسبة الإكمال {$a}%';
$string['detail_grade'] = 'الدرجة {$a}%';
$string['detail_active_7d'] = 'نشاط {$a} دقيقة (آخر 7 أيام)';

$string['riskbandhigh'] = 'مرتفع';
$string['riskbandmedium'] = 'متوسط';
$string['riskbandlow'] = 'منخفض';

$string['timewindow'] = 'الفترة الزمنية (بالأيام)';
$string['inactivedaysmin'] = 'عدد أيام عدم النشاط ≥';
// AnalyticsPlus Alerts.
$string['analyticsplusalerts'] = 'AnalyticsPlus – التنبيهات';
$string['analyticsplusalertsheader'] = 'التنبيهات';
$string['analyticsplusalertsexportheader'] = 'تصدير تقرير التنبيهات';
$string['analyticsplusalertsexporthelp'] = 'يعرض أحدث التنبيهات مع حالتها وأسبابها.';
$string['analyticsplusalertsview'] = 'عرض تقرير التنبيهات';
$string['analyticsplusalertseditadvance'] = 'إعدادات متقدمة لتقرير التنبيهات';

$string['alerttime'] = 'الوقت';
$string['alertrule'] = 'قاعدة التنبيه';
$string['alerttype'] = 'نوع التنبيه';
$string['alertstatus'] = 'حالة التنبيه';
$string['alertseverity'] = 'درجة الخطورة';

$string['alertstatusnew'] = 'جديد';
$string['alertstatusacknowledged'] = 'تم الاطلاع';
$string['alertstatusactioned'] = 'تم اتخاذ إجراء';
$string['alertstatusclosed'] = 'مغلق';

$string['allmycourses'] = 'جميع مقرراتي';

// AnalyticsPlus Time on Task.
$string['analyticsplustimeontask'] = 'AnalyticsPlus – الوقت على المهمة';
$string['analyticsplustimeontaskheader'] = 'الوقت على المهمة';
$string['analyticsplustimeontaskexportheader'] = 'تصدير تقرير الوقت على المهمة';
$string['analyticsplustimeontaskexporthelp'] = 'يعرض عدد ساعات النشاط والأحداث خلال آخر 7 أيام حسب المقرر.';
$string['analyticsplustimeontaskview'] = 'عرض تقرير الوقت على المهمة';
$string['analyticsplustimeontaskeditadvance'] = 'إعدادات متقدمة لتقرير الوقت على المهمة';

$string['activehours'] = 'ساعات النشاط';
$string['events'] = 'الأحداث';
