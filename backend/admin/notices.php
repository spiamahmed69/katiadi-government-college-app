<?php
require_once __DIR__ . '/lib.php';
require_admin();
render_crud('notices', [
    'label' => 'নোটিশ',
    'fields' => [
        'title' => ['label' => 'শিরোনাম', 'type' => 'text', 'required' => true],
        'body' => ['label' => 'বিবরণ', 'type' => 'textarea'],
        'notice_date' => ['label' => 'তারিখ', 'type' => 'date'],
        'category' => ['label' => 'বিভাগ', 'type' => 'select', 'options' => ['সাধারণ', 'ভর্তি', 'পরীক্ষা', 'জরুরি']],
        'image' => ['label' => 'ছবি', 'type' => 'image'],
        'pinned' => ['label' => 'পিন করা (সবার উপরে)', 'type' => 'checkbox'],
        'published' => ['label' => 'প্রকাশিত', 'type' => 'checkbox'],
    ],
    'list' => ['title' => 'শিরোনাম', 'notice_date' => 'তারিখ', 'category' => 'বিভাগ', 'pinned' => 'পিন', 'published' => 'অবস্থা'],
], 'notices.php');
