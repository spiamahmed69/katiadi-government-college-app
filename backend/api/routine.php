<?php
// GET /api/routine.php?class=একাদশ&section=বিজ্ঞান&day=শনিবার — ক্লাস রুটিন।
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/auth.php';
api_cors();
$rows = list_rows('routine', 'day, period');
$class = trim($_GET['class'] ?? '');
$section = trim($_GET['section'] ?? '');
$day = trim($_GET['day'] ?? '');
if ($class !== '') $rows = array_values(array_filter($rows, function ($r) use ($class) { return ($r['class_name'] ?? '') === $class; }));
if ($section !== '') $rows = array_values(array_filter($rows, function ($r) use ($section) { return ($r['section'] ?? '') === $section; }));
if ($day !== '') $rows = array_values(array_filter($rows, function ($r) use ($day) { return ($r['day'] ?? '') === $day; }));
api_json(['source' => is_demo() ? 'sample' : 'live', 'count' => count($rows), 'data' => $rows]);
