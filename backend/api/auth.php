<?php
// POST /api/auth.php — লগইন (ইমেইল/ফোন + পাসওয়ার্ড)।
// সফল হলে: { ok, token, expires, user } ; ব্যর্থ হলে সাধারণ মেসেজ।
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/auth.php';
api_cors();
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') api_json(['ok' => false, 'error' => 'POST অনুরোধ দিন।'], 405);
$in = api_input();
$login = trim($in['email'] ?? $in['login'] ?? '');
$pass = (string)($in['password'] ?? '');
if ($login === '' || $pass === '') api_json(['ok' => false, 'error' => 'ইমেইল/ফোন ও পাসওয়ার্ড দিন।'], 400);
$user = auth_find_user_by_login($login);
if (!$user || !password_verify($pass, $user['password_hash'] ?? '')) {
    api_json(['ok' => false, 'error' => 'ইমেইল/ফোন বা পাসওয়ার্ড ভুল।'], 401);
}
$tok = auth_issue_token($user);
api_json(['ok' => true, 'token' => $tok['token'], 'expires' => $tok['expires'], 'user' => auth_public_profile($user)]);
