<?php
require_once __DIR__ . '/lib.php';
require_admin();
render_crud('teachers', [
    'label' => 'শিক্ষকবৃন্দ',
    'fields' => [
        'name' => ['label' => 'নাম', 'type' => 'text', 'required' => true],
        'designation' => ['label' => 'পদবি', 'type' => 'text'],
        'department' => ['label' => 'বিভাগ', 'type' => 'select', 'options' => ['প্রশাসন', 'বাংলা', 'ইংরেজি', 'গণিত', 'পদার্থবিজ্ঞান', 'রসায়ন', 'জীববিজ্ঞান', 'হিসাববিজ্ঞান', 'ইতিহাস', 'অর্থনীতি']],
        'subject' => ['label' => 'বিষয়', 'type' => 'text'],
        'phone' => ['label' => 'ফোন', 'type' => 'text'],
        'email' => ['label' => 'ইমেইল', 'type' => 'email'],
        'photo' => ['label' => 'ছবি', 'type' => 'image'],
    ],
    'list' => ['name' => 'নাম', 'designation' => 'পদবি', 'department' => 'বিভাগ', 'subject' => 'বিষয়'],
], 'teachers.php');
