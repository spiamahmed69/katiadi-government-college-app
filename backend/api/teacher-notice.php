<?php
// POST /api/teacher-notice.php — শিক্ষক নতুন নোটিশ জমা দেন।
// সরাসরি প্রকাশ হয় না: published=0 থাকে, অ্যাডমিন অনুমোদন দিলে প্রকাশ হয়।
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/auth.php';
api_cors();
$user = auth_user_from_token(auth_bearer_token());
if (!$user) api_json(['ok' => false, 'error' => 'লগইন প্রয়োজন।'], 401);
if (($user['role'] ?? '') !== 'teacher' && ($user['role'] ?? '') !== 'admin') {
    api_json(['ok' => false, 'error' => 'শুধু শিক্ষক নোটিশ জমা দিতে পারবেন।'], 403);
}
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') api_json(['ok' => false, 'error' => 'POST অনুরোধ দিন।'], 405);
$in = api_input();
$title = trim($in['title'] ?? '');
$body = trim($in['body'] ?? '');
$category = trim($in['category'] ?? 'সাধারণ');
if ($title === '' || $body === '') api_json(['ok' => false, 'error' => 'শিরোনাম ও বিবরণ দিন।'], 400);
$row = ['title' => $title, 'body' => $body, 'notice_date' => date('Y-m-d'),
    'category' => $category, 'image' => null, 'pinned' => 0, 'published' => 0,
    'submitted_by' => (int)$user['id'], 'is_sample' => 0];
if (!is_demo()) {
    try {
        $st = db()->prepare("INSERT INTO notices (title, body, notice_date, category, image, pinned, published, submitted_by, is_sample) VALUES (?,?,?,?,?,?,?,?,0)");
        $st->execute([$row['title'], $row['body'], $row['notice_date'], $row['category'], null, 0, 0, $row['submitted_by']]);
        api_json(['ok' => true, 'message' => 'নোটিশ জমা হয়েছে — অ্যাডমিন অনুমোদন দিলে প্রকাশ হবে।']);
    } catch (Throwable $e) { api_json(['ok' => false, 'error' => 'জমা দেওয়া যায়নি।'], 500); }
}
$id = demo_save('notices', $row);
api_json(['ok' => true, 'id' => $id, 'message' => 'নোটিশ জমা হয়েছে — অ্যাডমিন অনুমোদন দিলে প্রকাশ হবে।']);
