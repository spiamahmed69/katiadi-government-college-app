<?php
// অ্যাডমিন লগইন।
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/lib.php';
if (admin_logged_in()) { header('Location: index.php'); exit; }
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (admin_login($_POST['email'] ?? '', $_POST['password'] ?? '')) { header('Location: index.php'); exit; }
    $err = 'ইমেইল বা পাসওয়ার্ড ভুল।';
}
?>
<!DOCTYPE html><html lang="bn"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>অ্যাডমিন লগইন — কটিয়াদি সরকারি কলেজ</title>
<link rel="stylesheet" href="admin.css"></head>
<body><div class="login-box">
<h1>কটিয়াদি সরকারি কলেজ</h1>
<p style="text-align:center;color:#5A647A">অ্যাডমিন প্যানেল — EIIN 110434</p>
<?php if ($err): ?><p class="msg error"><?= esc($err) ?></p><?php endif; ?>
<form method="post" class="form">
<label>ইমেইল<input type="email" name="email" required></label>
<label>পাসওয়ার্ড<input type="password" name="password" required></label>
<button class="btn gold" type="submit">লগইন করুন</button>
</form>
<p style="font-size:13px;color:#5A647A">ডিফল্ট অ্যাডমিন: admin@katiadicollege.local / change-me — প্রথম লগইনের পরপরই পাসওয়ার্ড বদলে নিন (ছাত্র-শিক্ষক পেজ থেকে)।</p>
</div></body></html>
