<?php
require_once __DIR__ . '/lib.php';
require_admin();
render_crud('routine', [
    'label' => 'ক্লাস রুটিন',
    'fields' => [
        'class_name' => ['label' => 'শ্রেণি', 'type' => 'select', 'options' => ['একাদশ', 'দ্বাদশ']],
        'section' => ['label' => 'বিভাগ', 'type' => 'select', 'options' => ['বিজ্ঞান', 'মানবিক', 'ব্যবসায় শিক্ষা']],
        'day' => ['label' => 'দিন', 'type' => 'select', 'options' => ['শনিবার', 'রবিবার', 'সোমবার', 'মঙ্গলবার', 'বুধবার', 'বৃহস্পতিবার']],
        'period' => ['label' => 'পিরিয়ড', 'type' => 'number'],
        'time' => ['label' => 'সময়', 'type' => 'text'],
        'subject' => ['label' => 'বিষয়', 'type' => 'text'],
        'teacher' => ['label' => 'শিক্ষক', 'type' => 'text'],
    ],
    'list' => ['class_name' => 'শ্রেণি', 'section' => 'বিভাগ', 'day' => 'দিন', 'period' => 'পিরিয়ড', 'subject' => 'বিষয়', 'teacher' => 'শিক্ষক'],
], 'routine.php');
