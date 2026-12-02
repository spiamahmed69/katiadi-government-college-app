<?php
// অ্যাডমিন ড্যাশবোর্ড — সংখ্যা + অপেক্ষমাণ নোটিশ।
require_once __DIR__ . '/lib.php';
require_admin();
$counts = [];
foreach (['notices' => 'নোটিশ', 'teachers' => 'শিক্ষক', 'results' => 'ফলাফল', 'gallery' => 'গ্যালারি ছবি', 'users' => 'ব্যবহারকারী', 'events' => 'ইভেন্ট'] as $e => $label) {
    $counts[$label] = count(list_rows($e));
}
$pending = 0;
foreach (list_rows('notices') as $n) if (empty($n['published'])) $pending++;
admin_head('ড্যাশবোর্ড', 'index.php');
?>
<div class="cards">
<?php foreach ($counts as $label => $n): ?>
<div class="card"><b><?= bn($n) ?></b><span><?= esc($label) ?></span></div>
<?php endforeach; ?>
<div class="card"><b><?= bn($pending) ?></b><span>অনুমোদনের অপেক্ষায় নোটিশ</span></div>
</div>
<?php if ($pending > 0): ?><p class="warn">শিক্ষকের জমা দেওয়া <?= bn($pending) ?>টি নোটিশ অনুমোদনের অপেক্ষায় আছে — <a href="notices.php">নোটিশ পেজে</a> গিয়ে অনুমোদন করুন।</p><?php endif; ?>
<h2>দ্রুত কাজ</h2>
<p><a class="btn gold" href="site-texts.php">সাইটের লেখা বদলান</a>
<a class="btn" href="notices.php">নতুন নোটিশ</a>
<a class="btn" href="users.php">ছাত্র-শিক্ষক অ্যাকাউন্ট</a></p>
<h2>মনে রাখবেন</h2>
<ul>
<li>এখানে বদলালেই অ্যাপের API থেকে নতুন তথ্য আসবে — অ্যাপ আবার বানাতে হবে না।</li>
<li>"নমুনা তথ্য" লেখা রো-গুলো যাচাই করা হয়নি — আসল তথ্য পেলে বদলে নিন।</li>
<li>ডিফল্ট অ্যাডমিন পাসওয়ার্ড (change-me) প্রথম লগইনেই বদলে নিন।</li>
</ul>
<?php admin_foot(); ?>
