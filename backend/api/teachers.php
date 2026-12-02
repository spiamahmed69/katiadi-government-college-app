<?php
// GET /api/teachers.php?department= — শিক্ষকবৃন্দ।
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/auth.php';
api_cors();
$rows = list_rows('teachers', 'department, name');
$dept = trim($_GET['department'] ?? '');
if ($dept !== '') $rows = array_values(array_filter($rows, function ($r) use ($dept) { return ($r['department'] ?? '') === $dept; }));
api_json(['source' => is_demo() ? 'sample' : 'live', 'count' => count($rows), 'data' => $rows]);
