<?php
// GET /api/events.php — ইভেন্টের তালিকা।
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/auth.php';
api_cors();
$rows = list_rows('events', 'event_date DESC');
api_json(['source' => is_demo() ? 'sample' : 'live', 'count' => count($rows), 'data' => $rows]);
