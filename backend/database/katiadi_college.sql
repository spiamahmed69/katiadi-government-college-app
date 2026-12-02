-- কটিয়াদি সরকারি কলেজ — MySQL স্কিমা + নমুনা ডেটা
-- InfinityFree-তে নতুন ডেটাবেজ বানিয়ে phpMyAdmin থেকে এই ফাইল ইমপোর্ট করুন।
-- ⚠️ নাম, ফোন, ইমেইল, ফলাফলসহ সব নমুনা ডেটায় is_sample=1 — আসল তথ্য
-- পেলে অ্যাডমিন প্যানেল থেকে বদলে নিন। ডেমো লগইনের পাসওয়ার্ড demo123
-- (হ্যাশ আকারে আছে), প্রথমে বদলে নিন। অ্যাডমিনের ডিফল্ট পাসওয়ার্ড change-me।
SET NAMES utf8mb4;
SET time_zone = '+00:00';

CREATE TABLE IF NOT EXISTS settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  grp VARCHAR(50) NOT NULL DEFAULT '',
  `key` VARCHAR(100) NOT NULL UNIQUE,
  value TEXT NOT NULL DEFAULT '',
  label VARCHAR(200) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS notices (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  body TEXT NOT NULL DEFAULT '',
  notice_date DATE NOT NULL,
  category VARCHAR(50) NOT NULL DEFAULT 'সাধারণ',
  image VARCHAR(500) NULL,
  pinned TINYINT(1) NOT NULL DEFAULT 0,
  published TINYINT(1) NOT NULL DEFAULT 1,
  submitted_by INT NULL,
  is_sample TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS teachers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  designation VARCHAR(150) NOT NULL DEFAULT '',
  department VARCHAR(100) NOT NULL DEFAULT '',
  subject VARCHAR(100) NOT NULL DEFAULT '',
  phone VARCHAR(50) NOT NULL DEFAULT '',
  email VARCHAR(150) NOT NULL DEFAULT '',
  photo VARCHAR(500) NULL,
  is_sample TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS routine (
  id INT AUTO_INCREMENT PRIMARY KEY,
  class_name VARCHAR(50) NOT NULL,
  section VARCHAR(50) NOT NULL,
  day VARCHAR(20) NOT NULL,
  period INT NOT NULL DEFAULT 1,
  time VARCHAR(50) NOT NULL DEFAULT '',
  subject VARCHAR(100) NOT NULL,
  teacher VARCHAR(150) NOT NULL DEFAULT '',
  is_sample TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS results (
  id INT AUTO_INCREMENT PRIMARY KEY,
  exam_name VARCHAR(150) NOT NULL,
  year INT NOT NULL,
  class_name VARCHAR(50) NOT NULL,
  roll VARCHAR(20) NOT NULL,
  student_name VARCHAR(150) NOT NULL,
  gpa VARCHAR(10) NOT NULL DEFAULT '',
  grade VARCHAR(5) NOT NULL DEFAULT '',
  is_sample TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS admissions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  class_name VARCHAR(50) NOT NULL,
  group_name VARCHAR(50) NOT NULL,
  seats INT NOT NULL DEFAULT 0,
  last_date DATE NULL,
  fee VARCHAR(100) NOT NULL DEFAULT '',
  instructions TEXT NOT NULL DEFAULT '',
  is_sample TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  event_date DATE NULL,
  description TEXT NOT NULL DEFAULT '',
  image VARCHAR(500) NULL,
  is_sample TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS gallery (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  caption VARCHAR(255) NOT NULL DEFAULT '',
  image VARCHAR(500) NULL,
  category VARCHAR(50) NOT NULL DEFAULT 'ক্যাম্পাস',
  is_sample TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  phone VARCHAR(50) NOT NULL DEFAULT '',
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('student','teacher','admin') NOT NULL DEFAULT 'student',
  class_name VARCHAR(50) NOT NULL DEFAULT '',
  section VARCHAR(50) NOT NULL DEFAULT '',
  roll VARCHAR(20) NOT NULL DEFAULT '',
  teacher_id INT NULL,
  api_token VARCHAR(64) NULL,
  token_expires DATETIME NULL,
  active TINYINT(1) NOT NULL DEFAULT 1,
  is_sample TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS attendance (
  id INT AUTO_INCREMENT PRIMARY KEY,
  att_date DATE NOT NULL,
  class_name VARCHAR(50) NOT NULL,
  section VARCHAR(50) NOT NULL,
  student_id INT NOT NULL,
  present TINYINT(1) NOT NULL DEFAULT 1,
  teacher_id INT NOT NULL,
  is_sample TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- সাইটের লেখা (settings) ----------
INSERT INTO settings (grp, `key`, value, label) VALUES
('college','college_name','কটিয়াদি সরকারি কলেজ','কলেজের নাম'),
('college','college_name_en','Katiadi Government College','কলেজের নাম (ইংরেজি)'),
('college','eiin','110434','EIIN'),
('college','address','কটিয়াদি, কিশোরগঞ্জ','ঠিকানা'),
('college','phone','তথ্য নেই — কলেজ অফিস থেকে নিশ্চিত করা হয়নি','ফোন'),
('college','email','তথ্য নেই — কলেজ অফিস থেকে নিশ্চিত করা হয়নি','ইমেইল'),
('college','about','কটিয়াদি সরকারি কলেজ, কিশোরগঞ্জ জেলার কটিয়াদিতে অবস্থিত একটি সরকারি কলেজ (EIIN 110434)। এই পরিচিতিটি নমুনা লেখা — কলেজের আসল ইতিহাস ও পরিচিতি অফিস থেকে পেলে অ্যাডমিন থেকে বদলে নিতে হবে।','কলেজ পরিচিতি / অ্যাবাউট'),
('home','hero_title','কটিয়াদি সরকারি কলেজ','হিরো শিরোনাম'),
('home','hero_subtitle','EIIN 110434 • কটিয়াদি, কিশোরগঞ্জ — জ্ঞান, শৃঙ্খলা ও সেবায় এগিয়ে চলা','হিরো বিবরণ'),
('home','hero_image','','হিরো/ব্যানার ছবি'),
('home','urgent_notice','','জরুরি নোটিশ লাইন (হোমপেজ)'),
('home','footer_text','© কটিয়াদি সরকারি কলেজ, কটিয়াদি, কিশোরগঞ্জ — EIIN 110434','ফুটার লেখা'),
('admission','admission_notice','একাদশ শ্রেণিতে ভর্তির বিস্তারিত তথ্য শীঘ্রই জানানো হবে। এটি নমুনা লেখা — আসল ভর্তি বিজ্ঞপ্তি পেলে অ্যাডমিন থেকে বদলে নিন।','ভর্তির নোটিশ'),
('admission','admission_instructions','অনলাইনে আবেদন, প্রয়োজনীয় কাগজপত্র ও ফি সংক্রান্ত নির্দেশনা এখানে লেখা হবে। এটি নমুনা লেখা।','ভর্তির নির্দেশনা');

-- ---------- নমুনা ডেটা ----------
INSERT INTO notices (title, body, notice_date, category, pinned, published, is_sample) VALUES
('একাদশ শ্রেণির ভর্তি সংক্রান্ত নোটিশ','একাদশ শ্রেণিতে ভর্তির আবেদন প্রক্রিয়া শীঘ্রই শুরু হবে। বিস্তারিত জানতে কলেজ অফিসে যোগাযোগ করুন। এটি নমুনা নোটিশ।','2026-12-01','ভর্তি',1,1,1),
('দ্বাদশ শ্রেণির নির্বাচনী পরীক্ষার রুটিন','দ্বাদশ শ্রেণির নির্বাচনী পরীক্ষার সময়সূচি প্রকাশ করা হয়েছে। পরীক্ষার্থীদের নির্ধারিত সময়ে উপস্থিত থাকতে হবে। এটি নমুনা নোটিশ।','2026-11-28','পরীক্ষা',0,1,1),
('শীতকালীন ছুটির নোটিশ','শীতকালীন ছুটি উপলক্ষে কলেজ নির্ধারিত দিন বন্ধ থাকবে। ছুটির পর যথারীতি ক্লাস চলবে। এটি নমুনা নোটিশ।','2026-11-20','সাধারণ',0,1,1);

INSERT INTO teachers (name, designation, department, subject, is_sample) VALUES
('মো. রফিকুল ইসলাম','অধ্যক্ষ (ভারপ্রাপ্ত)','প্রশাসন','',1),
('মোসা. ফাতেমা বেগম','সহকারী অধ্যাপক','বাংলা','বাংলা',1),
('মো. আব্দুল করিম','প্রভাষক','পদার্থবিজ্ঞান','পদার্থবিজ্ঞান',1),
('মো. জাহাঙ্গীর আলম','প্রভাষক','গণিত','গণিত',1),
('মোসা. নাসরিন আক্তার','প্রভাষক','ইংরেজি','ইংরেজি',1),
('মো. শফিকুল ইসলাম','প্রভাষক','হিসাববিজ্ঞান','হিসাববিজ্ঞান',1);

INSERT INTO routine (class_name, section, day, period, time, subject, teacher, is_sample) VALUES
('একাদশ','বিজ্ঞান','শনিবার',1,'০৯:০০–০৯:৪৫','পদার্থবিজ্ঞান','মো. আব্দুল করিম',1),
('একাদশ','বিজ্ঞান','শনিবার',2,'০৯:৪৫–১০:৩০','গণিত','মো. জাহাঙ্গীর আলম',1),
('একাদশ','বিজ্ঞান','শনিবার',3,'১০:৩০–১১:১৫','বাংলা','মোসা. ফাতেমা বেগম',1),
('একাদশ','বিজ্ঞান','শনিবার',4,'১১:১৫–১২:০০','ইংরেজি','মোসা. নাসরিন আক্তার',1),
('একাদশ','বিজ্ঞান','রবিবার',1,'০৯:০০–০৯:৪৫','রসায়ন','মো. আব্দুল করিম',1),
('একাদশ','বিজ্ঞান','রবিবার',2,'০৯:৪৫–১০:৩০','জীববিজ্ঞান','মোসা. ফাতেমা বেগম',1),
('একাদশ','মানবিক','শনিবার',1,'০৯:০০–০৯:৪৫','বাংলা','মোসা. ফাতেমা বেগম',1),
('দ্বাদশ','ব্যবসায় শিক্ষা','শনিবার',1,'০৯:০০–০৯:৪৫','হিসাববিজ্ঞান','মো. শফিকুল ইসলাম',1);

INSERT INTO results (exam_name, year, class_name, roll, student_name, gpa, grade, is_sample) VALUES
('নির্বাচনী পরীক্ষা ২০২৬',2026,'একাদশ','১০১','নমুনা শিক্ষার্থী ১','৪.৫০','A',1),
('নির্বাচনী পরীক্ষা ২০২৬',2026,'একাদশ','১০২','নমুনা শিক্ষার্থী ২','৪.০০','A',1),
('বার্ষিক পরীক্ষা ২০২৬',2026,'দ্বাদশ','২০১','নমুনা শিক্ষার্থী ৩','৫.০০','A+',1);

INSERT INTO admissions (class_name, group_name, seats, last_date, fee, instructions, is_sample) VALUES
('একাদশ','বিজ্ঞান',150,'2026-12-31','তথ্য নেই','অনলাইনে আবেদন করতে হবে। এটি নমুনা তথ্য — আসন সংখ্যা ও ফি অফিস থেকে নিশ্চিত করতে হবে।',1),
('একাদশ','মানবিক',150,'2026-12-31','তথ্য নেই','অনলাইনে আবেদন করতে হবে। এটি নমুনা তথ্য।',1),
('একাদশ','ব্যবসায় শিক্ষা',150,'2026-12-31','তথ্য নেই','অনলাইনে আবেদন করতে হবে। এটি নমুনা তথ্য।',1);

INSERT INTO events (title, event_date, description, is_sample) VALUES
('বার্ষিক ক্রীড়া প্রতিযোগিতা','2026-12-20','কলেজের বার্ষিক ক্রীড়া প্রতিযোগিতা অনুষ্ঠিত হবে। এটি নমুনা ইভেন্ট।',1),
('বিজ্ঞান মেলা','2027-01-15','শিক্ষার্থীদের বিজ্ঞান প্রকল্প প্রদর্শনী। এটি নমুনা ইভেন্ট।',1);

INSERT INTO gallery (title, caption, category, is_sample) VALUES
('কলেজ ভবন','কলেজের মূল ভবন (নমুনা)','ক্যাম্পাস',1),
('শ্রেণিকক্ষ','শ্রেণিকক্ষের ভেতর (নমুনা)','ক্যাম্পাস',1),
('গ্রন্থাগার','কলেজ গ্রন্থাগার (নমুনা)','ক্যাম্পাস',1),
('বার্ষিক অনুষ্ঠান','সাংস্কৃতিক অনুষ্ঠান (নমুনা)','অনুষ্ঠান',1);

-- ডেমো ব্যবহারকারী: পাসওয়ার্ড demo123 (হ্যাশ); অ্যাডমিন: change-me (হ্যাশ)।
-- প্রথম লগইনের পরপরই দুটো পাসওয়ার্ডই বদলে নিন।
INSERT INTO users (name, email, password_hash, role, class_name, section, roll, teacher_id, is_sample) VALUES
('নমুনা ছাত্র','student@demo.local','$2y$10$ppKgMhynaXvEt25jWpvNKOQVeJ/kzXWZdkpaZoVvEkWn5uXwMbn.O','student','একাদশ','বিজ্ঞান','১০১',NULL,1),
('মো. আব্দুল করিম','teacher@demo.local','$2y$10$ppKgMhynaXvEt25jWpvNKOQVeJ/kzXWZdkpaZoVvEkWn5uXwMbn.O','teacher','','বিজ্ঞান','',3,1),
('অ্যাডমিন','admin@katiadicollege.local','$2y$10$Spxq0Tfx7TzpYjrRd0/ZFOxpOKZ7Tza/ZZg1Z5Up9/5rkIQfzk.ai','admin','','','',NULL,0);

INSERT INTO attendance (att_date, class_name, section, student_id, present, teacher_id, is_sample) VALUES
('2026-12-01','একাদশ','বিজ্ঞান',1,1,2,1),
('2026-11-30','একাদশ','বিজ্ঞান',1,0,2,1);
