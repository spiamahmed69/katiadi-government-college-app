<?php
require_once __DIR__ . '/lib.php';
require_admin();
render_crud('admissions', [
    'label' => 'ভর্তি তথ্য',
    'fields' => [
        'class_name' => ['label' => 'শ্রেণি', 'type' => 'select', 'options' => ['একাদশ', 'দ্বাদশ']],
        'group_name' => ['label' => 'বিভাগ', 'type' => 'select', 'options' => ['বিজ্ঞান', 'মানবিক', 'ব্যবসায় শিক্ষা']],
        'seats' => ['label' => 'আসন সংখ্যা', 'type' => 'number'],
        'last_date' => ['label' => 'আবেদনের শেষ তারিখ', 'type' => 'date'],
        'fee' => ['label' => 'ফি', 'type' => 'text'],
        'instructions' => ['label' => 'নির্দেশনা', 'type' => 'textarea'],
    ],
    'list' => ['class_name' => 'শ্রেণি', 'group_name' => 'বিভাগ', 'seats' => 'আসন', 'last_date' => 'শেষ তারিখ', 'fee' => 'ফি'],
], 'admissions.php');
