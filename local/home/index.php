<?php
require_once(__DIR__ . '/../../config.php');
require_login();

$PAGE->set_url('/local/home/index.php');
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('base');
$PAGE->set_title('الصفحة الرئيسية');

echo $OUTPUT->header();
?>
<style>
.statistics *, .banner *, .goals-container * {
    box-sizing: border-box;
}

.wrapper-header,
.rui-breadcrumbs.wrapper-page.d-print-none {
    display: none;
}

/*======================= Start Banner====================================*/
.banner {
    position: relative;
    background-color: #054239;
    background-image: url(https://md.knf.ngo/local/home/images/banner.png);
    background-size: cover;
    background-position: center;
    background-blend-mode: multiply;
    height: 800px;
    display: flex;
    align-items: center;
    justify-content: flex-start;
    color: #fff;
    padding: 0 100px;
    margin: 0 auto; /* توسيط البنر */
}
.banner div { max-width: 700px; }
.banner h1 { font-size: 2.6rem; font-weight: 800; color: #ffffff; }
.banner p { color: #EDEBE0; }
.banner button {
    background-color: #6C5B39;
    color: #ffffff;
    border: none;
    padding: 14px 36px;
    border-radius: 4px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}
.banner button:hover { background-color: #8a734b; transform: scale(1.05); }
.banner button i { margin-right: 10px; }
/* تجاوب البانر */
@media (max-width: 768px) {
    .banner { height: 600px; padding: 0 30px; text-align: center; justify-content: center; }
    .banner div { max-width: 100%; }
    .banner h1 { font-size: 2rem; }
    .banner p { font-size: 1rem; }
}
/*=======================End Banner=======================================*/





/*============================ Start Statistics ============================*/ 
.statistics {
    background-image: url(https://md.knf.ngo/local/home/images/banner.png);
    position: relative;
    background-color: #f1f1f6;
    background-size: cover;
    background-position: center;
    background-blend-mode: overlay;
    direction: rtl;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 50px;
    padding: 0 100px 150px 100px;
    text-align: center;
    position: relative;
    max-width: 1200px; /* عرض محدود */
    margin: 50px auto 0 auto; /* توسيط القسم */
}
/* الكاردات */
.statistics div {
    background-color: #4A151E;
    border-radius: 6px;
    padding: 2rem;
    position: relative;
    opacity: 0;
    transform: translateY(-80px);
    animation: dropIn 0.8s forwards;
}

/* الحبل */
.statistics div::before {
    content: "";
    position: absolute;
    top: -3.2rem; /* بدل -50px */
    left: 50%;
    transform: translateX(-50%);
    width: 0.4rem; /* بدل 5px */
    height: 3rem; /* بدل 50px */
    background-color: #ccc;
    border-radius: 10px;
}

/* الدائرة */
.statistics div::after {
    content: "";
    position: absolute;
    bottom: 100%; /* تكون الدائرة تماماً فوق الكرت */
    left: 50%;
    transform: translate(-50%, 50%);
    width: 2rem; /* بدل 40px */
    height: 2rem;
    background-color: #ccc;
    border-radius: 50%;
}

/* التجاوُب */
@media (max-width: 768px) {
    .statistics div {
        padding: 1.5rem;
    }
    .statistics div::before {
        top: -3rem;
        height: 3rem;
    }
    .statistics div::after {
        width: 2.2rem;
        height: 2.2rem;
    }
}


/* تأخير ظهور كل كارد */
.statistics div:nth-child(1) { animation-delay: 0.2s; }
.statistics div:nth-child(2) { animation-delay: 0.4s; }
.statistics div:nth-child(3) { animation-delay: 0.6s; }
.statistics div:nth-child(4) { animation-delay: 0.8s; }
/* حركة النزول التدريجي */
@keyframes dropIn {
    0% { opacity: 0; transform: translateY(-80px); }
    100% { opacity: 1; transform: translateY(0); }
}
/* نصوص الكارد */
.statistics h1 { font-size: 3rem; margin-bottom: 10px; color: #EDEBE0; font-weight: 800; }
.statistics p { font-size: 1.2rem; color: #dcdcdc; font-weight: 600; }
/* تجاوب الإحصائيات */
@media (max-width: 992px) { .statistics { grid-template-columns: repeat(2, 1fr); padding: 0 40px 60px 40px; } }
@media (max-width: 576px) { .statistics { grid-template-columns: 1fr; padding: 0 20px 40px 20px; } }

/*============================ End Statistics ============================*/ 






/*============================ Start Goals ============================*/ 

.goals-section {
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 60px 20px;
}
.goals-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    align-items: center;
    max-width: 1100px;
    width: 100%;
    margin: 0 auto;
    padding: 0 20px;
    gap: 50px;
}
/* --- عمود الصورة --- */
.image-column {
    flex: 1;
    min-width: 300px;
    position: relative;
}
.image-column img {
    width: 100%;
    height: auto;
    border-radius: 8px;
    display: block;
    object-fit: cover;
    max-height: 600px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}
/* --- عمود المحتوى --- */
.content-column {
    flex: 1;
    min-width: 300px;
}
.eyebrow {
    font-size: 14px;
    color: #000000;
    font-weight: 500;
    margin-bottom: 10px;
    border-bottom: 3px solid #B9A87B;
    padding: 0;
}
.content-column h2 {
    font-size: 32px;
    font-weight: 700;
    color: #222;
    margin-bottom: 30px;
    line-height: 1.4;
}
/* --- الأكورديون --- */
.accordion {
    display: flex;
    flex-direction: column;
    gap: 15px;
}
.accordion-item {
    border-radius: 12px;
    border: 1px solid #e0e0e0;
    overflow: hidden;
    transition: all 0.3s ease;
}
.accordion-header {
    display: flex;
    align-items: center;
    padding: 15px 20px;
    cursor: pointer;
    background-color: #fff;
    font-size: 18px;
    font-weight: 500;
    color: #333;
    gap: 10px;
}
.icon-container {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    border-radius: 2px;
    font-weight: 700;
    font-size: 20px;
    background-color: #EDEBE0;
    color: #B9A779;
    transition: all 0.3s ease;
}
.plus-minus-icon::before {
    content: '+';
    font-size: 24px;
}
.accordion-item[open] > .accordion-header .plus-minus-icon::before {
    content: '−';
    font-size: 24px;
}
.accordion-item[open] > .accordion-header {
    font-weight: 700;
    color: #EDEBE0;
    background-color: #4A151E;
}
.accordion-item[open] > .accordion-header .icon-container {
    background-color: #ffffff;
    color: #B9A779;
}
.accordion-content {
    padding: 20px;
    font-size: 15px;
    color: #666;
    background-color: #fafafa;
    transition: max-height 0.3s ease;
}
/* --- تجاوب --- */
@media (max-width: 992px) {
    .goals-container { flex-direction: column; gap: 40px; }
    .content-column h2 { font-size: 28px; }
}
@media (max-width: 768px) {
    .goals-container { flex-direction: column; gap: 30px; align-items: flex-start; }
    .image-column img { max-height: 400px; }
}
@media (max-width: 576px) {
    .content-column h2 { font-size: 24px; }
    .accordion-header { font-size: 16px; padding: 12px 15px; }
    .accordion-content { font-size: 14px; padding: 15px; }
}

/*============================ End Goals ============================*/ 






.offers-section {
    position: relative;
    background-color: #f1f1f6;
    background-image: url(https://md.knf.ngo/local/home/images/banner.png);
    background-size: cover;
    background-position: center;
    background-blend-mode: overlay;
    padding: 100px 20px; /* هذا البادينغ كافٍ تماماً */
    direction: rtl;
}

.offers-container {
  max-width: 1200px;
  margin: 0 auto;
}

.offers-header {
  text-align: right;
  margin-bottom: 60px;
}

.offers-header h2 {
  font-size: 2rem;
  color: #222;
  margin-bottom: 10px;
}

.offers-header p {
  font-size: 1.1rem;
  color: #000000;
  max-width: 600px;
}

.offers-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 30px 40px;
}
.offer-card {
  display: flex;
  align-items: flex-start;
  background-color: #fff;
  border-right: 4px solid #054239;
  border-radius: 10px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.05);
  padding: 25px 30px;
  transition: all 0.4s ease;
  position: relative;
  overflow: hidden;
}

/* عند تمرير الماوس */
.offer-card:hover {
  background-color: #428177; /* اللون الذي اخترته */
  transform: translateY(-8px) scale(1.02);
  box-shadow: 0 12px 25px rgba(66, 129, 119, 0.3);
  border-right-color: #6C5B39;
}

/* لتغيير النصوص إلى الأبيض عند hover */
.offer-card:hover h3,
.offer-card:hover p,
.offer-card:hover span,
.offer-card:hover i {
  color: #fff !important;
  transition: color 0.3s ease;
}

/* حركة متدرجة خفيفة للخلفية */
.offer-card {
  background-image: linear-gradient(135deg, #ffffff, #f7f7f7);
  transition: all 0.4s ease-in-out;
}
.offer-card:hover {
  background-image: linear-gradient(135deg, #428177, #376b66);
}


.offer-card > * {
  position: relative;
  z-index: 1;
}


.offer-card .icon {
  color: #054239;
  font-size: 28px;
  margin-left: 15px;
  margin-top: 4px;
}

.offer-card .text h3 {
  font-size: 1.2rem;
  color: #222;
  margin-bottom: 8px;
  font-weight: 700;
}

.offer-card .text p {
  font-size: 1rem;
  color: #666;
  line-height: 1.6;
}












/*============================ Start Alt Stages Section ============================*/
.alt-stages-section {
    position: relative;
    background-color: #f1f1f6db;
    background-image: url(https://md.knf.ngo/local/home/images/banner.png);
    background-size: cover;
    background-position: center;
    background-blend-mode: screen;
    padding: 100px 20px;
    direction: rtl;
}

.alt-stages-container {
  display: grid;
  /* تقسيم الشاشة: 45% للمحتوى و 55% للصور */
  grid-template-columns: 0.9fr 1.1fr; 
  gap: 50px;
  max-width: 1300px;
  margin: 0 auto;
  align-items: stretch; /* لجعل العمودين بنفس الارتفاع */
  min-height: 500px; /* ارتفاع أدنى للقسم */
}

/* --- العمود الأيمن (المحتوى) --- */
.alt-stages-content {
  display: flex;
  flex-direction: column;
  justify-content: center; /* توسيط المحتوى عمودياً */
}

/* إعادة استخدام تنسيق "الحاجب" مع الخط العلوي */
.alt-stages-content .eyebrow {
  font-size: 14px;
  color: #555;
  font-weight: 600;
  margin-bottom: 10px;
  display: inline-block;
  position: relative;
  padding-top: 10px;
  width : fit-content;
}

.alt-stages-content h2 {
  font-size: 2.2rem;
  font-weight: 700;
  color: #222;
  margin-bottom: 20px;
  line-height: 1.5;
}

.alt-stages-content p {
  font-size: 1.1rem;
  color: #555;
  line-height: 1.7;
  margin-bottom: 30px;
}

/* تنسيق القائمة النقطية */
.alt-stages-content ul {
  list-style: none;
  padding-right: 0;
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.alt-stages-content li {
  font-size: 1rem;
  color: #333;
  font-weight: 500;
  position: relative;
  padding-right: 30px; /* مساحة للنقطة المخصصة */
}

.alt-stages-content li::before {
  content: '•'; /* النقطة المخصصة */
  position: absolute;
  right: 0;
  top: -2px;
  color: #6C5B39; /* لون النقطة */
  font-size: 1.5rem;
}

/* --- العمود الأيسر (المراحل البصرية) --- */
.alt-stages-visuals {
  display: flex;
  border-radius: 12px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.07);
  overflow: hidden; /* ضروري لقص الزوايا الدائرية */
}

.stage-card {
  flex: 1;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 30px 20px;
  border-left: 1px solid rgba(255, 255, 255, 0.4); 
  text-align: center;
  
  /* 1. اللون الأساسي */
  background-color: #E6E5E3; 
  
  /* 2. ضروري جداً لعمل ::after */
  position: relative; 
  overflow: hidden; /* يضمن عدم خروج الصورة الشفافة */
}
.stage-card::after {
  content: ""; /* ضروري دائماً */
  /* 3. اجعل هذه الطبقة تملأ الكارد بالكامل */
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-image: url(https://md.knf.ngo/local/home/images/m.jpg);
  background-position: center;
  background-repeat: no-repeat;
  opacity: 1; 
  
  z-index: 1; 
}
.stage-card h3 {
  font-size: 1rem;
  font-weight: 700;
  color: #8F4A53; 
  position: relative;
  z-index: 2;
  background-color: rgba(255, 255, 255, 0.85); 
  box-shadow: 0 2px 5px rgba(0,0,0,0.1); 
  text-align: center; /* للتأكيد على التوسيط */
  clip-path: polygon(100% 0%, 90% 50%, 100% 100%, 10% 100%, 0% 50%, 10% 0%);
  padding: 10px 15%; 
  white-space: nowrap; 
}

/* --- تجاوب القسم --- */
@media (max-width: 992px) {
  .alt-stages-container {
    grid-template-columns: 1fr; /* صف واحد */
    gap: 40px;
  }
  
  .alt-stages-content {
    order: 1; /* المحتوى أولاً */
  }
  
  .alt-stages-visuals {
    order: 2; /* المراحل ثانياً */
    flex-wrap: wrap; /* للسماح للكاردات بالنزول لسطر جديد */
  }
  
  .stage-card {
    flex-basis: 50%; /* 2 كارد في كل سطر */
    min-height: 200px;
    border: 1px solid rgba(255, 255, 255, 0.4); /* إظهار الحدود على التابلت */
  }
}

@media (max-width: 576px) {
  .stage-card {
    flex-basis: 100%; /* كارد واحد في كل سطر */
    min-height: 150px;
  }
  
  .alt-stages-content h2 {
    font-size: 1.8rem;
  }
}
/*============================ End Alt Stages Section ============================*/








/*============================ Start Why Us Section ============================*/
.why-us-section {
  /* استخدام نفس لون خلفية قسم الأهداف للاتساق */
  background-color: #EDEBE0; 
  padding: 80px 40px;
  direction: rtl;
  font-family: "Cairo", sans-serif;
}

.why-us-container {
  display: grid;
  grid-template-columns: 1fr 1.2fr; /* العمود الأيمن أصغر قليلاً */
  gap: 60px;
  max-width: 1200px;
  margin: 0 auto;
  align-items: center;
}

/* --- العمود الأيمن (لماذا نحن؟) --- */
.why-column h2{
  font-size: 2.2rem;
  font-weight: 700;
  color: #222; /* --text-dark */
  margin-bottom: 30px;
}

/* تنسيق "الحاجب" (eyebrow) مع الخط العلوي */
.why-us-section .eyebrow {
  font-size: 14px;
  color: #000000;
  font-weight: 600;
  margin-bottom: 10px;
  display: inline-block;
  position: relative;
  padding-top: 10px;
}

/* قائمة المزايا */
.benefits-list {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.benefit-item {
    padding: 15px 20px;
    border-radius: 8px;
    font-size: 1rem;
    color: #002623;
    font-weight: 500;
    border-right: 2px solid #002623;
}
/* الألوان بالتناوب كما في التصميم */
.benefit-item.style-1 { background-color: #B9A779; }
.benefit-item.style-2 { background-color: #EAE8E1; } /* نفس لون الأكورديون */


/* --- العمود الأيسر (الاقتباس) --- */
.quote-column {
  display: flex;
  flex-direction: column;
  align-items: flex-start; /* لمحاذاة الزر يساراً */
}

.quote-column blockquote {
  font-size: 2rem;
  color: #054239; /* --brand-primary */
  font-weight: 700;
  line-height: 1.6;
  position: relative;
  padding: 0 0 20px 0px; /* مساحة لعلامات التنصيص */
  margin: 20px 0;
  border: none;
}


/* زر "ابدأ رحلتك" */
.quote-column .cta-button {
  background-color: #6C5B39; /* --brand-secondary */
  color: #ffffff;
  border: none;
  padding: 14px 36px;
  border-radius: 4px;
  font-size: 1.1rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  margin-top: 30px;
}

.quote-column .cta-button:hover {
  background-color: #8a734b;
  transform: scale(1.05);
}

.quote-column .cta-button i {
  margin-right: 10px; /* نفس تنسيق زر البانر */
}


/* --- تجاوب القسم --- */
@media (max-width: 992px) {
  .why-us-container {
    grid-template-columns: 1fr;
    gap: 50px;
  }
  .quote-column blockquote {
    font-size: 1.8rem;
  }
}

@media (max-width: 576px) {
  .why-us-section {
    padding: 60px 20px;
  }
  .why-column h2 {
    font-size: 1.8rem;
  }
  .quote-column blockquote {
    font-size: 1.5rem;
    padding: 0 30px;
  }
}





/*============================ Start Specializations Section ============================*/
.spec-section {
    position: relative;
    background-color: #f1f1f6;
    background-image: url(https://md.knf.ngo/local/home/images/banner3.png);
    background-size: cover;
    background-position: center;
    background-blend-mode: overlay;
    height: 800px;
    padding: 100px 20px;
    direction: rtl;
}

.spec-header {
  text-align: start;
  max-width: 1200px;
  margin: 0 auto 60px auto;
}

/* إعادة استخدام تنسيق "الحاجب" مع خط علوي */
.spec-header .eyebrow {
  font-size: 14px;
  color: #555;
  font-weight: 600;
  margin-bottom: 10px;
  display: inline-block;
  position: relative;
  padding-top: 10px;
}


.spec-header h2 {
  font-size: 2.2rem;
  font-weight: 700;
  color: #222; /* --text-dark */
  line-height: 1.5;
}

/* الشبكة التي تحتوي العناصر */
.spec-grid {
  display: flex;
  flex-wrap: wrap; /* للسماح بنزول العناصر لسطر جديد */
  justify-content: start; /* لتوسيط العناصر */
  gap: 40px 60px; /* 40px مسافة عمودية، 60px أفقية */
  max-width: 1100px;
  margin: 0 auto;
}

/* كل عنصر في الشبكة */
.spec-item {
  flex-basis: 280px; 
  max-width: 280px;
  text-align: center;
  padding: 20px;
  background: #FFFFFF;
  padding: 20px 40px;
}

.spec-item .icon {
  font-size: 2.5rem; /* حجم الأيقونة الملونة */
  margin-bottom: 15px;
  transition: transform 0.3s ease;
}

.spec-item h3 {
  font-size: 1.2rem;
  font-weight: 600;
  color: #333;
  transition: color 0.3s ease;
}

/* تأثير بسيط عند التمرير */
.spec-item:hover .icon {
  transform: scale(1.1);
}
.spec-item:hover h3 {
  color: #054239; /* --brand-primary */
}

/* تخصيص ألوان الأيقونات كما في التصميم */
.spec-item .icon.color-1 { color: #8F4A53; } /* الاتصالات (تقريبي) */
.spec-item .icon.color-2 { color: #6C5B39; } /* الأمن (تقريبي) */
.spec-item .icon.color-3 { color: #2E856E; } /* المهارات (تقريبي) */
.spec-item .icon.color-4 { color: #054239; } /* القيادة (تقريبي) */
.spec-item .icon.color-5 { color: #A48A5C; } /* تحليل (تقريبي) */


/* تجاوب القسم */
@media (max-width: 992px) {
  .spec-item {
    flex-basis: 220px; /* أصغر قليلاً على التابلت */
  }
}

@media (max-width: 768px) {
  .spec-grid {
     gap: 30px 20px;
  }
  .spec-item {
    flex-basis: 200px;
  }
  .spec-header h2 {
    font-size: 1.8rem;
  }
}

@media (max-width: 576px) {
  .spec-item {
     flex-basis: 130px; /* ليصبحوا عنصرين في كل سطر على الموبايل */
     padding: 10px;
  }
  .spec-item .icon {
    font-size: 2rem;
  }
  .spec-item h3 {
    font-size: 1rem;
  }
}
/*============================ End Specializations Section ============================*/






/*============================ Start Scroll Animations ============================*/
/* هذه الكلاسات نستخدمها كـ "أدوات" لتطبيقها على أي عنصر نريده
*/

/* --- 1. حالة "قبل" ظهور العنصر (مخفي) --- */

/* كلاس عام للحركة "ظهور للأعلى" */
.js-animate-on-scroll {
  opacity: 0;
  transform: translateY(30px);
  transition: opacity 0.6s ease-out, transform 0.6s ease-out;
}

/* كلاس للحركة "دخول من اليسار" */
.js-slide-in-left {
  opacity: 0;
  transform: translateX(-50px);
  transition: opacity 0.6s ease-out, transform 0.6s ease-out;
}

/* كلاس للحركة "دخول من اليمين" */
.js-slide-in-right {
  opacity: 0;
  transform: translateX(50px);
  transition: opacity 0.6s ease-out, transform 0.6s ease-out;
}
/* كلاس للحركة "دخول من الأعلى" */
.js-slide-in-top {
  opacity: 0;
  transform: translateY(-50px);
  transition: opacity 0.6s ease-out, transform 0.6s ease-out;
}

/* --- 2. حالة "بعد" ظهور العنصر (مرئي) --- */
/* عندما يظهر العنصر على الشاشة، الجافاسكريبت سيضيف كلاس .is-visible
*/
.js-animate-on-scroll.is-visible,
.js-slide-in-left.is-visible,
.js-slide-in-right.is-visible,
.js-slide-in-top.is-visible {
  opacity: 1;
  transform: translateY(0) translateX(0);
}


/* --- 3. تأثير "متتابع" (Stagger) للعناصر داخل شبكة --- */
/* نضع هذا الكلاس على العنصر الأب (Grid) */
.js-stagger-children > * {
  /* كل العناصر الأبناء تكون مخفية في البداية */
  opacity: 0;
  transform: translateY(30px);
  transition: opacity 0.5s ease, transform 0.5s ease;
}

/* عندما يظهر الأب، تظهر العناصر الأبناء بتأخير متتابع */
.js-stagger-children.is-visible > *:nth-child(1) { transition-delay: 0.1s; }
.js-stagger-children.is-visible > *:nth-child(2) { transition-delay: 0.2s; }
.js-stagger-children.is-visible > *:nth-child(3) { transition-delay: 0.3s; }
.js-stagger-children.is-visible > *:nth-child(4) { transition-delay: 0.4s; }
.js-stagger-children.is-visible > *:nth-child(5) { transition-delay: 0.5s; } /* لقسم التخصصات */

/* عند ظهور الأب، اجعل الأبناء مرئيين */
.js-stagger-children.is-visible > * {
  opacity: 1;
  transform: translateY(0);
}

/*============================ End Scroll Animations ============================*/
</style>

<div class="banner">
    <div class = "js-stagger-children">
        <h1>مرحباً بك في منصة التدريب والتطوير لهيئة الاتصالات</h1>
        <p>منصة معرفية متكاملة تهدف إلى تطوير قدرات الكوادر في مجالات الاتصالات، التقنية، والقيادة.</p>
        <p>نسعى لرفع الكفاءة عبر برامج تدريبية متقدمة، مبنية على تحليل الجدارات والفجوات الموجودة.</p>
        <button>ابدأ رحلتك التدريبية <i class="fa fa-arrow-left"></i></button>
    </div>
</div>

<div class="statistics">
    <div>
        <h1>500+</h1>
        <p>عدد الشهادات الممنوحة</p>
    </div>
    <div>
        <h1>320</h1>
        <p>عدد الدورات المنفذة</p>
    </div>
    <div>
        <h1>1500+</h1>
        <p>عدد المتدربين</p>
    </div>
    <div>
        <h1>45</h1>
        <p>عدد البرامج التخصصية</p>
    </div>
</div>
<!-- Goals Section -->
<div class="goals-section">
    <div class="goals-container">
        <div class="content-column js-slide-in-right">
            <span class="eyebrow">أهداف المنصة</span>
            <h2>غايتنا تطوير قدراتك، لتكون جزءًا من التحول الرقمي في الوزارة</h2>

            <div class="accordion">
                <details class="accordion-item" open>
                    <summary class="accordion-header">
                        <span class="icon-container plus-minus-icon"></span>
                        <span>رفع الكفاءة المعرفية</span>
                    </summary>
                    <div class="accordion-content">
                        <p>من خلال محتوى تدريبي متخصص في مجالات الاتصالات التقنية والتحول الرقمي.</p>
                    </div>
                </details>
                
                <details class="accordion-item">
                    <summary class="accordion-header">
                        <span class="icon-container plus-minus-icon"></span>
                        <span>تنمية المهارات العملية</span>
                    </summary>
                    <div class="accordion-content">
                        <p>محتوى هذا القسم سيظهر عند الضغط.</p>
                    </div>
                </details>

                <details class="accordion-item">
                    <summary class="accordion-header">
                        <span class="icon-container plus-minus-icon"></span>
                        <span>تعزيز السلوكيات المهنية والعسكرية</span>
                    </summary>
                    <div class="accordion-content">
                        <p>محتوى هذا القسم سيظهر عند الضغط.</p>
                    </div>
                </details>

                <details class="accordion-item">
                    <summary class="accordion-header">
                        <span class="icon-container plus-minus-icon"></span>
                        <span>تخصيص التعلم بالذكاء الاصطناعي</span>
                    </summary>
                    <div class="accordion-content">
                        <p>محتوى هذا القسم سيظهر عند الضغط.</p>
                    </div>
                </details>
            </div>
        </div>
 
        <div class="image-column js-slide-in-left">
            <img src="https://md.knf.ngo/local/home/images/goal.jpg" alt="صورة ميداليات تمثل الإنجاز والتطوير">
        </div>
    </div>
</div>

<section class="offers-section">
  <div class="offers-container">
    <!-- العنوان -->
    <div class="offers-header js-animate-on-scroll">
      <h2>ماذا تقدم المنصة لك؟</h2>
      <p>توفر المنصة بيئة تدريبية رقمية متكاملة تساعدك على تطوير قدراتك العلمية والعملية في مجالات الاتصالات، التقنية، والقيادة.</p>
    </div>

    <!-- الكروت -->
    <div class="offers-grid js-stagger-children">
      <!-- الكروت السابقة -->
      <div class="offer-card">
        <div class="icon"><i class="fa fa-chalkboard-teacher"></i></div>
        <div class="text">
          <h3>كورسات تدريبية متخصصة</h3>
          <p>دورات احترافية مصممة بعناية لتلبية احتياجات المتدربين في مجالات التقنية والاتصالات، هدفها تطوير مهاراتك وتعزيز قدراتك.</p>
        </div>
      </div>
    
      <div class="offer-card">
        <div class="icon"><i class="fa fa-user-check"></i></div>
        <div class="text">
          <h3>تقييم ذاتي وتغذية راجعة من المشرفين</h3>
          <p>يمكنك قياس تقدمك بشكل مستمر، والحصول على ملاحظات من المشرفين لمساعدتك في تحسين أدائك.</p>
        </div>
      </div>
    
      <div class="offer-card">
        <div class="icon"><i class="fa fa-route"></i></div>
        <div class="text">
          <h3>مسارات تعلم موجهة (Pathways)</h3>
          <p>مسارات تعليمية متدرجة تبدأ من الأساسيات وصولًا إلى الاحتراف، تساعدك على تحقيق أهدافك بخطوات منظمة.</p>
        </div>
      </div>
    
      <div class="offer-card">
        <div class="icon"><i class="fa fa-medal"></i></div>
        <div class="text">
          <h3>نظام شارات وجدارات (Badges & Competencies)</h3>
          <p>احصل على شارات وجوائز عند تحقيقك مهارات جديدة وإثبات كفاءتك في المجالات المختلفة.</p>
        </div>
      </div>
    
      <!-- الكروت الجديدة -->
      <div class="offer-card">
        <div class="icon"><i class="fa fa-lightbulb"></i></div>
        <div class="text">
          <h3>ورش عمل تطبيقية</h3>
          <p>ورش عمل عملية تساعدك على تطبيق المهارات المكتسبة وتعزز خبرتك العملية في بيئة تعلم تفاعلية.</p>
        </div>
      </div>
    
      <div class="offer-card">
        <div class="icon"><i class="fa fa-certificate"></i></div>
        <div class="text">
          <h3>شهادات معتمدة</h3>
          <p>الحصول على شهادات رسمية عند إتمام الدورات والبرامج التدريبية، تعزز من قيمتك المهنية وفرصك الوظيفية.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="alt-stages-section">
  <div class="alt-stages-container">
    
    <div class="alt-stages-content js-slide-in-right">
      <span class="eyebrow">المسار التدريبي</span>
      <h2>أربع مراحل متكاملة لتطوير قدراتك المهنية</h2>
      <p>تقدم المنصة مساراً تدريبياً متكاملاً يتضمن أربع مراحل رئيسية:</p>
      <ul>
        <li>التسجيل في البرامج المناسبة.</li>
        <li>التعلم من محتوى متخصص.</li>
        <li>التطبيق العملي للمهارات المكتسبة.</li>
        <li>الإنجاز والحصول على شهادة معتمدة تؤهلك للمساهمة في التحول الرقمي.</li>
      </ul>
    </div>

    <div class="alt-stages-visuals js-slide-in-left">
      <div class="stage-card">
        <h3>التسجيل</h3>
      </div>
            <div class="stage-card">
        <h3>التعلم</h3>
      </div>
            <div class="stage-card">
        <h3>التطبيق</h3>
      </div>
      <div class="stage-card">
        <h3>الإنجاز</h3>
      </div>
    </div>

  </div>
</section>

<section class="why-us-section">
  <div class="why-us-container">
    <div class="why-column js-slide-in-right">
      <span class="eyebrow">لماذا نحن</span>
      <h2>لماذا هذه المنصة مهمة لك؟</h2>
      <div class="benefits-list">
        <p class="benefit-item style-1">تتيح لك التعلم في أي وقت ومن أي مكان.</p>
        <p class="benefit-item style-2">تدمج بين التدريب النظري والتطبيقي.</p>
        <p class="benefit-item style-1">تساعدك على تطوير قدراتك لمواكبة التحول الرقمي في الوزارة.</p>
        <p class="benefit-item style-2">تمنحك رؤية واضحة لمسارك المهني والتدريبي.</p>
      </div>
    </div>

    <div class="quote-column js-slide-in-left">
      <span class="eyebrow">معلومات عنا</span>
      <blockquote>
        “المنصة تدعم استراتيجية الوزارة في بناء قدرات بشرية مؤهلة، وتعزز مبادئ الانضباط، المسؤولية، والكفاءة في بيئة عمل رقمية متكاملة.“
      </blockquote>
      <button class="cta-button" onclick="location.href='#'">
        ابدأ رحلتك التدريبية <i class="fa fa-arrow-left"></i>
      </button>
    </div>
  </div>
</section>


<section class="spec-section">
  <div class="spec-header js-animate-on-scroll">
    <span class="eyebrow">التخصصات التدريبية</span>
    <h2>برامج متكاملة تغطي المهارات الأساسية للتحول الرقمي</h2>
  </div>
  <div class="spec-grid js-stagger-children">
    <div class="spec-item">
      <div class="icon color-3"><i class="fa fa-user-shield"></i></div> 
      <h3>المهارات الشخصية</h3>
    </div>

    <div class="spec-item">
      <div class="icon color-2"><i class="fa fa-shield-alt"></i></div>
      <h3>الأمن السيبراني</h3>
    </div>

    <div class="spec-item">
      <div class="icon color-1"><i class="fa fa-wifi"></i></div>
      <h3>الاتصالات الرقمية</h3>
    </div>

    <div class="spec-item">
      <div class="icon color-5"><i class="fa fa-chart-pie"></i></div>
      <h3>تحليل البيانات</h3>
    </div>

    <div class="spec-item">
      <div class="icon color-4"><i class="fa fa-briefcase"></i></div>
      <h3>القيادة والإدارة</h3>
    </div>

  </div>
</section>
<script>
document.addEventListener('DOMContentLoaded', () => {
  // 1. اختر كل العناصر التي أضفنا لها كلاسات الحركة
  const elementsToAnimate = document.querySelectorAll(
    '.js-animate-on-scroll, .js-slide-in-left, .js-slide-in-right, .js-stagger-children'
  );

  // 2. التأكد أن المتصفح يدعم IntersectionObserver
  if ('IntersectionObserver' in window) {
    
    // 3. إنشاء "المراقب"
    const observer = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        // 4. عندما يدخل العنصر إلى الشاشة
        if (entry.isIntersecting) {
          // 5. أضف كلاس .is-visible لتشغيل الحركة
          entry.target.classList.add('is-visible');
          // 6. أوقف المراقبة عن هذا العنصر (لتشغيل الحركة مرة واحدة فقط)
          observer.unobserve(entry.target);
        }
      });
    }, {
      threshold: 0.1 // ابدأ الحركة عندما يظهر 10% من العنصر
    });

    // 7. اطلب من "المراقب" أن يراقب كل عنصر من عناصرنا
    elementsToAnimate.forEach(el => {
      observer.observe(el);
    });

  } else {
    // 8. للمتصفحات القديمة جداً: أظهر كل العناصر مباشرة بدون حركة
    elementsToAnimate.forEach(el => {
      el.classList.add('is-visible');
    });
  }
});
</script>
<?php

echo $OUTPUT->footer();
?>
