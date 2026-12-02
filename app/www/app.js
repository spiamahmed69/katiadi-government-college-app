/* কটিয়াদি সরকারি কলেজ অ্যাপ — API থেকে লাইভ ডেটা, অফলাইনে বান্ডেল করা
   নমুনা ডেটা/ক্যাশ। প্রতিবার খোলার সময় API রিফ্রেশ হয় — অ্যাডমিনে
   বদলালেই নতুন তথ্য আসে, অ্যাপ আবার বানাতে হয় না।
   v1.0.2: ধীর নেটওয়ার্কে অফলাইন দেখাতো বলে টাইমআউট ৯ → ৩০ সেকেন্ড,
   প্রতিটি কলে ১ বার রিট্রাই, আর অফলাইন বারে "আবার চেষ্টা করুন" বোতাম। */
var API_BASE = 'https://spproject.great-site.net/katiadi-government-college/api/';
var CACHE_KEY = 'kgc_cache_v1';
var AUTH_KEY = 'kgc_auth_v1';
var state = { route: 'home', data: null, source: 'sample', settings: {}, offline: false };
var DAYS = ['শনিবার', 'রবিবার', 'সোমবার', 'মঙ্গলবার', 'বুধবার', 'বৃহস্পতিবার'];

function $(s) { return document.querySelector(s); }
function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
function sampleBadge(item) { return (item && item.is_sample) ? '<span class="badge">নমুনা তথ্য</span>' : ''; }
function imgOrPh(url, label) {
  if (url) return '<img src="' + esc(url) + '" alt="' + esc(label || '') + '" loading="lazy" onerror="this.outerHTML=window.__ph(\'' + esc(label || 'ছবি') + '\')">';
  return ph(label || 'ছবি');
}
function ph(label) {
  return '<div class="ph"><svg viewBox="0 0 24 24" width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="9" cy="9" r="2"/><path d="M21 15l-5-5L5 21"/></svg></div>';
}
window.__ph = function (label) { return ph(label); };

/* ---------- ডেটা লোড ---------- */
function loadCache() {
  try { var c = JSON.parse(localStorage.getItem(CACHE_KEY) || 'null'); if (c && c.data) { state.data = c.data; state.settings = c.settings || {}; state.source = c.source || 'sample'; } } catch (e) {}
}
function saveCache() {
  try { localStorage.setItem(CACHE_KEY, JSON.stringify({ data: state.data, settings: state.settings, source: state.source, at: Date.now() })); } catch (e) {}
}
function apiFetch(path, opts, attempt) {
  opts = opts || {};
  attempt = attempt || 0;
  var ctrl = new AbortController();
  var t = setTimeout(function () { ctrl.abort(); }, 30000);
  var headers = { 'Content-Type': 'application/json' };
  var auth = getAuth();
  if (auth && auth.token) headers['Authorization'] = 'Bearer ' + auth.token;
  return fetch(API_BASE + path, { method: opts.method || 'GET', headers: headers, body: opts.body ? JSON.stringify(opts.body) : undefined, signal: ctrl.signal })
    .then(function (r) { clearTimeout(t); return r.json().then(function (j) { return { status: r.status, json: j }; }); })
    .catch(function (e) {
      clearTimeout(t);
      if (attempt < 1) {
        return new Promise(function (res) { setTimeout(res, 1500); })
          .then(function () { return apiFetch(path, opts, attempt + 1); });
      }
      throw e;
    });
}
function refreshAll() {
  var paths = ['settings', 'notices', 'routine', 'results', 'teachers', 'events', 'gallery'];
  var done = 0, live = false;
  setStatus('তথ্য হালনাগাদ হচ্ছে…');
  return Promise.all(paths.map(function (p) {
    return apiFetch(p + '.php').then(function (r) {
      var j = r.json;
      if (p === 'settings') { state.settings = j.data || {}; if (j.admissions) state.data.admissions = j.admissions; }
      else if (j.data) state.data[p] = j.data;
      if (j.source === 'live') live = true;
      done++;
    }).catch(function () {});
  })).then(function () {
    state.source = live ? 'live' : state.source;
    state.offline = done === 0;
    if (done > 0) saveCache();
    setStatus(state.offline ? 'অফলাইন — সংরক্ষিত/নমুনা তথ্য দেখানো হচ্ছে' : (live ? '' : 'নমুনা তথ্য দেখানো হচ্ছে — লাইভ সার্ভারে এখনো ডেটাবেজ সংযুক্ত হয়নি'), state.offline);
    render();
  });
}
function setStatus(msg, retry) {
  var bar = $('#statusBar');
  if (!msg) { bar.hidden = true; return; }
  bar.hidden = false;
  if (retry) {
    bar.innerHTML = '';
    bar.appendChild(document.createTextNode(msg + ' '));
    var b = document.createElement('button');
    b.className = 'retry-btn';
    b.type = 'button';
    b.textContent = 'আবার চেষ্টা করুন';
    b.onclick = function () { refreshAll(); };
    bar.appendChild(b);
  } else {
    bar.textContent = msg;
  }
}
function getAuth() { try { return JSON.parse(localStorage.getItem(AUTH_KEY) || 'null'); } catch (e) { return null; } }
function setAuth(a) { if (a) localStorage.setItem(AUTH_KEY, JSON.stringify(a)); else localStorage.removeItem(AUTH_KEY); }

/* ---------- আইকন ---------- */
var IC = {
  home: '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5L12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/></svg>',
  notice: '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 8a6 6 0 1 0-12 0c0 7-3 8-3 8h18s-3-1-3-8"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/></svg>',
  routine: '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>',
  result: '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M22 10L12 5 2 10l10 5 10-5z"/><path d="M6 12v5c0 1.5 2.7 3 6 3s6-1.5 6-3v-5"/></svg>',
  menu: '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>',
  user: '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6 8-6s8 2 8 6"/></svg>',
  teacher: '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M17 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9.5" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.9M15.5 3.1a4 4 0 0 1 0 7.8"/></svg>',
  admission: '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M9 13h6M9 17h6"/></svg>',
  gallery: '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="9" cy="9" r="2"/><path d="M21 15l-5-5L5 21"/></svg>',
  contact: '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.13.96.36 1.9.7 2.8a2 2 0 0 1-.45 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.45c.9.34 1.84.57 2.8.7A2 2 0 0 1 22 16.9z"/></svg>',
  about: '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>'
};

/* ---------- রেন্ডার ---------- */
var NAV = [['home', 'হোম', 'home'], ['notices', 'নোটিশ', 'notice'], ['routine', 'রুটিন', 'routine'], ['results', 'ফলাফল', 'result'], ['menu', 'আরও', 'menu']];
function renderNav() {
  $('#bottomnav').innerHTML = NAV.map(function (n) {
    return '<button data-route="' + n[0] + '" class="' + (state.route === n[0] ? 'active' : '') + '">' + IC[n[2]] + esc(n[1]) + '</button>';
  }).join('');
  document.querySelectorAll('#bottomnav button').forEach(function (b) {
    b.addEventListener('click', function () { go(b.getAttribute('data-route')); });
  });
}
function go(route) { state.route = route; render(); window.scrollTo(0, 0); }
function sourceNote() {
  return state.source === 'live'
    ? '<p class="meta">লাইভ তথ্য <span class="badge live">লাইভ</span></p>'
    : '<p class="meta">নমুনা তথ্য দেখানো হচ্ছে — কলেজ অফিস থেকে আসল তথ্য পেলে অ্যাডমিন থেকে বদলে নেওয়া হবে।</p>';
}
function render() {
  renderNav();
  var v = $('#view');
  var s = state.settings || {};
  if (s.college_name) $('#collegeName').textContent = s.college_name;
  var fn = { home: viewHome, notices: viewNotices, routine: viewRoutine, results: viewResults, teachers: viewTeachers, admission: viewAdmission, gallery: viewGallery, contact: viewContact, about: viewAbout, menu: viewMenu, login: viewLogin, dashboard: viewDashboard, attendance: viewAttendance, submitNotice: viewSubmitNotice }[state.route] || viewHome;
  v.innerHTML = fn();
  bindView(v);
}
function viewHome() {
  var s = state.settings, d = state.data;
  var notices = (d.notices || []).slice(0, 3);
  var html = '<section class="hero"><h2>' + esc(s.hero_title || 'কটিয়াদি সরকারি কলেজ') + '</h2><p>' + esc(s.hero_subtitle || 'EIIN 110434 • কটিয়াদি, কিশোরগঞ্জ') + '</p>';
  if (s.hero_image) html += '<img class="hero-img" src="' + esc(s.hero_image) + '" alt="কলেজের ছবি">';
  html += '</section>';
  if (s.urgent_notice) html += '<div class="urgent"><b>জরুরি নোটিশ:</b> ' + esc(s.urgent_notice) + '</div>';
  var auth = getAuth();
  html += '<div class="card"><h3>' + (auth ? 'স্বাগতম, ' + esc(auth.user.name) : 'ছাত্র / শিক্ষক লগইন') + '</h3><p class="meta">' + (auth ? 'ভূমিকা: ' + (auth.user.role === 'student' ? 'ছাত্র' : auth.user.role === 'teacher' ? 'শিক্ষক' : 'অ্যাডমিন') + ' • ' + esc(auth.user.email) : 'লগইন করলে নিজের ফলাফল, রুটিন ও হাজিরা দেখা যাবে।') + '</p><button class="btn" data-go="' + (auth ? 'dashboard' : 'login') + '">' + (auth ? 'আমার ড্যাশবোর্ড' : 'লগইন করুন') + '</button></div>';
  html += '<div class="grid">'
    + '<div class="tile" data-go="notices">' + IC.notice + '<span>নোটিশ</span></div>'
    + '<div class="tile" data-go="routine">' + IC.routine + '<span>ক্লাস রুটিন</span></div>'
    + '<div class="tile" data-go="results">' + IC.result + '<span>ফলাফল</span></div>'
    + '<div class="tile" data-go="teachers">' + IC.teacher + '<span>শিক্ষকবৃন্দ</span></div>'
    + '<div class="tile" data-go="admission">' + IC.admission + '<span>ভর্তি তথ্য</span></div>'
    + '<div class="tile" data-go="gallery">' + IC.gallery + '<span>গ্যালারি</span></div>'
    + '</div>';
  html += '<h3 style="color:#0B115E;margin:18px 0 8px">সাম্প্রতিক নোটিশ</h3>';
  html += notices.length ? notices.map(noticeCard).join('') : '<p class="empty">কোনো নোটিশ নেই।</p>';
  html += sourceNote() + '<footer class="foot">' + esc(s.footer_text || '© কটিয়াদি সরকারি কলেজ, কটিয়াদি, কিশোরগঞ্জ — EIIN 110434') + '</footer>';
  return html;
}
function noticeCard(n) {
  return '<div class="card"><h3>' + esc(n.title) + sampleBadge(n) + (n.pinned ? ' <span class="badge">পিন</span>' : '') + '</h3>'
    + '<p class="meta">' + esc(n.notice_date || '') + ' • ' + esc(n.category || '') + '</p><p>' + esc(n.body || '') + '</p>'
    + (n.image ? imgOrPh(n.image, n.title) : '') + '</div>';
}
function viewNotices() {
  var list = state.data.notices || [];
  return '<h2 style="color:#0B115E">নোটিশ</h2>' + sourceNote()
    + (list.length ? list.map(noticeCard).join('') : '<p class="empty">কোনো নোটিশ নেই।</p>');
}
function viewRoutine() {
  var rows = state.data.routine || [];
  var f = state._rf || { cls: '', sec: '', day: '' };
  var filtered = rows.filter(function (r) {
    return (!f.cls || r.class_name === f.cls) && (!f.sec || r.section === f.sec) && (!f.day || r.day === f.day);
  });
  var opt = function (list, cur, all) { return '<option value="">' + all + '</option>' + list.map(function (x) { return '<option' + (cur === x ? ' selected' : '') + '>' + esc(x) + '</option>'; }).join(''); };
  var html = '<h2 style="color:#0B115E">ক্লাস রুটিন</h2>' + sourceNote()
    + '<div class="form"><label>শ্রেণি</label><select id="fCls">' + opt(['একাদশ', 'দ্বাদশ'], f.cls, 'সব শ্রেণি') + '</select>'
    + '<label>বিভাগ</label><select id="fSec">' + opt(['বিজ্ঞান', 'মানবিক', 'ব্যবসায় শিক্ষা'], f.sec, 'সব বিভাগ') + '</select>'
    + '<label>দিন</label><select id="fDay">' + opt(DAYS, f.day, 'সব দিন') + '</select></div>';
  if (!filtered.length) return html + '<p class="empty">এই ফিল্টারে কোনো রুটিন নেই।</p>';
  html += '<table class="tbl"><tr><th>দিন</th><th>পিরিয়ড</th><th>বিষয়</th><th>শিক্ষক</th></tr>'
    + filtered.map(function (r) { return '<tr><td>' + esc(r.day) + '<br><span class="meta">' + esc(r.class_name) + ' • ' + esc(r.section) + '</span></td><td>' + esc(r.period) + '<br><span class="meta">' + esc(r.time || '') + '</span></td><td>' + esc(r.subject) + sampleBadge(r) + '</td><td>' + esc(r.teacher || '') + '</td></tr>'; }).join('') + '</table>';
  return html;
}
function viewResults() {
  var html = '<h2 style="color:#0B115E">পরীক্ষার ফলাফল</h2>' + sourceNote()
    + '<div class="form"><label>রোল নম্বর</label><input id="resRoll" type="text" placeholder="যেমন: ১০১">'
    + '<label>পরীক্ষা</label><input id="resExam" type="text" placeholder="যেমন: নির্বাচনী পরীক্ষা ২০২৬">'
    + '<button class="btn block" id="resSearch">খুঁজুন</button>'
    + '<p class="meta">লগইন করা ছাত্র ড্যাশবোর্ড থেকে নিজের সব ফলাফল দেখতে পারবে।</p></div><div id="resOut"></div>';
  return html;
}
function viewTeachers() {
  var list = state.data.teachers || [];
  return '<h2 style="color:#0B115E">শিক্ষকবৃন্দ</h2>' + sourceNote()
    + (list.length ? list.map(function (t) {
      return '<div class="card"><div class="teacher">' + (t.photo ? '<img src="' + esc(t.photo) + '" alt="">' : '<div class="avatar">' + esc((t.name || '?').trim().charAt(0)) + '</div>')
        + '<div><h3>' + esc(t.name) + sampleBadge(t) + '</h3><p>' + esc(t.designation || '') + '</p><p class="meta">' + esc(t.department || '') + (t.subject ? ' • ' + esc(t.subject) : '') + '</p>'
        + (t.phone ? '<p class="meta">ফোন: ' + esc(t.phone) + '</p>' : '') + (t.email ? '<p class="meta">ইমেইল: ' + esc(t.email) + '</p>' : '') + '</div></div></div>';
    }).join('') : '<p class="empty">কোনো শিক্ষকের তথ্য নেই।</p>');
}
function viewAdmission() {
  var s = state.settings, list = state.data.admissions || [];
  var html = '<h2 style="color:#0B115E">ভর্তি তথ্য</h2>' + sourceNote()
    + '<div class="card"><h3>ভর্তির নোটিশ</h3><p>' + esc(s.admission_notice || '') + '</p></div>'
    + '<div class="card"><h3>নির্দেশনা</h3><p>' + esc(s.admission_instructions || '') + '</p></div>';
  html += list.length ? list.map(function (a) {
    return '<div class="card"><h3>' + esc(a.class_name) + ' — ' + esc(a.group_name) + sampleBadge(a) + '</h3>'
      + '<p>আসন: ' + esc(a.seats) + ' • শেষ তারিখ: ' + esc(a.last_date || '') + ' • ফি: ' + esc(a.fee || '') + '</p><p>' + esc(a.instructions || '') + '</p></div>';
  }).join('') : '<p class="empty">ভর্তির তথ্য এখনো দেওয়া হয়নি।</p>';
  return html;
}
function viewGallery() {
  var list = state.data.gallery || [];
  return '<h2 style="color:#0B115E">গ্যালারি</h2>' + sourceNote()
    + '<div class="gallery-grid">' + (list.length ? list.map(function (g) {
      return '<div class="gitem">' + imgOrPh(g.image, g.title) + '<p><b>' + esc(g.title) + '</b>' + sampleBadge(g) + '<br><span class="meta">' + esc(g.caption || '') + ' • ' + esc(g.category || '') + '</span></p></div>';
    }).join('') : '<p class="empty">গ্যালারিতে এখনো ছবি নেই।</p>') + '</div>';
}
function viewContact() {
  var s = state.settings;
  return '<h2 style="color:#0B115E">যোগাযোগ</h2>'
    + '<div class="card"><h3>' + esc(s.college_name || 'কটিয়াদি সরকারি কলেজ') + '</h3>'
    + '<p>ঠিকানা: ' + esc(s.address || 'কটিয়াদি, কিশোরগঞ্জ') + '</p>'
    + '<p>EIIN: ' + esc(s.eiin || '110434') + '</p>'
    + '<p>ফোন: ' + esc(s.phone || 'তথ্য নেই') + '</p>'
    + '<p>ইমেইল: ' + esc(s.email || 'তথ্য নেই') + '</p></div>'
    + '<p class="meta">ফোন/ইমেইল যাচাই করা হয়নি — কলেজ অফিস থেকে নিশ্চিত হলে এখানে দেখাবে।</p>';
}
function viewAbout() {
  var s = state.settings;
  var events = state.data.events || [];
  var html = '<h2 style="color:#0B115E">কলেজ পরিচিতি</h2>' + sourceNote()
    + '<div class="card"><p>' + esc(s.about || '') + '</p></div>'
    + '<h3 style="color:#0B115E">ইভেন্ট</h3>'
    + (events.length ? events.map(function (e) {
      return '<div class="card"><h3>' + esc(e.title) + sampleBadge(e) + '</h3><p class="meta">' + esc(e.event_date || '') + '</p><p>' + esc(e.description || '') + '</p>' + (e.image ? imgOrPh(e.image, e.title) : '') + '</div>';
    }).join('') : '<p class="empty">কোনো ইভেন্ট নেই।</p>');
  return html;
}
function viewMenu() {
  var tiles = [['teachers', 'শিক্ষকবৃন্দ', 'teacher'], ['admission', 'ভর্তি তথ্য', 'admission'], ['gallery', 'গ্যালারি', 'gallery'], ['contact', 'যোগাযোগ', 'contact'], ['about', 'কলেজ পরিচিতি', 'about'], ['login', 'লগইন / ড্যাশবোর্ড', 'user']];
  return '<h2 style="color:#0B115E">সব বিভাগ</h2><div class="grid">'
    + tiles.map(function (t) { return '<div class="tile" data-go="' + t[0] + '">' + IC[t[2]] + '<span>' + t[1] + '</span></div>'; }).join('') + '</div>';
}
function viewLogin() {
  var auth = getAuth();
  if (auth) { state.route = 'dashboard'; return viewDashboard(); }
  return '<h2 style="color:#0B115E">লগইন</h2>'
    + '<div class="form"><div id="loginMsg"></div>'
    + '<label>ইমেইল / ফোন</label><input id="loginEmail" type="text" placeholder="student@demo.local">'
    + '<label>পাসওয়ার্ড</label><input id="loginPass" type="password" placeholder="পাসওয়ার্ড">'
    + '<button class="btn block" id="loginBtn">লগইন করুন</button></div>'
    + '<div class="card"><h3>ডেমো অ্যাকাউন্ট (পরীক্ষার জন্য)</h3>'
    + '<p>ছাত্র: <b>student@demo.local</b> / demo123</p>'
    + '<p>শিক্ষক: <b>teacher@demo.local</b> / demo123</p>'
    + '<p class="meta">ডেমো অ্যাকাউন্টের তথ্য নমুনা তথ্য। আসল অ্যাকাউন্ট অ্যাডমিন প্যানেল থেকে বানানো হয়। অফলাইনে লগইন করা যাবে না — ইন্টারনেট লাগবে।</p></div>';
}
function viewDashboard() {
  var auth = getAuth();
  if (!auth) { state.route = 'login'; return viewLogin(); }
  var u = auth.user;
  var html = '<h2 style="color:#0B115E">আমার ড্যাশবোর্ড</h2>'
    + '<div class="card"><div class="teacher"><div class="avatar">' + esc(u.name.trim().charAt(0)) + '</div><div>'
    + '<h3>' + esc(u.name) + sampleBadge(u) + '</h3><p class="meta">' + esc(u.email) + '</p>'
    + '<p>ভূমিকা: ' + (u.role === 'student' ? 'ছাত্র' : u.role === 'teacher' ? 'শিক্ষক' : 'অ্যাডমিন') + '</p>'
    + (u.role === 'student' ? '<p>শ্রেণি: ' + esc(u.class_name) + ' • বিভাগ: ' + esc(u.section) + ' • রোল: ' + esc(u.roll) + '</p>' : '')
    + '</div></div><br><button class="btn danger" id="logoutBtn">লগআউট</button></div>'
    + '<div id="dashBody"><p class="empty">তথ্য লোড হচ্ছে…</p></div>';
  if (u.role === 'teacher') {
    html += '<div class="grid" style="margin-top:12px"><div class="tile" data-go="attendance">' + IC.routine + '<span>হাজিরা দিন</span></div>'
      + '<div class="tile" data-go="submitNotice">' + IC.notice + '<span>নোটিশ জমা দিন</span></div></div>';
  }
  return html;
}
function viewAttendance() {
  var auth = getAuth();
  if (!auth || auth.user.role !== 'teacher') return '<p class="empty">শুধু শিক্ষক হাজিরা দিতে পারবেন। লগইন করুন।</p>';
  return '<h2 style="color:#0B115E">হাজিরা</h2><div class="form"><div id="attMsg"></div>'
    + '<label>তারিখ</label><input id="attDate" type="date" value="' + new Date().toISOString().slice(0, 10) + '">'
    + '<label>শ্রেণি</label><select id="attClass"><option>একাদশ</option><option>দ্বাদশ</option></select>'
    + '<label>বিভাগ</label><select id="attSec"><option>বিজ্ঞান</option><option>মানবিক</option><option>ব্যবসায় শিক্ষা</option></select>'
    + '<button class="btn block" id="attLoad">ছাত্র তালিকা আনুন</button></div><div id="attList"></div>';
}
function viewSubmitNotice() {
  var auth = getAuth();
  if (!auth || auth.user.role !== 'teacher') return '<p class="empty">শুধু শিক্ষক নোটিশ জমা দিতে পারবেন। লগইন করুন।</p>';
  return '<h2 style="color:#0B115E">নোটিশ জমা দিন</h2>'
    + '<p class="meta">জমা দেওয়া নোটিশ সরাসরি প্রকাশ হবে না — অ্যাডমিন অনুমোদন দিলে প্রকাশ হবে।</p>'
    + '<div class="form"><div id="tnMsg"></div>'
    + '<label>শিরোনাম</label><input id="tnTitle" type="text">'
    + '<label>বিবরণ</label><textarea id="tnBody" rows="4"></textarea>'
    + '<label>বিভাগ</label><select id="tnCat"><option>সাধারণ</option><option>ভর্তি</option><option>পরীক্ষা</option><option>জরুরি</option></select>'
    + '<button class="btn block" id="tnSubmit">জমা দিন</button></div>';
}

/* ---------- ইভেন্ট বাঁধা ---------- */
function bindView(v) {
  v.querySelectorAll('[data-go]').forEach(function (el) {
    el.addEventListener('click', function () { go(el.getAttribute('data-go')); });
  });
  var fCls = $('#fCls');
  if (fCls) {
    ['fCls', 'fSec', 'fDay'].forEach(function (id) {
      $('#' + id).addEventListener('change', function () {
        state._rf = { cls: $('#fCls').value, sec: $('#fSec').value, day: $('#fDay').value };
        render();
      });
    });
  }
  var rs = $('#resSearch');
  if (rs) rs.addEventListener('click', function () {
    var roll = $('#resRoll').value.trim(), exam = $('#resExam').value.trim();
    var out = $('#resOut');
    out.innerHTML = '<p class="empty">খোঁজা হচ্ছে…</p>';
    apiFetch('results.php?roll=' + encodeURIComponent(roll) + '&exam=' + encodeURIComponent(exam)).then(function (r) {
      var rows = r.json.data || [];
      out.innerHTML = rows.length ? rows.map(function (x) {
        return '<div class="card"><h3>' + esc(x.student_name) + sampleBadge(x) + '</h3><p>' + esc(x.exam_name) + ' • ' + esc(x.class_name) + ' • রোল: ' + esc(x.roll) + '</p><p>GPA: <b>' + esc(x.gpa) + '</b> • গ্রেড: <b>' + esc(x.grade) + '</b></p></div>';
      }).join('') : '<p class="empty">কোনো ফলাফল পাওয়া যায়নি। রোল ও পরীক্ষার নাম মিলিয়ে দেখুন।</p>';
    }).catch(function () { out.innerHTML = '<p class="empty">অফলাইনে খোঁজা যাচ্ছে না — সংরক্ষিত নমুনা ডেটায় রোল ' + esc(roll) + ' নেই বা ইন্টারনেট নেই।</p>'; });
  });
  var lb = $('#loginBtn');
  if (lb) lb.addEventListener('click', function () {
    var em = $('#loginEmail').value.trim(), pw = $('#loginPass').value;
    var msg = $('#loginMsg');
    if (!navigator.onLine) { msg.innerHTML = '<p class="err">অফলাইনে লগইন করা যাবে না — ইন্টারনেট সংযোগ চালু করুন।</p>'; return; }
    msg.innerHTML = '<p class="empty">যাচাই করা হচ্ছে…</p>';
    apiFetch('auth.php', { method: 'POST', body: { email: em, password: pw } }).then(function (r) {
      if (r.json.ok) { setAuth({ token: r.json.token, user: r.json.user }); go('dashboard'); }
      else msg.innerHTML = '<p class="err">' + esc(r.json.error || 'ইমেইল/ফোন বা পাসওয়ার্ড ভুল।') + '</p>';
    }).catch(function () { msg.innerHTML = '<p class="err">সার্ভারে সংযোগ করা যায়নি — ইন্টারনেট দেখে আবার চেষ্টা করুন।</p>'; });
  });
  var lo = $('#logoutBtn');
  if (lo) lo.addEventListener('click', function () { setAuth(null); go('home'); });
  var al = $('#attLoad');
  if (al) al.addEventListener('click', function () {
    var list = $('#attList');
    list.innerHTML = '<p class="empty">তালিকা আনা হচ্ছে…</p>';
    var cls = $('#attClass').value, sec = $('#attSec').value;
    apiFetch('students.php?class=' + encodeURIComponent(cls) + '&section=' + encodeURIComponent(sec)).then(function (r) {
      var rows = (r.json.data || []);
      if (!rows.length) { list.innerHTML = '<p class="empty">এই শ্রেণি/বিভাগে কোনো ছাত্র নেই।</p>'; return; }
      list.innerHTML = '<div class="form"><div id="attMsg2"></div>' + rows.map(function (s) {
        return '<label class="checkrow"><input type="checkbox" data-sid="' + s.id + '" checked> ' + esc(s.name) + ' (রোল: ' + esc(s.roll) + ')' + sampleBadge(s) + '</label>';
      }).join('') + '<button class="btn block" id="attSave">হাজিরা জমা দিন</button></div>';
      $('#attSave').addEventListener('click', function () {
        var records = [];
        list.querySelectorAll('[data-sid]').forEach(function (c) { records.push({ student_id: +c.getAttribute('data-sid'), present: c.checked ? 1 : 0 }); });
        apiFetch('attendance.php', { method: 'POST', body: { date: $('#attDate').value, class_name: cls, section: sec, records: records } }).then(function (r2) {
          $('#attMsg2').innerHTML = r2.json.ok ? '<p class="ok">হাজিরা সংরক্ষিত হয়েছে।</p>' : '<p class="err">' + esc(r2.json.error || 'হাজিরা জমা দেওয়া যায়নি।') + '</p>';
        }).catch(function () { $('#attMsg2').innerHTML = '<p class="err">সংযোগ করা যায়নি।</p>'; });
      });
    }).catch(function () { list.innerHTML = '<p class="empty">তালিকা আনা যায়নি — ইন্টারনেট দেখুন।</p>'; });
  });
  var tn = $('#tnSubmit');
  if (tn) tn.addEventListener('click', function () {
    apiFetch('teacher-notice.php', { method: 'POST', body: { title: $('#tnTitle').value, body: $('#tnBody').value, category: $('#tnCat').value } }).then(function (r) {
      $('#tnMsg').innerHTML = r.json.ok ? '<p class="ok">' + esc(r.json.message) + '</p>' : '<p class="err">' + esc(r.json.error || 'জমা দেওয়া যায়নি।') + '</p>';
    }).catch(function () { $('#tnMsg').innerHTML = '<p class="err">সংযোগ করা যায়নি।</p>'; });
  });
  if (state.route === 'dashboard') loadDashboard();
}
function loadDashboard() {
  var auth = getAuth();
  if (!auth) return;
  var body = $('#dashBody');
  if (!body) return;
  var u = auth.user;
  if (u.role === 'student') {
    Promise.all([apiFetch('my-results.php').catch(function () { return null; }), apiFetch('my-routine.php').catch(function () { return null; })]).then(function (rs) {
      var res = rs[0] && rs[0].json.data ? rs[0].json.data : [];
      var rou = rs[1] && rs[1].json.data ? rs[1].json.data : [];
      body.innerHTML = '<h3 style="color:#0B115E">আমার ফলাফল</h3>'
        + (res.length ? res.map(function (x) { return '<div class="card"><h3>' + esc(x.exam_name) + sampleBadge(x) + '</h3><p>GPA: <b>' + esc(x.gpa) + '</b> • গ্রেড: <b>' + esc(x.grade) + '</b></p></div>'; }).join('') : '<p class="empty">ফলাফল পাওয়া যায়নি।</p>')
        + '<h3 style="color:#0B115E">আমার ক্লাস রুটিন</h3>'
        + (rou.length ? '<table class="tbl"><tr><th>দিন</th><th>পিরিয়ড</th><th>বিষয়</th></tr>' + rou.map(function (r) { return '<tr><td>' + esc(r.day) + '</td><td>' + esc(r.period) + ' (' + esc(r.time || '') + ')</td><td>' + esc(r.subject) + '</td></tr>'; }).join('') + '</table>' : '<p class="empty">রুটিন পাওয়া যায়নি।</p>');
    });
  } else if (u.role === 'teacher') {
    apiFetch('my-routine.php').then(function (r) {
      var rou = r.json.data || [];
      body.innerHTML = '<h3 style="color:#0B115E">আমার ক্লাস</h3>'
        + (rou.length ? '<table class="tbl"><tr><th>দিন</th><th>পিরিয়ড</th><th>শ্রেণি</th><th>বিষয়</th></tr>' + rou.map(function (x) { return '<tr><td>' + esc(x.day) + '</td><td>' + esc(x.period) + '</td><td>' + esc(x.class_name) + ' • ' + esc(x.section) + '</td><td>' + esc(x.subject) + '</td></tr>'; }).join('') + '</table>' : '<p class="empty">আপনার কোনো ক্লাস রুটিনে নেই।</p>')
        + '<p class="meta">ছাত্র তালিকা ও হাজিরা: উপরের "হাজিরা দিন" বোতাম থেকে। নোটিশ জমা: "নোটিশ জমা দিন" বোতাম থেকে — অ্যাডমিন অনুমোদন দিলে প্রকাশ হবে।</p>';
    }).catch(function () { body.innerHTML = '<p class="empty">তথ্য লোড করা যায়নি।</p>'; });
  } else {
    body.innerHTML = '<p class="meta">অ্যাডমিন হিসেবে লগইন করেছেন — পূর্ণ ব্যবস্থাপনার জন্য ব্রাউজারে অ্যাডমিন প্যানেল ব্যবহার করুন।</p>';
  }
}

/* ---------- শুরু ---------- */
document.getElementById('refreshBtn').addEventListener('click', function () { refreshAll(); });
loadCache();
if (!state.data) {
  fetch('data.json').then(function (r) { return r.json(); }).then(function (j) {
    state.data = j; state.settings = j.settings || {};
    render(); refreshAll();
  }).catch(function () { state.data = { notices: [], routine: [], results: [], teachers: [], events: [], gallery: [], admissions: [] }; render(); refreshAll(); });
} else {
  render(); refreshAll();
}
