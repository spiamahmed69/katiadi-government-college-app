<?php
// GET /api/settings.php — সাইটের সব লেখা (key-value) + ভর্তি তথ্য।
// অ্যাডমিনে বদলালেই এখানে নতুন মান আসে — কোনো ক্যাশ নেই।
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/auth.php';
api_cors();
api_json([
    'source' => is_demo() ? 'sample' : 'live',
    'data' => all_texts_flat(),
    'admissions' => list_rows('admissions', 'class_name, group_name'),
]);
