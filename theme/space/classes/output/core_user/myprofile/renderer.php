<?php
namespace theme_space\output\core_user\myprofile;

defined('MOODLE_INTERNAL') || die;

use core_user\output\myprofile\category;
use core_user\output\myprofile\node;
use html_writer;

require_once($CFG->dirroot . '/user/lib.php');

class renderer extends \core_user\output\myprofile\renderer {

    /** @var bool */
    protected static $cssprinted = false;

    /** @var bool هل نحن داخل قسم تطبيق الجوال؟ */
    protected $inmobileapp = false;

    /** Normalize helper */
    protected function normalize_title(string $s): string {
        $s = html_entity_decode(strip_tags($s), ENT_QUOTES, 'UTF-8');
        $s = preg_replace('/\xC2\xA0/u', ' ', $s);
        $s = preg_replace('/\s+/u', ' ', $s);
        return trim($s);
    }

    public function render_category(category $category) {
        global $CFG;

        $return = '';

        // CSS مرة واحدة
        if (!self::$cssprinted) {
            self::$cssprinted = true;

            $return .= html_writer::tag('style', '
                .rui-myprofile-card-title{
                    display:flex;
                    align-items:center;
                    gap:.3rem;
                    font-size:1rem;
                    font-weight:700;
                    color:#988561;
                    padding-bottom:10px;
                    margin-bottom:12px;
                    border-bottom:2px solid #988561;
                }
                body.theme-dark .rui-myprofile-card-title{
                    color:#988561 !important;
                }
                .myprofile-cat-icon{
                    display:inline-flex;
                    align-items:center;
                    justify-content:center;
                    line-height:0;
                }
                body:not(.theme-dark) .myprofile-cat-icon{
                    color:#988561;
                }
                .myprofile-cat-icon svg{
                    width:22px;
                    height:22px;
                    stroke: #988561;
                    fill: none;
                    stroke-width:1.6;
                }

                /* ===== Mobile app: الشكل مثل الصورة تماماً ===== */
                .myprofile-mobileapp ul{ list-style:none; padding:0; margin:0; }

                .myprofile-mobileapp .mobileapp-banner{
                    background:#fff;
                    border-radius:10px;
                    padding:18px 22px;
                    display:flex;
                    flex-direction:row-reverse; /* QR يمين */
                    align-items:center;
                    justify-content:space-between;
                    gap:18px;
                    line-height:1.8;
                    color: #000000;
                }
                body:not(.theme-dark) .myprofile-mobileapp .mobileapp-banner{
                    box-shadow: 0 10px 30px rgba(0,0,0,.10);
                }
                .myprofile-mobileapp .mobileapp-text{
                    flex: 1 1 auto;
                    font-size:15px;
                }
                body:not(.theme-dark) .myprofile-mobileapp .mobileapp-text{
                    color:#3a3a3a;
                }
                .myprofile-mobileapp .mobileapp-qr{
                    flex: 0 0 auto;
                }
                .myprofile-mobileapp .mobileapp-qr img{
                    width:90px;
                    height:90px;
                    object-fit:contain;
                    border-radius:8px;
                    padding:8px;
                    background:#fff;
                    display:block;
                }
                body:not(.theme-dark) .myprofile-mobileapp .mobileapp-qr img{
                    border:1px solid rgba(0,0,0,.06);
                    background:#fff;
                }
                .myprofile-mobileapp .mobileapp-lastlogin{
                    margin-top:12px;
                    padding:0 6px;
                }
                .myprofile-mobileapp .mobileapp-lastlogin-title{
                    font-weight:800;
                    margin-bottom:6px;
                }
                body:not(.theme-dark) .myprofile-mobileapp .mobileapp-lastlogin-title{
                    color:#111;
                }
                .myprofile-mobileapp .mobileapp-lastlogin-body{
                    line-height:1.9;
                }
                body:not(.theme-dark) .myprofile-mobileapp .mobileapp-lastlogin-body{
                    color:#333;
                }
                .myprofile-mobileapp a[href*="admin/tool/mobile/logout.php"]{
                    font-weight:700;
                    text-decoration:none;
                }
                body:not(.theme-dark) .myprofile-mobileapp a[href*="admin/tool/mobile/logout.php"]{
                    color:#e53935 !important;
                }
                .myprofile-mobileapp a[href*="admin/tool/mobile/logout.php"]:hover{
                    text-decoration:underline;
                }
            ');
        }

        // section class + موبایل
        $classes = $category->classes;
        $sectionclass = 'node_category card d-inline-block w-100 mb-3';
        if (!empty($classes)) {
            $sectionclass .= ' ' . trim($classes);
        }

        $titlekey = $this->normalize_title($category->title);
        $ismobile = ($titlekey === 'تطبيق الجوال' || $titlekey === 'Mobile app' || $titlekey === 'Mobile');
        if ($ismobile) {
            $sectionclass .= ' myprofile-mobileapp';
        }

        $return .= html_writer::start_tag('section', ['class' => $sectionclass]);
        $return .= html_writer::start_tag('div', ['class' => 'card-body']);

        // SVG icons (كما عندك)
        $svgbase = $CFG->dirroot . '/theme/space/pix/img_porfile/';
        $iconmap = [
            'تفاصيل المستخدم'         => 'user.svg',
            'User details'            => 'user.svg',
            'الخصوصية والسياسات'      => 'shield.svg',
            'Privacy and policies'    => 'shield.svg',
            'Privacy'                 => 'shield.svg',
            'تفاصيل المقرر'           => 'course.svg',
            'Course details'          => 'course.svg',
            'متنوع'                   => 'grid.svg',
            'Miscellaneous'           => 'grid.svg',
            'Misc'                    => 'grid.svg',
            'التقارير'                => 'reports.svg',
            'Reports'                 => 'reports.svg',
            'نشاط تسجيل الدخول'        => 'history.svg',
            'Login activity'          => 'history.svg',
            'تطبيق الجوال'            => 'mobile.svg',
            'Mobile app'              => 'mobile.svg',
            'Mobile'                  => 'mobile.svg',
        ];

        $iconhtml = '';
        if (isset($iconmap[$titlekey])) {
            $iconpath = $svgbase . $iconmap[$titlekey];
            if (is_readable($iconpath)) {
                $svg = file_get_contents($iconpath);
                $svg = preg_replace('/<\?xml.*?\?>/i', '', $svg);
                $svg = preg_replace('/\s(fill|stroke)="[^"]*"/i', '', $svg);
                $iconhtml = html_writer::tag('span', $svg, [
                    'class' => 'myprofile-cat-icon',
                    'aria-hidden' => 'true'
                ]);
            }
        }

        $return .= html_writer::tag(
            'h5',
            $iconhtml . html_writer::span($category->title),
            ['class' => 'rui-myprofile-card-title']
        );

        $nodes = $category->nodes;
        if (empty($nodes)) {
            return '';
        }

        // ✅ فعل وضع الموبايل أثناء طباعة nodes
        $old = $this->inmobileapp;
        $this->inmobileapp = $ismobile;

        $return .= html_writer::start_tag('ul');
        foreach ($nodes as $n) {
            $return .= $this->render($n);
        }
        $return .= html_writer::end_tag('ul');

        $this->inmobileapp = $old;

        $return .= html_writer::end_tag('div');
        $return .= html_writer::end_tag('section');

        return $return;
    }

    /**
     * Override node rendering فقط داخل تطبيق الجوال
     */
    public function render_node(node $node) {
        // إذا لسنا داخل تطبيق الجوال → رجّع السلوك الافتراضي
        if (!$this->inmobileapp) {
            return parent::render_node($node);
        }

        $title = $this->normalize_title($node->title);
        $content = (string)$node->content;

        // 1) Node الـ QR: "الوصول إلى تطبيق الجوال عبر ترميز QR"
        if (mb_strpos($title, 'ترميز QR') !== false || mb_strpos(mb_strtolower($title, 'UTF-8'), 'qr') !== false) {

            // استخرج img (إن وجد)
            $img = '';
            if (preg_match('~<img[^>]+>~i', $content, $m)) {
                $img = $m[0];
                $content = preg_replace('~<div>.*?</div>~is', '', $content, 1); // احذف div الصورة من النص
                $content = trim($content);
            }

            $banner = html_writer::tag('div',
                html_writer::tag('div', $content, ['class' => 'mobileapp-text']) .
                html_writer::tag('div', $img, ['class' => 'mobileapp-qr']),
                ['class' => 'mobileapp-banner']
            );

            return html_writer::tag('li', $banner, ['class' => 'contentnode mobileapp-node-qr']);
        }

        // 2) Node "آخر دخول للموقع" + تسجيل الخروج
        if ($title === 'آخر دخول للموقع' || mb_strpos($title, 'آخر دخول') !== false) {
            $box = html_writer::tag('div',
                html_writer::tag('div', $node->title, ['class' => 'mobileapp-lastlogin-title']) .
                html_writer::tag('div', $content, ['class' => 'mobileapp-lastlogin-body']),
                ['class' => 'mobileapp-lastlogin']
            );

            return html_writer::tag('li', $box, ['class' => 'contentnode mobileapp-node-lastlogin']);
        }

        // باقي العناصر داخل تطبيق الجوال (إن وجدت) نعرضها بشكل افتراضي
        return parent::render_node($node);
    }
}
