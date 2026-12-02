<?php
// কটিয়াদি সরকারি কলেজ — ব্যাকএন্ড পরিচিতি পাতা।
header('Content-Type: text/html; charset=utf-8');
require_once __DIR__ . '/db.php';
?>
<!DOCTYPE html><html lang="bn"><head><meta charset="utf-8"><title>কটিয়াদি সরকারি কলেজ — API</title>
<style>body{font-family:"Hind Siliguri",system-ui,sans-serif;max-width:720px;margin:40px auto;padding:0 16px;color:#213549}h1{color:#0B115E}a{color:#0B115E}code{background:#EEF2F7;padding:2px 6px;border-radius:4px}</style></head>
<body>
<h1>কটিয়াদি সরকারি কলেজ — ব্যাকএন্ড</h1>
<p>EIIN 110434 • কটিয়াদি, কিশোরগঞ্জ</p>
<p>অবস্থা: <?= is_demo() ? 'ডেমো মোড (ডেটাবেজ সংযুক্ত হয়নি — নমুনা ডেটা দেখানো হচ্ছে)' : 'লাইভ (ডেটাবেজ সংযুক্ত)' ?></p>
<h2>JSON API</h2>
<ul>
<li><code>api/settings.php</code> — সাইটের লেখা</li>
<li><code>api/notices.php</code> — নোটিশ</li>
<li><code>api/routine.php</code> — ক্লাস রুটিন</li>
<li><code>api/results.php</code> — ফলাফল খোঁজা</li>
<li><code>api/teachers.php</code> — শিক্ষকবৃন্দ</li>
<li><code>api/events.php</code> — ইভেন্ট</li>
<li><code>api/gallery.php</code> — গ্যালারি</li>
<li><code>api/auth.php</code> (POST) — লগইন</li>
<li><code>api/my-results.php</code> — নিজের ফলাফল (টোকেন)</li>
<li><code>api/my-routine.php</code> — নিজের রুটিন (টোকেন)</li>
<li><code>api/attendance.php</code> — হাজিরা (শিক্ষক টোকেন)</li>
<li><code>api/teacher-notice.php</code> (POST) — শিক্ষকের নোটিশ জমা</li>
</ul>
<p><a href="admin/">অ্যাডমিন প্যানেল</a></p>
</body></html>
