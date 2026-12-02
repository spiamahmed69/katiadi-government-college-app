<?php
// GET /api/gallery.php?category= — গ্যালারি।
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/auth.php';
api_cors();
$rows = list_rows('gallery', 'id DESC');
$cat = trim($_GET['category'] ?? '');
if ($cat !== '') $rows = array_values(array_filter($rows, function ($r) use ($cat) { return ($r['category'] ?? '') === $cat; }));
api_json(['source' => is_demo() ? 'sample' : 'live', 'count' => count($rows), 'data' => $rows]);
