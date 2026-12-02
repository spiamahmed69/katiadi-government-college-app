<?php
// কটিয়াদি সরকারি কলেজ — ব্যাকএন্ড কনফিগ।
//
// ⚠️ এই ফাইলে আসল কোনো তথ্য নেই। লাইভ সার্ভারে (InfinityFree) এই ফাইলটি
// খুলে DB_HOST/DB_USER/DB_PASS/DB_NAME এবং IMGBB_API_KEY-এর মান বসাতে হবে।
// ImgBB চাবির মান কখনো GitHub রেপো, README, SQL বা চ্যাটে লিখবে না।
// লাইভ config.php কখনো zip/আপলোড দিয়ে ওভাররাইট করবে না।

define('DB_HOST', '');   // লাইভে: InfinityFree MySQL হোস্ট (যেমন sqlXXX.epizy.com)
define('DB_USER', '');   // লাইভে: InfinityFree MySQL ইউজারনেম
define('DB_PASS', '');   // লাইভে: InfinityFree MySQL পাসওয়ার্ড
define('DB_NAME', '');   // লাইভে: InfinityFree MySQL ডেটাবেজ নাম

// ImgBB API চাবি — শুধু লাইভ সার্ভারের এই ফাইলে থাকবে। খালি থাকলে
// ছবি আপলোড backend/uploads/ ফোল্ডারে ফলব্যাক হিসেবে সংরক্ষিত হবে।
define('IMGBB_API_KEY', '');

// ডিফল্ট অ্যাডমিন — প্রথম লগইনের পরপরই পাসওয়ার্ড বদলে নিতে হবে।
define('ADMIN_EMAIL', 'admin@katiadicollege.local');
// নিচের হ্যাশটি 'change-me' পাসওয়ার্ডের — হ্যাশ, আসল পাসওয়ার্ড নয়।
define('ADMIN_PASS_HASH', '$2y$10$Spxq0Tfx7TzpYjrRd0/ZFOxpOKZ7Tza/ZZg1Z5Up9/5rkIQfzk.ai');

define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('API_BASE_HINT', 'https://spproject.great-site.net/katiadi-government-college/api/');
