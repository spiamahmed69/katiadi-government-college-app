<?php
// GET /api/my-routine.php — টোকেন দিয়ে নিজের (ছাত্রের শ্রেণি/বিভাগ বা
// শিক্ষকের বিভাগের) ক্লাস রুটিন।
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/auth.php';
api_cors();
$user = auth_user_from_token(auth_bearer_token());
if (!$user) api_json(['ok' => false, 'error' => 'লগইন প্রয়োজন।'], 401);
$rows = list_rows('routine', 'day, period');
if (($user['role'] ?? '') === 'student') {
    $class = (string)($user['class_name'] ?? '');
    $section = (string)($user['section'] ?? '');
    $rows = array_values(array_filter($rows, function ($r) use ($class, $section) {
        return ($r['class_name'] ?? '') === $class && ($r['section'] ?? '') === $section;
    }));
} elseif (($user['role'] ?? '') === 'teacher') {
    $name = (string)($user['name'] ?? '');
    $rows = array_values(array_filter($rows, function ($r) use ($name) { return ($r['teacher'] ?? '') === $name; }));
}
api_json(['ok' => true, 'source' => is_demo() ? 'sample' : 'live', 'count' => count($rows), 'data' => $rows]);
