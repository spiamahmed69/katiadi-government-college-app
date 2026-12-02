<?php
// GET /api/my-results.php — টোকেন দিয়ে লগইন করা ছাত্রের নিজের ফলাফল।
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/auth.php';
api_cors();
$user = auth_user_from_token(auth_bearer_token());
if (!$user) api_json(['ok' => false, 'error' => 'লগইন প্রয়োজন।'], 401);
$rows = list_rows('results', 'year DESC, exam_name');
$roll = (string)($user['roll'] ?? '');
$class = (string)($user['class_name'] ?? '');
$rows = array_values(array_filter($rows, function ($r) use ($roll, $class) {
    return ($r['roll'] ?? '') === $roll && ($r['class_name'] ?? '') === $class;
}));
api_json(['ok' => true, 'source' => is_demo() ? 'sample' : 'live', 'count' => count($rows), 'data' => $rows]);
