<style>
/* ===== Table Title ===== */
.glossary-table-title{
    margin: 0 0 12px 0;
    text-align: center;
}
.glossary-table-title h2{
    margin: 0;
    font-size: 20px;
    font-weight: 900;
    color: rgba(0,0,0,.85);
}

/* ====== Professional Glossary Table ====== */
.glossary-grid{
    background: #fff;
    border: 1px solid rgba(0,0,0,.08);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(0,0,0,.05);
}

/* Header */
.glossary-grid-head{
    display: grid;
    grid-template-columns: 24% 36% 30% 10%;
    padding: 14px 16px;
    background: rgba(0,0,0,.02);
    border-bottom: 1px solid rgba(0,0,0,.08);
    font-weight: 800;
    font-size: 14px;
    direction: rtl;
    text-align: right;
    color: rgba(0,0,0,.80);
}

/* ✅ Body لازم يكون block (مش grid) عشان حروف الفهرسة تظهر بمكانها الصحيح */
.glossary-grid-body{
    display: block;
    direction: rtl;
}

/* Rows */
.glossary-grid-row{
    display: grid;
    grid-template-columns: 24% 36% 30% 10%;
    padding: 14px 16px;
    border-bottom: 1px solid rgba(0,0,0,.06);
    align-items: center;
    text-align: right;
    transition: background-color .25s ease;
}
.glossary-grid-row:hover{ background: rgba(0,0,0,.015); }
.glossary-grid-row:last-child{ border-bottom: 0; }

/* Title */
.c-title strong{
    font-weight: 800;
    color: rgba(0,0,0,.88);
}

/* Description (2 lines clamp) */
.c-desc{
    color: rgba(0,0,0,.70);
    line-height: 1.45;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Tags */
.glossary-tags{
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}
.glossary-tag{
    display: inline-flex;
    align-items: center;
    padding: 4px 10px;
    font-size: 12px;
    border-radius: 999px;
    background: rgba(0,0,0,.06);
    color: rgba(0,0,0,.72);
    border: 1px solid rgba(0,0,0,.06);
}
.glossary-tags-empty{ color: rgba(0,0,0,.35); }

/* Link column */
.c-link{ text-align: center; }

/* Link icon button */
.glossary-entry-link{
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    border-radius: 12px;
    color: rgba(0,0,0,.55);
    text-decoration: none;
    border: 1px solid rgba(0,0,0,.06);
    transition: background-color .35s cubic-bezier(.2,.8,.2,1),
                transform .35s cubic-bezier(.2,.8,.2,1),
                color .35s cubic-bezier(.2,.8,.2,1),
                box-shadow .35s cubic-bezier(.2,.8,.2,1);
}
.glossary-entry-link:hover{
    background: rgba(0,0,0,.06);
    color: rgba(0,0,0,.85);
    transform: scale(1.06);
    box-shadow: 0 6px 16px rgba(0,0,0,.08);
}

/* ====== Letters row (E / W / ت …) from table.glossarycategoryheader ====== */
table.glossarycategoryheader{
    width: 100% !important;
    border-collapse: collapse !important;
    margin: 0 !important;
    background: rgba(0,0,0,.03) !important;
    border-top: 1px solid rgba(0,0,0,.08) !important;
    border-bottom: 1px solid rgba(0,0,0,.08) !important;
}
table.glossarycategoryheader th,
table.glossarycategoryheader td{
    border: 0 !important;
    padding: 12px 10px !important;
    text-align: center !important;
}
table.glossarycategoryheader h3{
    margin: 0 !important;
    padding: 0 !important;
    text-align: center !important;
    font-weight: 900 !important;
    font-size: 16px !important;
    color: rgba(0,0,0,.80) !important;
    background: transparent !important;
    box-shadow: none !important;
}
table.glossarycategoryheader .rui-main-content-title--h3,
table.glossarycategoryheader .rui-title-container,
table.glossarycategoryheader .page-header-headings{
    background: transparent !important;
    box-shadow: none !important;
}
/* اخفاء حروف Moodle الافتراضية (اللي عم تطلع لحالها وتخرب الترتيب) */
table.glossarycategoryheader{
    display: none !important;
}

/* سطر الحرف داخل جدولنا */
.glossary-letter-row{
    background: rgba(0,0,0,.03);
    border-top: 1px solid rgba(0,0,0,.08);
    border-bottom: 1px solid rgba(0,0,0,.08);
    padding: 12px 10px;
    text-align: center;
    font-weight: 900;
    font-size: 16px;
    color: rgba(0,0,0,.80);
    margin: 0;
}

</style>

<?php

function glossary_show_entry_dictionary($course, $cm, $glossary, $entry, $mode='', $hook='', $printicons=1, $aliases=true) {
    global $CFG;

    static $inited = false;
    static $currentletter = null;

    if (!$inited) {
        $inited = true;

        echo '<div class="glossary-table-title"><h2>فهرس المصطلحات</h2></div>';

        echo '<div class="glossary-grid">';
        echo '  <div class="glossary-grid-head">';
        echo '    <div class="c-title">عنوان الفهرس</div>';
        echo '    <div class="c-desc">الوصف</div>';
        echo '    <div class="c-tags">كلمات مفتاحية</div>';
        echo '    <div class="c-link">رابط المصطلح</div>';
        echo '  </div>';
        echo '  <div class="glossary-grid-body">';

        register_shutdown_function(function () {
            echo '</div></div>';
        });
    }

    // ===== تحديد حرف الفهرسة من عنوان المصطلح =====
    $conceptplain = trim(strip_tags(format_string($entry->concept, true)));
    $firstchar = $conceptplain !== '' ? mb_substr($conceptplain, 0, 1, 'UTF-8') : '#';

    // للأحرف الإنجليزية: نخليها Uppercase
    if (preg_match('/[A-Za-z]/', $firstchar)) {
        $firstchar = mb_strtoupper($firstchar, 'UTF-8');
    }

    // إذا تغير الحرف اطبع سطر الحرف داخل الجدول
    if ($currentletter !== $firstchar) {
        $currentletter = $firstchar;
        echo '<div class="glossary-letter-row">'.s($currentletter).'</div>';
    }

    // ===== بيانات الصف =====
    $entryurl = $CFG->wwwroot . '/mod/glossary/showentry.php?eid=' . (int)$entry->id;
    $concept = format_string($entry->concept, true);

    $definitionplain = trim(strip_tags($entry->definition));
    $definitionshort = shorten_text($definitionplain, 80);

    echo '<div class="glossary-grid-row">';
        echo '<div class="c-title"><strong>' . $concept . '</strong></div>';
        echo '<div class="c-desc">' . s($definitionshort) . '</div>';

        echo '<div class="c-tags">';
            if (core_tag_tag::is_enabled('mod_glossary', 'glossary_entries')) {
                $tags = core_tag_tag::get_item_tags('mod_glossary', 'glossary_entries', $entry->id);
                if (!empty($tags)) {
                    echo '<div class="glossary-tags">';
                    foreach ($tags as $tag) {
                        echo '<span class="glossary-tag">' . s($tag->rawname) . '</span>';
                    }
                    echo '</div>';
                } else {
                    echo '<span class="glossary-tags-empty">—</span>';
                }
            } else {
                echo '<span class="glossary-tags-empty">—</span>';
            }
        echo '</div>';

        echo '<div class="c-link">';
            echo '<a class="glossary-entry-link" href="'.s($entryurl).'" aria-label="رابط المصطلح" title="رابط المصطلح">';
                echo '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M10 13a5 5 0 0 1 0-7l1.5-1.5a5 5 0 0 1 7 7L17 13"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M14 11a5 5 0 0 1 0 7L12.5 19.5a5 5 0 0 1-7-7L7 11"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                      </svg>';
            echo '</a>';
        echo '</div>';
    echo '</div>';
}

function glossary_print_entry_dictionary($course, $cm, $glossary, $entry, $mode='', $hook='', $printicons=1) {
    $entry->definition = '<span class="nolink">'.$entry->definition.'</span>';
    return glossary_show_entry_dictionary($course, $cm, $glossary, $entry, $mode, $hook, false, false, false);
}
