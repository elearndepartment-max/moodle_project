<?php
require_once(__DIR__ . '/../../config.php');

use local_analyticsplus\local\telegram_linker;

require_login();

global $USER, $PAGE, $OUTPUT;

$PAGE->set_context(context_user::instance($USER->id));
$PAGE->set_url('/local/analyticsplus/telegram_link.php');
$PAGE->set_title('ربط Telegram');
$PAGE->set_heading('ربط حساب Telegram');

echo $OUTPUT->header();

if (telegram_linker::is_user_linked($USER->id)) {
    redirect(new moodle_url('/my/'), 'تم ربط حسابك مسبقًا', 1);
}

$botuser = get_config('local_analyticsplus', 'telegram_bot_username');
$link = telegram_linker::get_or_create_link($USER->id);

$tgurl = "https://t.me/{$botuser}?start={$link->code}";
?>

<p>للاستمرار باستخدام المنصة يجب ربط حساب Telegram.</p>

<p>
    <a href="<?= $tgurl ?>" target="_blank" class="btn btn-primary">
        🔗 ربط Telegram
    </a>
</p>
<div id="tg-status" style="margin-top:20px;font-weight:bold;">
  ⏳ جاري التحقق من الربط...
</div>

<script>
(function() {
  const statusEl = document.getElementById('tg-status');
  const checkUrl = "<?= (new moodle_url('/local/analyticsplus/ajax/check_link.php'))->out(false) ?>";
  const redirectUrl = "<?= (new moodle_url('/my/'))->out(false) ?>";

  async function checkOnce() {
    try {
      const r = await fetch(checkUrl, {
        method: 'GET',
        credentials: 'same-origin', // مهم لضمان إرسال الكوكيز
        cache: 'no-store'
      });

      const text = await r.text();

      // جرّب تحويلها إلى JSON، ولو فشلت اعرض أول 200 حرف للتشخيص
      let data;
      try {
        data = JSON.parse(text);
      } catch (e) {
        statusEl.innerHTML = "⚠️ لم أستطع قراءة نتيجة التحقق (الاستجابة ليست JSON).";
        console.log("check_link raw response:", text.slice(0, 500));
        return;
      }

      if (data.linked) {
        statusEl.innerHTML = "✅ تم ربط حسابك بنجاح، سيتم تحويلك الآن...";
        setTimeout(() => { window.location.href = redirectUrl; }, 1200);
      }
    } catch (err) {
      statusEl.innerHTML = "⚠️ تعذر التحقق الآن. أعد المحاولة بعد لحظات.";
      console.log("check_link fetch error:", err);
    }
  }

  // تحقق كل ثانية
  setInterval(checkOnce, 1000);
  // تحقق فورًا مرة
  checkOnce();
})();
</script>
<?php
echo $OUTPUT->footer();
