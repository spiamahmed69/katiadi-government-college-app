<?php
require_once __DIR__ . '/lib.php';
require_admin();
render_crud('gallery', [
    'label' => 'গ্যালারি',
    'fields' => [
        'title' => ['label' => 'শিরোনাম', 'type' => 'text', 'required' => true],
        'caption' => ['label' => 'বিবরণ', 'type' => 'text'],
        'image' => ['label' => 'ছবি', 'type' => 'image'],
        'category' => ['label' => 'বিভাগ', 'type' => 'select', 'options' => ['ক্যাম্পাস', 'অনুষ্ঠান', 'শ্রেণিকক্ষ', 'অন্যান্য']],
    ],
    'list' => ['title' => 'শিরোনাম', 'category' => 'বিভাগ'],
], 'gallery.php');
