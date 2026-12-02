<?php
// কটিয়াদি সরকারি কলেজ — নমুনা ডেটা (seed)।
//
// ⚠️ সতর্কতা: কলেজের নাম, EIIN 110434 ও ঠিকানা (কটিয়াদি, কিশোরগঞ্জ) আসল।
// বাকি সব কিছু — অধ্যক্ষ/শিক্ষকের নাম, ফোন, ইমেইল, পরিসংখ্যান, ফলাফল,
// নোটিশের বিষয়বস্তু — যাচাই করা হয়নি, তাই সব রো-তে is_sample=1 এবং
// অ্যাপ/অ্যাডমিনে "নমুনা তথ্য" লেবেল দেখানো হয়। আসল তথ্য পেলে অ্যাডমিন
// থেকে বদলে নিলেই অ্যাপে লাইভ দেখাবে। ছবির ক্ষেত্রে কোনো আসল ImgBB
// লিংক বানানো হয়নি — ছবি null (অ্যাপে SVG প্লেসহোল্ডার দেখাবে)।

// ---------- সাইটের লেখা (key-value ভান্ডার — settings/site_texts) ----------
$SEED_TEXTS = [
    ['grp' => 'college', 'key' => 'college_name', 'label' => 'কলেজের নাম', 'value' => 'কটিয়াদি সরকারি কলেজ'],
    ['grp' => 'college', 'key' => 'college_name_en', 'label' => 'কলেজের নাম (ইংরেজি)', 'value' => 'Katiadi Government College'],
    ['grp' => 'college', 'key' => 'eiin', 'label' => 'EIIN', 'value' => '110434'],
    ['grp' => 'college', 'key' => 'address', 'label' => 'ঠিকানা', 'value' => 'কটিয়াদি, কিশোরগঞ্জ'],
    ['grp' => 'college', 'key' => 'phone', 'label' => 'ফোন', 'value' => 'তথ্য নেই — কলেজ অফিস থেকে নিশ্চিত করা হয়নি'],
    ['grp' => 'college', 'key' => 'email', 'label' => 'ইমেইল', 'value' => 'তথ্য নেই — কলেজ অফিস থেকে নিশ্চিত করা হয়নি'],
    ['grp' => 'college', 'key' => 'about', 'label' => 'কলেজ পরিচিতি / অ্যাবাউট', 'value' => 'কটিয়াদি সরকারি কলেজ, কিশোরগঞ্জ জেলার কটিয়াদিতে অবস্থিত একটি সরকারি কলেজ (EIIN 110434)। এই পরিচিতিটি নমুনা লেখা — কলেজের আসল ইতিহাস ও পরিচিতি অফিস থেকে পেলে অ্যাডমিন থেকে বদলে নিতে হবে।'],
    ['grp' => 'home', 'key' => 'hero_title', 'label' => 'হিরো শিরোনাম', 'value' => 'কটিয়াদি সরকারি কলেজ'],
    ['grp' => 'home', 'key' => 'hero_subtitle', 'label' => 'হিরো বিবরণ', 'value' => 'EIIN 110434 • কটিয়াদি, কিশোরগঞ্জ — জ্ঞান, শৃঙ্খলা ও সেবায় এগিয়ে চলা'],
    ['grp' => 'home', 'key' => 'hero_image', 'label' => 'হিরো/ব্যানার ছবি', 'value' => ''],
    ['grp' => 'home', 'key' => 'urgent_notice', 'label' => 'জরুরি নোটিশ লাইন (হোমপেজ)', 'value' => ''],
    ['grp' => 'home', 'key' => 'footer_text', 'label' => 'ফুটার লেখা', 'value' => '© কটিয়াদি সরকারি কলেজ, কটিয়াদি, কিশোরগঞ্জ — EIIN 110434'],
    ['grp' => 'admission', 'key' => 'admission_notice', 'label' => 'ভর্তির নোটিশ', 'value' => 'একাদশ শ্রেণিতে ভর্তির বিস্তারিত তথ্য শীঘ্রই জানানো হবে। এটি নমুনা লেখা — আসল ভর্তি বিজ্ঞপ্তি পেলে অ্যাডমিন থেকে বদলে নিন।'],
    ['grp' => 'admission', 'key' => 'admission_instructions', 'label' => 'ভর্তির নির্দেশনা', 'value' => 'অনলাইনে আবেদন, প্রয়োজনীয় কাগজপত্র ও ফি সংক্রান্ত নির্দেশনা এখানে লেখা হবে। এটি নমুনা লেখা।'],
];

// ---------- নোটিশ ----------
$SEED['notices'] = [
    ['id' => 1, 'title' => 'একাদশ শ্রেণির ভর্তি সংক্রান্ত নোটিশ', 'body' => 'একাদশ শ্রেণিতে ভর্তির আবেদন প্রক্রিয়া শীঘ্রই শুরু হবে। বিস্তারিত জানতে কলেজ অফিসে যোগাযোগ করুন। এটি নমুনা নোটিশ।', 'notice_date' => '2026-12-01', 'category' => 'ভর্তি', 'image' => null, 'pinned' => 1, 'published' => 1, 'is_sample' => 1],
    ['id' => 2, 'title' => 'দ্বাদশ শ্রেণির নির্বাচনী পরীক্ষার রুটিন', 'body' => 'দ্বাদশ শ্রেণির নির্বাচনী পরীক্ষার সময়সূচি প্রকাশ করা হয়েছে। পরীক্ষার্থীদের নির্ধারিত সময়ে উপস্থিত থাকতে হবে। এটি নমুনা নোটিশ।', 'notice_date' => '2026-11-28', 'category' => 'পরীক্ষা', 'image' => null, 'pinned' => 0, 'published' => 1, 'is_sample' => 1],
    ['id' => 3, 'title' => 'শীতকালীন ছুটির নোটিশ', 'body' => 'শীতকালীন ছুটি উপলক্ষে কলেজ নির্ধারিত দিন বন্ধ থাকবে। ছুটির পর যথারীতি ক্লাস চলবে। এটি নমুনা নোটিশ।', 'notice_date' => '2026-11-20', 'category' => 'সাধারণ', 'image' => null, 'pinned' => 0, 'published' => 1, 'is_sample' => 1],
];

// ---------- শিক্ষকবৃন্দ (নমুনা নাম — আসল নাম অফিস থেকে নিশ্চিত করতে হবে) ----------
$SEED['teachers'] = [
    ['id' => 1, 'name' => 'মো. রফিকুল ইসলাম', 'designation' => 'অধ্যক্ষ (ভারপ্রাপ্ত)', 'department' => 'প্রশাসন', 'subject' => '', 'phone' => '', 'email' => '', 'photo' => null, 'is_sample' => 1],
    ['id' => 2, 'name' => 'মোসা. ফাতেমা বেগম', 'designation' => 'সহকারী অধ্যাপক', 'department' => 'বাংলা', 'subject' => 'বাংলা', 'phone' => '', 'email' => '', 'photo' => null, 'is_sample' => 1],
    ['id' => 3, 'name' => 'মো. আব্দুল করিম', 'designation' => 'প্রভাষক', 'department' => 'পদার্থবিজ্ঞান', 'subject' => 'পদার্থবিজ্ঞান', 'phone' => '', 'email' => '', 'photo' => null, 'is_sample' => 1],
    ['id' => 4, 'name' => 'মো. জাহাঙ্গীর আলম', 'designation' => 'প্রভাষক', 'department' => 'গণিত', 'subject' => 'গণিত', 'phone' => '', 'email' => '', 'photo' => null, 'is_sample' => 1],
    ['id' => 5, 'name' => 'মোসা. নাসরিন আক্তার', 'designation' => 'প্রভাষক', 'department' => 'ইংরেজি', 'subject' => 'ইংরেজি', 'phone' => '', 'email' => '', 'photo' => null, 'is_sample' => 1],
    ['id' => 6, 'name' => 'মো. শফিকুল ইসলাম', 'designation' => 'প্রভাষক', 'department' => 'হিসাববিজ্ঞান', 'subject' => 'হিসাববিজ্ঞান', 'phone' => '', 'email' => '', 'photo' => null, 'is_sample' => 1],
];

// ---------- ক্লাস রুটিন (একাদশ শ্রেণি, বিজ্ঞান বিভাগ — নমুনা) ----------
$SEED['routine'] = [
    ['id' => 1, 'class_name' => 'একাদশ', 'section' => 'বিজ্ঞান', 'day' => 'শনিবার', 'period' => 1, 'time' => '০৯:০০–০৯:৪৫', 'subject' => 'পদার্থবিজ্ঞান', 'teacher' => 'মো. আব্দুল করিম', 'is_sample' => 1],
    ['id' => 2, 'class_name' => 'একাদশ', 'section' => 'বিজ্ঞান', 'day' => 'শনিবার', 'period' => 2, 'time' => '০৯:৪৫–১০:৩০', 'subject' => 'গণিত', 'teacher' => 'মো. জাহাঙ্গীর আলম', 'is_sample' => 1],
    ['id' => 3, 'class_name' => 'একাদশ', 'section' => 'বিজ্ঞান', 'day' => 'শনিবার', 'period' => 3, 'time' => '১০:৩০–১১:১৫', 'subject' => 'বাংলা', 'teacher' => 'মোসা. ফাতেমা বেগম', 'is_sample' => 1],
    ['id' => 4, 'class_name' => 'একাদশ', 'section' => 'বিজ্ঞান', 'day' => 'শনিবার', 'period' => 4, 'time' => '১১:১৫–১২:০০', 'subject' => 'ইংরেজি', 'teacher' => 'মোসা. নাসরিন আক্তার', 'is_sample' => 1],
    ['id' => 5, 'class_name' => 'একাদশ', 'section' => 'বিজ্ঞান', 'day' => 'রবিবার', 'period' => 1, 'time' => '০৯:০০–০৯:৪৫', 'subject' => 'রসায়ন', 'teacher' => 'মো. আব্দুল করিম', 'is_sample' => 1],
    ['id' => 6, 'class_name' => 'একাদশ', 'section' => 'বিজ্ঞান', 'day' => 'রবিবার', 'period' => 2, 'time' => '০৯:৪৫–১০:৩০', 'subject' => 'জীববিজ্ঞান', 'teacher' => 'মোসা. ফাতেমা বেগম', 'is_sample' => 1],
    ['id' => 7, 'class_name' => 'একাদশ', 'section' => 'মানবিক', 'day' => 'শনিবার', 'period' => 1, 'time' => '০৯:০০–০৯:৪৫', 'subject' => 'বাংলা', 'teacher' => 'মোসা. ফাতেমা বেগম', 'is_sample' => 1],
    ['id' => 8, 'class_name' => 'দ্বাদশ', 'section' => 'ব্যবসায় শিক্ষা', 'day' => 'শনিবার', 'period' => 1, 'time' => '০৯:০০–০৯:৪৫', 'subject' => 'হিসাববিজ্ঞান', 'teacher' => 'মো. শফিকুল ইসলাম', 'is_sample' => 1],
];

// ---------- পরীক্ষার ফলাফল (নমুনা) ----------
$SEED['results'] = [
    ['id' => 1, 'exam_name' => 'নির্বাচনী পরীক্ষা ২০২৬', 'year' => 2026, 'class_name' => 'একাদশ', 'roll' => '১০১', 'student_name' => 'নমুনা শিক্ষার্থী ১', 'gpa' => '৪.৫০', 'grade' => 'A', 'is_sample' => 1],
    ['id' => 2, 'exam_name' => 'নির্বাচনী পরীক্ষা ২০২৬', 'year' => 2026, 'class_name' => 'একাদশ', 'roll' => '১০২', 'student_name' => 'নমুনা শিক্ষার্থী ২', 'gpa' => '৪.০০', 'grade' => 'A', 'is_sample' => 1],
    ['id' => 3, 'exam_name' => 'বার্ষিক পরীক্ষা ২০২৬', 'year' => 2026, 'class_name' => 'দ্বাদশ', 'roll' => '২০১', 'student_name' => 'নমুনা শিক্ষার্থী ৩', 'gpa' => '৫.০০', 'grade' => 'A+', 'is_sample' => 1],
];

// ---------- ভর্তি তথ্য ----------
$SEED['admissions'] = [
    ['id' => 1, 'class_name' => 'একাদশ', 'group_name' => 'বিজ্ঞান', 'seats' => 150, 'last_date' => '2026-12-31', 'fee' => 'তথ্য নেই', 'instructions' => 'অনলাইনে আবেদন করতে হবে। এটি নমুনা তথ্য — আসন সংখ্যা ও ফি অফিস থেকে নিশ্চিত করতে হবে।', 'is_sample' => 1],
    ['id' => 2, 'class_name' => 'একাদশ', 'group_name' => 'মানবিক', 'seats' => 150, 'last_date' => '2026-12-31', 'fee' => 'তথ্য নেই', 'instructions' => 'অনলাইনে আবেদন করতে হবে। এটি নমুনা তথ্য।', 'is_sample' => 1],
    ['id' => 3, 'class_name' => 'একাদশ', 'group_name' => 'ব্যবসায় শিক্ষা', 'seats' => 150, 'last_date' => '2026-12-31', 'fee' => 'তথ্য নেই', 'instructions' => 'অনলাইনে আবেদন করতে হবে। এটি নমুনা তথ্য।', 'is_sample' => 1],
];

// ---------- ইভেন্ট ----------
$SEED['events'] = [
    ['id' => 1, 'title' => 'বার্ষিক ক্রীড়া প্রতিযোগিতা', 'event_date' => '2026-12-20', 'description' => 'কলেজের বার্ষিক ক্রীড়া প্রতিযোগিতা অনুষ্ঠিত হবে। এটি নমুনা ইভেন্ট।', 'image' => null, 'is_sample' => 1],
    ['id' => 2, 'title' => 'বিজ্ঞান মেলা', 'event_date' => '2027-01-15', 'description' => 'শিক্ষার্থীদের বিজ্ঞান প্রকল্প প্রদর্শনী। এটি নমুনা ইভেন্ট।', 'image' => null, 'is_sample' => 1],
];

// ---------- গ্যালারি (ছবি null — অ্যাপে SVG প্লেসহোল্ডার) ----------
$SEED['gallery'] = [
    ['id' => 1, 'title' => 'কলেজ ভবন', 'caption' => 'কলেজের মূল ভবন (নমুনা)', 'image' => null, 'category' => 'ক্যাম্পাস', 'is_sample' => 1],
    ['id' => 2, 'title' => 'শ্রেণিকক্ষ', 'caption' => 'শ্রেণিকক্ষের ভেতর (নমুনা)', 'image' => null, 'category' => 'ক্যাম্পাস', 'is_sample' => 1],
    ['id' => 3, 'title' => 'গ্রন্থাগার', 'caption' => 'কলেজ গ্রন্থাগার (নমুনা)', 'image' => null, 'category' => 'ক্যাম্পাস', 'is_sample' => 1],
    ['id' => 4, 'title' => 'বার্ষিক অনুষ্ঠান', 'caption' => 'সাংস্কৃতিক অনুষ্ঠান (নমুনা)', 'image' => null, 'category' => 'অনুষ্ঠান', 'is_sample' => 1],
];

// settings API-র জন্য: key-value লেখা + ভর্তি তথ্যের সারসংক্ষেপ
$SEED['settings'] = [
    'college_name' => 'কটিয়াদি সরকারি কলেজ',
    'college_name_en' => 'Katiadi Government College',
    'eiin' => '110434',
    'address' => 'কটিয়াদি, কিশোরগঞ্জ',
];

// ---------- ব্যবহারকারী (লগইন) — ডেমো অ্যাকাউন্ট ----------
// পাসওয়ার্ড কখনো plain-text-এ লেখা হয় না — নিচে 'demo123'-এর হ্যাশ।
// ডেমো ছাত্রের রোল ১০১ (একাদশ, বিজ্ঞান) — তার নমুনা ফলাফল/রুটিন মিলবে।
$SEED['users'] = [
    ['id' => 1, 'name' => 'নমুনা ছাত্র', 'email' => 'student@demo.local', 'phone' => '', 'password_hash' => '$2y$10$ppKgMhynaXvEt25jWpvNKOQVeJ/kzXWZdkpaZoVvEkWn5uXwMbn.O', 'role' => 'student', 'class_name' => 'একাদশ', 'section' => 'বিজ্ঞান', 'roll' => '১০১', 'teacher_id' => null, 'active' => 1, 'is_sample' => 1],
    ['id' => 2, 'name' => 'মো. আব্দুল করিম', 'email' => 'teacher@demo.local', 'phone' => '', 'password_hash' => '$2y$10$ppKgMhynaXvEt25jWpvNKOQVeJ/kzXWZdkpaZoVvEkWn5uXwMbn.O', 'role' => 'teacher', 'class_name' => '', 'section' => 'বিজ্ঞান', 'roll' => '', 'teacher_id' => 3, 'active' => 1, 'is_sample' => 1],
    ['id' => 3, 'name' => 'অ্যাডমিন', 'email' => 'admin@katiadicollege.local', 'phone' => '', 'password_hash' => '$2y$10$Spxq0Tfx7TzpYjrRd0/ZFOxpOKZ7Tza/ZZg1Z5Up9/5rkIQfzk.ai', 'role' => 'admin', 'class_name' => '', 'section' => '', 'roll' => '', 'teacher_id' => null, 'active' => 1, 'is_sample' => 0],
];

// ---------- হাজিরা (নমুনা — ডেমো শিক্ষকের জমা দেওয়া হাজিরা এখানে যুক্ত হয়) ----------
$SEED['attendance'] = [
    ['id' => 1, 'att_date' => '2026-12-01', 'class_name' => 'একাদশ', 'section' => 'বিজ্ঞান', 'student_id' => 1, 'present' => 1, 'teacher_id' => 2, 'is_sample' => 1],
    ['id' => 2, 'att_date' => '2026-11-30', 'class_name' => 'একাদশ', 'section' => 'বিজ্ঞান', 'student_id' => 1, 'present' => 0, 'teacher_id' => 2, 'is_sample' => 1],
];
