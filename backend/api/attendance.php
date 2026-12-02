<?php
// /api/attendance.php — হাজিরা।
// GET (শিক্ষক টোকেন): নিজের শ্রেণি/বিভাগের হাজিরা তালিকা (?date=&class=&section=)।
// POST (শিক্ষক টোকেন): { date, class_name, section, records: [{student_id, present}] }।
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/auth.php';
api_cors();
$user = auth_user_from_token(auth_bearer_token());
if (!$user) api_json(['ok' => false, 'error' => 'লগইন প্রয়োজন।'], 401);
if (($user['role'] ?? '') !== 'teacher' && ($user['role'] ?? '') !== 'admin') {
    api_json(['ok' => false, 'error' => 'শুধু শিক্ষক হাজিরা দেখতে/দিতে পারবেন।'], 403);
}
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $in = api_input();
    $date = trim($in['date'] ?? $in['att_date'] ?? '');
    $class = trim($in['class_name'] ?? $in['class'] ?? '');
    $section = trim($in['section'] ?? '');
    $records = $in['records'] ?? [];
    if ($date === '' || $class === '' || !is_array($records) || count($records) === 0) {
        api_json(['ok' => false, 'error' => 'তারিখ, শ্রেণি ও হাজিরার তালিকা দিন।'], 400);
    }
    $saved = 0;
    if (!is_demo()) {
        try {
            $del = db()->prepare("DELETE FROM attendance WHERE att_date=? AND class_name=? AND section=? AND teacher_id=?");
            $del->execute([$date, $class, $section, (int)$user['id']]);
            $ins = db()->prepare("INSERT INTO attendance (att_date, class_name, section, student_id, present, teacher_id, is_sample) VALUES (?,?,?,?,?,?,0)");
            foreach ($records as $rec) {
                $ins->execute([$date, $class, $section, (int)($rec['student_id'] ?? 0), !empty($rec['present']) ? 1 : 0, (int)$user['id']]);
                $saved++;
            }
        } catch (Throwable $e) { api_json(['ok' => false, 'error' => 'হাজিরা সংরক্ষণ করা যায়নি।'], 500); }
    } else {
        $subs = $_SESSION['demo_attendance_submitted'] ?? [];
        foreach ($records as $rec) {
            $subs[] = ['id' => 1000 + $saved, 'att_date' => $date, 'class_name' => $class, 'section' => $section,
                'student_id' => (int)($rec['student_id'] ?? 0), 'present' => !empty($rec['present']) ? 1 : 0,
                'teacher_id' => (int)$user['id'], 'is_sample' => 1];
            $saved++;
        }
        $_SESSION['demo_attendance_submitted'] = $subs;
    }
    api_json(['ok' => true, 'saved' => $saved, 'message' => 'হাজিরা সংরক্ষিত হয়েছে।']);
}
$rows = list_rows('attendance', 'att_date DESC');
$date = trim($_GET['date'] ?? '');
$class = trim($_GET['class'] ?? '');
$section = trim($_GET['section'] ?? '');
if (!is_demo()) {
    // DB মোডে শুধু DB-র হাজিরা।
} else {
    // ডেমো মোডে শিক্ষকের জমা দেওয়া হাজিরাও তালিকায় যোগ হয়।
    foreach (($_SESSION['demo_attendance_submitted'] ?? []) as $r) $rows[] = $r;
}
if ($date !== '') $rows = array_values(array_filter($rows, function ($r) use ($date) { return ($r['att_date'] ?? '') === $date; }));
if ($class !== '') $rows = array_values(array_filter($rows, function ($r) use ($class) { return ($r['class_name'] ?? '') === $class; }));
if ($section !== '') $rows = array_values(array_filter($rows, function ($r) use ($section) { return ($r['section'] ?? '') === $section; }));
api_json(['ok' => true, 'source' => is_demo() ? 'sample' : 'live', 'count' => count($rows), 'data' => array_values($rows)]);
