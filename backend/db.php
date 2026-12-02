<?php
// কটিয়াদি সরকারি কলেজ — ডেটাবেজ স্তর (PDO)।
// DB সংযোগ না মিললে fatal error নয় — null ফিরবে, আর অ্যাপ/API তখন
// seed_data.php-এর নমুনা ডেটা দেবে (source: "sample")।
ob_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/seed_data.php';

// একই ডোমেইনের অন্য সাবফোল্ডার সাইটের সেশন যাতে এখানে ঢুকে না পড়ে।
session_name('KATIADI_COLLEGE_SESS');
if (session_status() === PHP_SESSION_NONE) session_start();

$GLOBALS['DB'] = null;
$GLOBALS['DEMO'] = true;
if (DB_HOST !== '' && DB_NAME !== '') {
    try {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER, DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
        );
        $GLOBALS['DB'] = $pdo;
        $GLOBALS['DEMO'] = false;
    } catch (Throwable $e) {
        $GLOBALS['DB'] = null;
        $GLOBALS['DEMO'] = true;
    }
}

function db() { return $GLOBALS['DB']; }
function is_demo() { return $GLOBALS['DEMO']; }
function esc($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// বাংলা সংখ্যা
function bn($n) {
    return strtr((string)$n, ['0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪', '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯']);
}

// ---------- ডেমো (DB ছাড়া) সেশন-স্টোর ----------
function demo_rows($entity) {
    global $SEED;
    $seed = $SEED[$entity] ?? [];
    $over = $_SESSION['demo_' . $entity] ?? [];
    $del  = $_SESSION['demo_del_' . $entity] ?? [];
    $by_id = [];
    foreach ($seed as $r) $by_id[(int)$r['id']] = $r;
    foreach ($over as $id => $r) $by_id[(int)$id] = $r;
    foreach ($del as $id) unset($by_id[(int)$id]);
    ksort($by_id);
    return array_values($by_id);
}
function demo_get($entity, $id) {
    foreach (demo_rows($entity) as $r) if ((int)$r['id'] === (int)$id) return $r;
    return null;
}
function demo_save($entity, $row) {
    $over = $_SESSION['demo_' . $entity] ?? [];
    if (empty($row['id'])) {
        $max = 0;
        foreach (demo_rows($entity) as $r) $max = max($max, (int)$r['id']);
        $row['id'] = $max + 1;
    }
    $row['is_sample'] = $row['is_sample'] ?? 1;
    $over[(int)$row['id']] = $row;
    $_SESSION['demo_' . $entity] = $over;
    return (int)$row['id'];
}
function demo_delete($entity, $id) {
    $del = $_SESSION['demo_del_' . $entity] ?? [];
    $del[(int)$id] = true;
    $_SESSION['demo_del_' . $entity] = $del;
    $over = $_SESSION['demo_' . $entity] ?? [];
    unset($over[(int)$id]);
    $_SESSION['demo_' . $entity] = $over;
}

// ---------- সাধারণ তালিকা পড়া (DB থাকলে DB, না থাকলে seed) ----------
function list_rows($entity, $order = '') {
    if (!is_demo()) {
        $sql = "SELECT * FROM `$entity`" . ($order ? " ORDER BY $order" : '');
        try { return db()->query($sql)->fetchAll(); } catch (Throwable $e) { return []; }
    }
    return demo_rows($entity);
}
function get_row($entity, $id) {
    if (!is_demo()) {
        try {
            $st = db()->prepare("SELECT * FROM `$entity` WHERE id=?");
            $st->execute([(int)$id]);
            return $st->fetch() ?: null;
        } catch (Throwable $e) { return null; }
    }
    return demo_get($entity, $id);
}

// ---------- সাইটের লেখা (settings / site_texts key-value ভান্ডার) ----------
// অ্যাপে যা দেখাবে তার সব লেখা এখান থেকে আসে — অ্যাডমিনের "সাইটের লেখা"
// পেজ থেকে বদলালে API সঙ্গে সঙ্গে নতুন মান দেয়, অ্যাপ আবার বানাতে হয় না।
function seed_text($key) {
    global $SEED_TEXTS;
    foreach ($SEED_TEXTS as $t) if ($t['key'] === $key) return $t['value'];
    return '';
}
function t($key, $def = '') {
    if (!is_demo()) {
        try {
            $st = db()->prepare("SELECT value FROM settings WHERE `key`=?");
            $st->execute([$key]);
            $r = $st->fetch();
            if ($r && $r['value'] !== '') return $r['value'];
        } catch (Throwable $e) {}
    } else {
        $over = $_SESSION['demo_texts'] ?? [];
        if (array_key_exists($key, $over)) return $over[$key];
    }
    $sv = seed_text($key);
    return $sv !== '' ? $sv : $def;
}
function save_text($key, $value) {
    if (!is_demo()) {
        try {
            $st = db()->prepare("INSERT INTO settings (grp, `key`, value, label) VALUES ('', ?, ?, '') ON DUPLICATE KEY UPDATE value=VALUES(value)");
            return $st->execute([$key, $value]);
        } catch (Throwable $e) { return false; }
    }
    $_SESSION['demo_texts'][$key] = $value;
    return true;
}
function all_texts() {
    global $SEED_TEXTS;
    $out = [];
    foreach ($SEED_TEXTS as $s) $out[$s['grp']][] = $s;
    if (!is_demo()) {
        try {
            $rs = db()->query("SELECT grp, `key`, value, label FROM settings ORDER BY id");
            while ($r = $rs->fetch()) {
                $found = false;
                foreach ($out as $g => &$list) foreach ($list as &$it) {
                    if ($it['key'] === $r['key']) { $it['value'] = $r['value']; $found = true; }
                }
                if (!$found) $out[$r['grp'] ?: 'general'][] = $r;
            }
        } catch (Throwable $e) {}
    } else {
        $over = $_SESSION['demo_texts'] ?? [];
        foreach ($out as &$list) foreach ($list as &$it) if (isset($over[$it['key']])) $it['value'] = $over[$it['key']];
    }
    return $out;
}
function all_texts_flat() {
    $flat = [];
    foreach (all_texts() as $list) foreach ($list as $it) $flat[$it['key']] = $it['value'];
    return $flat;
}
