<?php
// ছাত্র-শিক্ষক-অ্যাডমিন অ্যাকাউন্ট ব্যবস্থাপনা: যোগ/সম্পাদনা/নিষ্ক্রিয়,
// ভূমিকা বাছাই, পাসওয়ার্ড রিসেট। পাসওয়ার্ড কখনো plain-text-এ দেখানো হয় না।
require_once __DIR__ . '/lib.php';
require_admin();
render_crud('users', [
    'label' => 'ছাত্র-শিক্ষক অ্যাকাউন্ট',
    'fields' => [
        'name' => ['label' => 'নাম', 'type' => 'text', 'required' => true],
        'email' => ['label' => 'ইমেইল', 'type' => 'email', 'required' => true],
        'phone' => ['label' => 'ফোন', 'type' => 'text'],
        'role' => ['label' => 'ভূমিকা', 'type' => 'select', 'options' => ['student', 'teacher', 'admin']],
        'class_name' => ['label' => 'শ্রেণি (ছাত্রদের জন্য)', 'type' => 'select', 'options' => ['', 'একাদশ', 'দ্বাদশ']],
        'section' => ['label' => 'বিভাগ', 'type' => 'select', 'options' => ['', 'বিজ্ঞান', 'মানবিক', 'ব্যবসায় শিক্ষা']],
        'roll' => ['label' => 'রোল নম্বর (ছাত্রদের জন্য)', 'type' => 'text'],
        'password' => ['label' => 'নতুন পাসওয়ার্ড (রিসেট)', 'type' => 'password'],
        'active' => ['label' => 'সক্রিয়', 'type' => 'checkbox'],
    ],
    'list' => ['name' => 'নাম', 'email' => 'ইমেইল', 'role' => 'ভূমিকা', 'class_name' => 'শ্রেণি', 'roll' => 'রোল', 'active' => 'অবস্থা'],
], 'users.php');
