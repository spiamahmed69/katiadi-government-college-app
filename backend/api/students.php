<?php
// GET /api/students.php — শিক্ষকের নিজের বিভাগের ছাত্র তালিকা (টোকেন লাগবে)।
// পাসওয়ার্ড/টোকেন কখনো ফেরানো হয় না — শুধু পাবলিক প্রোফাইল।
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/auth.php';
api_cors();
$user = auth_user_from_token(auth_bearer_token());
if (!$user) api_json(['ok' => false, 'error' => 'লগইন প্রয়োজন।'], 401);
if (($user['role'] ?? '') !== 'teacher' && ($user['role'] ?? '') !== 'admin') {
    api_json(['ok' => false, 'error' => 'শুধু শিক্ষক ছাত্র তালিকা দেখতে পারবেন।'], 403);
}
$rows = list_rows('users', 'roll');
$rows = array_values(array_filter($rows, function ($r) { return ($r['role'] ?? '') === 'student'; }));
if (($user['role'] ?? '') === 'teacher') {
    $section = (string)($user['section'] ?? '');
    if ($section !== '') $rows = array_values(array_filter($rows, function ($r) use ($section) { return ($r['section'] ?? '') === $section; }));
}
$class = trim($_GET['class'] ?? '');
$section = trim($_GET['section'] ?? '');
if ($class !== '') $rows = array_values(array_filter($rows, function ($r) use ($class) { return ($r['class_name'] ?? '') === $class; }));
if ($section !== '') $rows = array_values(array_filter($rows, function ($r) use ($section) { return ($r['section'] ?? '') === $section; }));
$rows = array_map('auth_public_profile', $rows);
api_json(['ok' => true, 'source' => is_demo() ? 'sample' : 'live', 'count' => count($rows), 'data' => $rows]);
