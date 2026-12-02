<?php
// কটিয়াদি সরকারি কলেজ — ImgBB ছবি আপলোড হেল্পার।
//
// ImgBB API চাবির মান শুধু লাইভ সার্ভারের config.php-তে থাকে
// (IMGBB_API_KEY)। লোকাল সোর্স, GitHub রেপো, README, SQL বা চ্যাটে
// চাবির মান কখনো লেখা হয় না। চাবি না থাকলে ছবি backend/uploads/
// ফোল্ডারে ফলব্যাক হিসেবে সংরক্ষিত হয়।
if (!defined('IMGBB_API_KEY')) require_once __DIR__ . '/../config.php';

function imgbb_configured() {
    return defined('IMGBB_API_KEY') && trim(IMGBB_API_KEY) !== '';
}
function imgbb_status_text() {
    return imgbb_configured()
        ? 'ImgBB সংযুক্ত আছে — নতুন ছবি ImgBB-তে আপলোড হবে।'
        : 'ImgBB চাবি বসানো হয়নি — ছবি আপাতত সার্ভারে (uploads/) সংরক্ষিত হচ্ছে। চাবি বসাতে লাইভ সার্ভারের config.php-এ IMGBB_API_KEY দিন।';
}
function is_imgbb_url($url) {
    return is_string($url) && (strpos($url, 'ibb.co') !== false || strpos($url, 'imgbb.com') !== false);
}
function imgbb_allowed_image($tmp_path) {
    if (!is_file($tmp_path) || filesize($tmp_path) > 32 * 1024 * 1024) return false;
    $info = @getimagesize($tmp_path);
    if (!$info) return false;
    return in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF, IMAGETYPE_WEBP], true);
}
function imgbb_post_upload($image_b64) {
    $post = ['key' => IMGBB_API_KEY, 'image' => $image_b64];
    $raw = false;
    if (function_exists('curl_init')) {
        $ch = curl_init('https://api.imgbb.com/1/upload');
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $post,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 60,
            CURLOPT_CONNECTTIMEOUT => 15,
        ]);
        $raw = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);
        if ($raw === false) return ['ok' => false, 'error' => 'ImgBB সার্ভারে সংযোগ করা যায়নি' . ($err ? ': ' . $err : '')];
    } else {
        $ctx = stream_context_create(['http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
            'content' => http_build_query($post),
            'timeout' => 60,
        ]]);
        $raw = @file_get_contents('https://api.imgbb.com/1/upload', false, $ctx);
        if ($raw === false) return ['ok' => false, 'error' => 'ImgBB সার্ভারে সংযোগ করা যায়নি।'];
    }
    $j = json_decode($raw, true);
    if (!is_array($j)) return ['ok' => false, 'error' => 'ImgBB থেকে অচেনা উত্তর এসেছে।'];
    if (!empty($j['success']) && !empty($j['data']['display_url'])) {
        return ['ok' => true, 'url' => $j['data']['display_url'], 'delete_url' => $j['data']['delete_url'] ?? ''];
    }
    $msg = $j['error']['message'] ?? 'আপলোড ব্যর্থ হয়েছে।';
    return ['ok' => false, 'error' => 'ImgBB: ' . $msg];
}
function imgbb_upload_file($tmp_path) {
    if (!imgbb_configured()) return ['ok' => false, 'error' => 'ImgBB চাবি বসানো হয়নি।'];
    if (!imgbb_allowed_image($tmp_path)) return ['ok' => false, 'error' => 'ফাইলটি বৈধ ছবি নয় (JPG/PNG/GIF/WebP, সর্বোচ্চ ৩২ MB)।'];
    $data = @file_get_contents($tmp_path);
    if ($data === false) return ['ok' => false, 'error' => 'ফাইল পড়া যায়নি।'];
    return imgbb_post_upload(base64_encode($data));
}
function store_upload_file($field) {
    // ফলব্যাক: uploads/ ফোল্ডারে সংরক্ষণ, 'uploads/<name>' ফেরায়।
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) return '';
    $tmp = $_FILES[$field]['tmp_name'];
    $orig = $_FILES[$field]['name'] ?? 'file';
    $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) return '';
    if ($_FILES[$field]['size'] > 10 * 1024 * 1024) return '';
    if (!imgbb_allowed_image($tmp)) return '';
    if (!is_dir(UPLOAD_DIR) && !@mkdir(UPLOAD_DIR, 0755, true)) return '';
    $name = date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    if (!move_uploaded_file($tmp, UPLOAD_DIR . $name)) return '';
    return 'uploads/' . $name;
}
function handle_image_upload($file_field, $url_field = '', $old_value = '') {
    // ১) নতুন ফাইল বাছাই হলে: চাবি থাকলে ImgBB, না থাকলে uploads/ ফলব্যাক।
    // ২) ফাইল নেই কিন্তু URL লেখা থাকলে সেই URL।
    // ৩) কোনোটাই না থাকলে আগের মান।
    $GLOBALS['IMGBB_LAST_ERROR'] = '';
    if (!empty($_FILES[$file_field]) && $_FILES[$file_field]['error'] === UPLOAD_ERR_OK) {
        if (imgbb_configured()) {
            $res = imgbb_upload_file($_FILES[$file_field]['tmp_name']);
            if ($res['ok']) return $res['url'];
            $GLOBALS['IMGBB_LAST_ERROR'] = $res['error'];
        }
        $local = store_upload_file($file_field);
        if ($local !== '') return $local;
        return $old_value;
    }
    if ($url_field !== '' && trim($_POST[$url_field] ?? '') !== '') return trim($_POST[$url_field]);
    return $old_value;
}
