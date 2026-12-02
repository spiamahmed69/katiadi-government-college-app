<?php
// GET /api/notices.php — প্রকাশিত নোটিশের তালিকা (পিন করা আগে)।
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/auth.php';
api_cors();
$rows = list_rows('notices', 'pinned DESC, notice_date DESC');
$rows = array_values(array_filter($rows, function ($r) { return !isset($r['published']) || (int)$r['published'] === 1; }));
api_json(['source' => is_demo() ? 'sample' : 'live', 'count' => count($rows), 'data' => $rows]);
