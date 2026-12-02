<?php
// "সাইটের লেখা" — settings key-value ভান্ডারের সব লেখা এক জায়গায়।
// কলেজের নাম, পরিচিতি, ঠিকানা, ফোন, ইমেইল, EIIN, হিরো শিরোনাম/বিবরণ,
// হিরো/ব্যানার ছবি, ফুটার লেখা, ভর্তির নোটিশ/নির্দেশনা, জরুরি নোটিশ লাইন।
require_once __DIR__ . '/lib.php';
require_admin();
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (($_POST['text'] ?? []) as $key => $value) {
        if ($key === 'hero_image') {
            $value = handle_image_upload('hero_image_file', '', $value);
        }
        save_text($key, trim((string)$value));
    }
    if (!empty($GLOBALS['IMGBB_LAST_ERROR'])) $msg = 'লেখা সংরক্ষিত হয়েছে। (ছবি: ' . $GLOBALS['IMGBB_LAST_ERROR'] . ')';
    else $msg = 'লেখা সংরক্ষিত হয়েছে — অ্যাপে এখন নতুন লেখা দেখাবে।';
}
admin_head('সাইটের লেখা', 'site-texts.php');
flash($msg);
$groups = ['college' => 'কলেজের তথ্য', 'home' => 'হোমপেজ', 'admission' => 'ভর্তি'];
echo '<form method="post" enctype="multipart/form-data" class="form" style="max-width:760px">';
foreach (all_texts() as $grp => $list) {
    echo '<h2>' . esc($groups[$grp] ?? $grp) . '</h2>';
    foreach ($list as $it) {
        $key = $it['key'];
        echo '<label>' . esc($it['label'] ?? $key) . ' <small>(' . esc($key) . ')</small>';
        if ($key === 'hero_image') {
            if (!empty($it['value'])) echo '<br><span class="thumb-note">বর্তমান: ' . esc($it['value']) . '</span>';
            echo '<input type="file" name="hero_image_file" accept="image/*">';
            echo '<input type="text" name="text[hero_image]" value="' . esc($it['value']) . '" placeholder="অথবা ImgBB ছবির URL">';
            echo '<small>' . (imgbb_configured() ? 'নতুন ছবি ImgBB-তে আপলোড হবে।' : 'ImgBB চাবি নেই — ছবি সার্ভারে (uploads/) থাকবে।') . '</small>';
        } elseif (mb_strlen($it['value']) > 80 || $key === 'about' || strpos($key, 'instructions') !== false || strpos($key, 'notice') !== false) {
            echo '<textarea name="text[' . esc($key) . ']" rows="3">' . esc($it['value']) . '</textarea>';
        } else {
            echo '<input type="text" name="text[' . esc($key) . ']" value="' . esc($it['value']) . '">';
        }
        echo '</label>';
    }
}
echo '<button class="btn gold" type="submit">সব লেখা সংরক্ষণ করুন</button></form>';
admin_foot();
