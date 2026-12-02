<?php
// GET /api/results.php?exam=&class=&roll= — ফলাফল খোঁজা (রোল দিয়ে)।
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/auth.php';
api_cors();
$rows = list_rows('results', 'year DESC, exam_name, roll');
$exam = trim($_GET['exam'] ?? '');
$class = trim($_GET['class'] ?? '');
$roll = trim($_GET['roll'] ?? '');
if ($exam !== '') $rows = array_values(array_filter($rows, function ($r) use ($exam) { return ($r['exam_name'] ?? '') === $exam; }));
if ($class !== '') $rows = array_values(array_filter($rows, function ($r) use ($class) { return ($r['class_name'] ?? '') === $class; }));
if ($roll !== '') $rows = array_values(array_filter($rows, function ($r) use ($roll) { return ($r['roll'] ?? '') === $roll; }));
api_json(['source' => is_demo() ? 'sample' : 'live', 'count' => count($rows), 'data' => $rows]);
