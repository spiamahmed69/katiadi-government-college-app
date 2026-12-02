<?php
// কটিয়াদি সরকারি কলেজ — API টোকেন প্রমাণীকরণ হেল্পার।
// টোকেন users টেবিলের api_token কলামে (মেয়াদসহ) থাকে; DB না থাকলে
// (ডেমো মোডে) সেশন-স্টোরে থাকে। পাসওয়ার্ড কখনো রেসপন্সে ফেরানো হয় না।
require_once __DIR__ . '/../db.php';

function auth_find_user_by_login($login) {
    $login = trim((string)$login);
    if ($login === '') return null;
    if (!is_demo()) {
        try {
            $st = db()->prepare("SELECT * FROM users WHERE (email=? OR phone=?) AND active=1 LIMIT 1");
            $st->execute([$login, $login]);
            return $st->fetch() ?: null;
        } catch (Throwable $e) { return null; }
    }
    foreach (demo_rows('users') as $u) {
        if ((($u['email'] ?? '') === $login || ($u['phone'] ?? '') === $login) && !empty($u['active'])) return $u;
    }
    return null;
}
function auth_issue_token($user) {
    $token = bin2hex(random_bytes(32));
    $expires = date('Y-m-d H:i:s', time() + 30 * 24 * 3600); // ৩০ দিন
    if (!is_demo()) {
        try {
            $st = db()->prepare("UPDATE users SET api_token=?, token_expires=? WHERE id=?");
            $st->execute([$token, $expires, (int)$user['id']]);
        } catch (Throwable $e) {}
    } else {
        $_SESSION['api_tokens'][$token] = ['user_id' => (int)$user['id'], 'expires' => $expires];
    }
    return ['token' => $token, 'expires' => $expires];
}
function auth_user_from_token($token) {
    $token = trim((string)$token);
    if ($token === '') return null;
    if (!is_demo()) {
        try {
            $st = db()->prepare("SELECT * FROM users WHERE api_token=? AND active=1 LIMIT 1");
            $st->execute([$token]);
            $u = $st->fetch();
            if (!$u) return null;
            if (!empty($u['token_expires']) && strtotime($u['token_expires']) < time()) return null;
            return $u;
        } catch (Throwable $e) { return null; }
    }
    $rec = $_SESSION['api_tokens'][$token] ?? null;
    if (!$rec) return null;
    if (strtotime($rec['expires']) < time()) return null;
    return demo_get('users', $rec['user_id']);
}
function auth_public_profile($user) {
    return [
        'id' => (int)$user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
        'phone' => $user['phone'] ?? '',
        'role' => $user['role'],
        'class_name' => $user['class_name'] ?? '',
        'section' => $user['section'] ?? '',
        'roll' => $user['roll'] ?? '',
        'is_sample' => (int)($user['is_sample'] ?? 0),
    ];
}
function auth_bearer_token() {
    $h = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
    if (preg_match('/Bearer\s+(.+)/i', $h, $m)) return trim($m[1]);
    return trim($_REQUEST['token'] ?? '');
}
function api_json($data, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
function api_cors() {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') exit;
}
function api_input() {
    $raw = file_get_contents('php://input');
    $j = json_decode($raw, true);
    if (is_array($j)) return $j;
    return $_POST;
}
