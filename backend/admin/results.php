<?php
require_once __DIR__ . '/lib.php';
require_admin();
render_crud('results', [
    'label' => 'পরীক্ষার ফলাফল',
    'fields' => [
        'exam_name' => ['label' => 'পরীক্ষার নাম', 'type' => 'text', 'required' => true],
        'year' => ['label' => 'বছর', 'type' => 'number'],
        'class_name' => ['label' => 'শ্রেণি', 'type' => 'select', 'options' => ['একাদশ', 'দ্বাদশ']],
        'roll' => ['label' => 'রোল', 'type' => 'text'],
        'student_name' => ['label' => 'শিক্ষার্থীর নাম', 'type' => 'text'],
        'gpa' => ['label' => 'GPA', 'type' => 'text'],
        'grade' => ['label' => 'গ্রেড', 'type' => 'select', 'options' => ['A+', 'A', 'A-', 'B', 'C', 'D', 'F']],
    ],
    'list' => ['exam_name' => 'পরীক্ষা', 'class_name' => 'শ্রেণি', 'roll' => 'রোল', 'student_name' => 'নাম', 'gpa' => 'GPA', 'grade' => 'গ্রেড'],
], 'results.php');
