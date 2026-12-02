<?php
require_once __DIR__ . '/lib.php';
require_admin();
render_crud('events', [
    'label' => 'ইভেন্ট',
    'fields' => [
        'title' => ['label' => 'শিরোনাম', 'type' => 'text', 'required' => true],
        'event_date' => ['label' => 'তারিখ', 'type' => 'date'],
        'description' => ['label' => 'বিবরণ', 'type' => 'textarea'],
        'image' => ['label' => 'ছবি', 'type' => 'image'],
    ],
    'list' => ['title' => 'শিরোনাম', 'event_date' => 'তারিখ'],
], 'events.php');
