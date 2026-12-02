<?php
// কটিয়াদি সরকারি কলেজ — অ্যাডমিন প্যানেলের শেয়ার্ড লাইব্রেরি।
// এই প্যানেল আলাদা ওয়েব প্যানেল — ব্রাউজার থেকে লগইন করে চালানো যায়।
// অ্যাপে যা দেখাবে তার সব কিছু এখান থেকে বদলানো যায়:
// সাইটের লেখা, নোটিশ, রুটিন, ফলাফল, শিক্ষক, ভর্তি, ইভেন্ট, গ্যালারি,
// ছাত্র-শিক্ষক অ্যাকাউন্ট। বদলালেই API নতুন মান দেয় — অ্যাপ আবার
// বানাতে হয় না।
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/imgbb.php';

function admin_logged_in() { return !empty($_SESSION['college_admin']); }
function require_admin() {
    if (!admin_logged_in()) { header('Location: login.php'); exit; }
}
function admin_login($email, $pass) {
    $email = trim($email);
    if (!is_demo()) {
        try {
            $st = db()->prepare("SELECT * FROM users WHERE email=? AND role='admin' AND active=1 LIMIT 1");
            $st->execute([$email]);
            $u = $st->fetch();
            if ($u && password_verify($pass, $u['password_hash'])) {
                $_SESSION['college_admin'] = ['id' => (int)$u['id'], 'name' => $u['name'], 'email' => $u['email']];
                return true;
            }
        } catch (Throwable $e) {}
    }
    if ($email === ADMIN_EMAIL && password_verify($pass, ADMIN_PASS_HASH)) {
        $_SESSION['college_admin'] = ['id' => 0, 'name' => 'অ্যাডমিন', 'email' => $email];
        return true;
    }
    return false;
}
function admin_logout() { unset($_SESSION['college_admin']); }

$ADMIN_NAV = [
    ['index.php', 'ড্যাশবোর্ড'],
    ['site-texts.php', 'সাইটের লেখা'],
    ['notices.php', 'নোটিশ'],
    ['routine.php', 'ক্লাস রুটিন'],
    ['results.php', 'ফলাফল'],
    ['teachers.php', 'শিক্ষকবৃন্দ'],
    ['admissions.php', 'ভর্তি তথ্য'],
    ['events.php', 'ইভেন্ট'],
    ['gallery.php', 'গ্যালারি'],
    ['users.php', 'ছাত্র-শিক্ষক'],
];
function admin_head($title, $current = '') {
    global $ADMIN_NAV;
    $admin = $_SESSION['college_admin'] ?? ['name' => 'অ্যাডমিন'];
    ?>
<!DOCTYPE html><html lang="bn"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= esc($title) ?> — কটিয়াদি সরকারি কলেজ অ্যাডমিন</title>
<link rel="stylesheet" href="admin.css"></head>
<body><header class="topbar"><div class="brand">কটিয়াদি সরকারি কলেজ <span>অ্যাডমিন প্যানেল</span></div>
<div class="who"><?= esc($admin['name']) ?> • <a href="logout.php">লগআউট</a></div></header>
<nav class="nav"><?php foreach ($ADMIN_NAV as $n): ?><a href="<?= $n[0] ?>" class="<?= $current === $n[0] ? 'active' : '' ?>"><?= esc($n[1]) ?></a><?php endforeach; ?></nav>
<main class="wrap"><h1><?= esc($title) ?></h1>
<?php if (is_demo()): ?><p class="warn">ডেটাবেজ সংযুক্ত হয়নি — এখন ডেমো মোডে চলছে (পরিবর্তন এই ব্রাউজার সেশনে থাকবে)। লাইভে config.php-তে DB তথ্য বসান।</p><?php endif; ?>
<p class="imgbb-note"><?= esc(imgbb_status_text()) ?></p>
<?php
}
function admin_foot() { echo '</main><footer class="foot">কটিয়াদি সরকারি কলেজ (EIIN 110434) — অ্যাডমিন প্যানেল</footer></body></html>'; }
function flash($msg, $type = 'ok') { if ($msg !== '') echo '<p class="msg ' . $type . '">' . esc($msg) . '</p>'; }

// ---------- জেনেরিক CRUD ----------
// $cfg: ['label'=>.., 'fields'=>[name=>['label'=>..,'type'=>text|textarea|date|number|select|image|checkbox|password,'options'=>[...],'required'=>bool]], 'list'=>[col=>label]]
function crud_save_row($entity, $cfg, $id, $old = null) {
    $row = $old ?: [];
    // ফর্ম POST না হলে (যেমন GET-এ অনুমোদন) কোনো ফিল্ড POST থেকে
    // ওভাররাইট হবে না — আগের মানই থাকবে, শুধু বদলানো মান সংরক্ষিত হবে।
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    foreach ($cfg['fields'] as $name => $f) {
        $type = $f['type'] ?? 'text';
        if ($type === 'image') {
            $row[$name] = handle_image_upload($name, $name . '_url', $old[$name] ?? '');
            continue;
        }
        if ($type === 'checkbox') { $row[$name] = !empty($_POST[$name]) ? 1 : 0; continue; }
        if ($type === 'password') {
            $v = trim($_POST[$name] ?? '');
            if ($v !== '') $row['password_hash'] = password_hash($v, PASSWORD_DEFAULT);
            continue;
        }
        $row[$name] = trim($_POST[$name] ?? '');
        if ($type === 'number' && $row[$name] !== '') $row[$name] = (int)$row[$name];
    }
    }
    if ($entity === 'users' && empty($row['password_hash']) && !$old) {
        $row['password_hash'] = password_hash('demo123', PASSWORD_DEFAULT);
    }
    if (!is_demo()) {
        try {
            $cols = array_keys($row);
            $cols = array_filter($cols, function ($c) { return $c !== 'id'; });
            if ($id) {
                $set = implode(', ', array_map(function ($c) { return "`$c`=?"; }, $cols));
                $st = db()->prepare("UPDATE `$entity` SET $set WHERE id=?");
                $vals = array_values(array_intersect_key($row, array_flip($cols)));
                $vals[] = (int)$id;
                return $st->execute($vals);
            }
            $ph = implode(',', array_fill(0, count($cols), '?'));
            $st = db()->prepare("INSERT INTO `$entity` (`" . implode('`,`', $cols) . "`) VALUES ($ph)");
            return $st->execute(array_values(array_intersect_key($row, array_flip($cols))));
        } catch (Throwable $e) { return false; }
    }
    if ($id) $row['id'] = (int)$id;
    demo_save($entity, $row);
    return true;
}
function crud_delete_row($entity, $id) {
    if (!is_demo()) {
        try { $st = db()->prepare("DELETE FROM `$entity` WHERE id=?"); return $st->execute([(int)$id]); }
        catch (Throwable $e) { return false; }
    }
    demo_delete($entity, $id);
    return true;
}
function crud_form($cfg, $row = null, $action = '') {
    $row = $row ?: [];
    echo '<form method="post" enctype="multipart/form-data" class="form">';
    if ($action !== '') echo '<input type="hidden" name="action" value="' . esc($action) . '">';
    if (!empty($row['id'])) echo '<input type="hidden" name="id" value="' . (int)$row['id'] . '">';
    foreach ($cfg['fields'] as $name => $f) {
        $label = $f['label'] ?? $name;
        $type = $f['type'] ?? 'text';
        $val = $row[$name] ?? '';
        echo '<label>' . esc($label);
        if ($type === 'textarea') {
            echo '<textarea name="' . esc($name) . '" rows="4">' . esc($val) . '</textarea>';
        } elseif ($type === 'select') {
            echo '<select name="' . esc($name) . '">';
            foreach (($f['options'] ?? []) as $o) {
                $sel = ((string)$val === (string)$o) ? ' selected' : '';
                echo '<option value="' . esc($o) . '"' . $sel . '>' . esc($o) . '</option>';
            }
            echo '</select>';
        } elseif ($type === 'checkbox') {
            echo '<input type="checkbox" name="' . esc($name) . '" value="1"' . (!empty($val) ? ' checked' : '') . '>';
        } elseif ($type === 'image') {
            if (!empty($val)) echo '<br><span class="thumb-note">বর্তমান: ' . esc($val) . '</span>';
            echo '<input type="file" name="' . esc($name) . '" accept="image/*">';
            echo '<input type="text" name="' . esc($name) . '_url" placeholder="অথবা ছবির URL (ImgBB লিংক)">';
            echo '<small>' . (imgbb_configured() ? 'নতুন ছবি ImgBB-তে আপলোড হবে।' : 'ImgBB চাবি নেই — ছবি সার্ভারে (uploads/) থাকবে।') . '</small>';
        } elseif ($type === 'password') {
            echo '<input type="password" name="' . esc($name) . '" placeholder="' . (!empty($row['id']) ? 'খালি রাখলে আগের পাসওয়ার্ড থাকবে' : 'খালি রাখলে demo123 হবে') . '">';
        } else {
            echo '<input type="' . esc($type) . '" name="' . esc($name) . '" value="' . esc($val) . '"' . (!empty($f['required']) ? ' required' : '') . '>';
        }
        echo '</label>';
    }
    echo '<button class="btn gold" type="submit">সংরক্ষণ করুন</button> <a class="btn" href="?">বাতিল</a></form>';
}
function render_crud($entity, $cfg, $current) {
    $msg = ''; $msg_type = 'ok';
    $action = $_POST['action'] ?? $_GET['action'] ?? '';
    if ($action === 'delete' && !empty($_GET['id'])) {
        if (crud_delete_row($entity, (int)$_GET['id'])) $msg = 'মোছা হয়েছে।';
        else { $msg = 'মোছা যায়নি।'; $msg_type = 'error'; }
    }
    if ($action === 'approve' && !empty($_GET['id'])) {
        $row = get_row($entity, (int)$_GET['id']);
        if ($row) { $row['published'] = 1; crud_save_row($entity, $cfg, (int)$_GET['id'], $row); $msg = 'নোটিশ অনুমোদিত ও প্রকাশিত হয়েছে।'; }
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($action === 'save' || $action === '')) {
        $id = !empty($_POST['id']) ? (int)$_POST['id'] : 0;
        $old = $id ? get_row($entity, $id) : null;
        if (crud_save_row($entity, $cfg, $id, $old)) $msg = 'সংরক্ষিত হয়েছে।' . (!empty($GLOBALS['IMGBB_LAST_ERROR']) ? ' (ছবি: ' . $GLOBALS['IMGBB_LAST_ERROR'] . ')' : '');
        else { $msg = 'সংরক্ষণ করা যায়নি।'; $msg_type = 'error'; }
    }
    admin_head($cfg['label'], $current);
    flash($msg, $msg_type);
    $edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
    $show_form = isset($_GET['add']) || $edit_id > 0;
    if ($show_form) {
        $row = $edit_id ? get_row($entity, $edit_id) : null;
        echo '<h2>' . ($edit_id ? 'সম্পাদনা' : 'নতুন যোগ করুন') . '</h2>';
        crud_form($cfg, $row, 'save');
        admin_foot();
        return;
    }
    echo '<p><a class="btn gold" href="?add=1">+ নতুন যোগ করুন</a></p>';
    $rows = list_rows($entity);
    if (!$rows) { echo '<p>এখনো কোনো তথ্য নেই।</p>'; admin_foot(); return; }
    echo '<table class="tbl"><tr>';
    foreach ($cfg['list'] as $label) echo '<th>' . esc($label) . '</th>';
    echo '<th>নমুনা?</th><th>কাজ</th></tr>';
    foreach ($rows as $r) {
        echo '<tr>';
        foreach (array_keys($cfg['list']) as $col) {
            $v = $r[$col] ?? '';
            if (is_string($v) && strlen($v) > 60) $v = mb_substr($v, 0, 60) . '…';
            if ($col === 'published') $v = !empty($v) ? 'প্রকাশিত' : 'অপেক্ষমাণ';
            if ($col === 'pinned') $v = !empty($v) ? 'পিন' : '—';
            if ($col === 'active') $v = !empty($v) ? 'সক্রিয়' : 'নিষ্ক্রিয়';
            if ($col === 'present') $v = !empty($v) ? 'উপস্থিত' : 'অনুপস্থিত';
            echo '<td>' . esc((string)$v) . '</td>';
        }
        echo '<td>' . (!empty($r['is_sample']) ? 'নমুনা তথ্য' : '—') . '</td>';
        echo '<td><a href="?edit=' . (int)$r['id'] . '">সম্পাদনা</a>';
        if ($entity === 'notices' && empty($r['published'])) echo ' • <a href="?action=approve&id=' . (int)$r['id'] . '">অনুমোদন</a>';
        echo ' • <a href="?action=delete&id=' . (int)$r['id'] . '" onclick="return confirm(\'মুছে ফেলবেন?\')">মোছা</a></td></tr>';
    }
    echo '</table>';
    admin_foot();
}
