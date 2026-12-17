/**
 * AMS - سكربت الواجهة: الوضع الداكن/الفاتح، تأكيد الحذف، كشف الحضور السريع.
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
(function () {
  'use strict';

  // ---------- الوضع الداكن / الفاتح (محفوظ في المتصفح) ----------
  var root = document.documentElement;
  try {
    var saved = localStorage.getItem('ams-theme');
    if (saved) root.setAttribute('data-theme', saved);
  } catch (e) {}
  document.addEventListener('click', function (ev) {
    var t = ev.target.closest('[data-theme-toggle]');
    if (!t) return;
    var next = root.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
    root.setAttribute('data-theme', next);
    try { localStorage.setItem('ams-theme', next); } catch (e) {}
  });

  // ---------- تأكيد قبل الحذف ----------
  document.addEventListener('submit', function (ev) {
    var msg = ev.target.getAttribute('data-confirm');
    if (msg && !window.confirm(msg)) ev.preventDefault();
  });

  // ---------- إظهار/إخفاء كلمة السر ----------
  document.addEventListener('click', function (ev) {
    var b = ev.target.closest('[data-toggle-pw]');
    if (!b) return;
    var input = document.querySelector(b.getAttribute('data-toggle-pw'));
    if (!input) return;
    var show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    b.textContent = show ? 'إخفاء' : 'إظهار';
  });

  // ---------- تعبئة بيانات الدخول التجريبية ----------
  document.addEventListener('click', function (ev) {
    var b = ev.target.closest('[data-fill]');
    if (!b) return;
    var e = document.querySelector('#email'), p = document.querySelector('#password');
    if (e) e.value = b.getAttribute('data-fill');
    if (p) p.value = b.getAttribute('data-pass') || 'password';
  });

  // ---------- كشف الحضور اليومي ----------
  var sheet = document.querySelector('[data-att-sheet]');
  if (sheet) {
    // الكل حاضر
    var all = document.querySelector('[data-mark-all]');
    if (all) all.addEventListener('click', function () {
      sheet.querySelectorAll('.att-row').forEach(function (row) {
        var r = row.querySelector('input[type=radio][value="P"]');
        if (r) { r.checked = true; r.dispatchEvent(new Event('change', { bubbles: true })); }
      });
    });
    // عند اختيار حاضر/متأخر نملأ وقت الدخول تلقائياً بموعد اللاعب أو الوقت الحالي
    sheet.addEventListener('change', function (ev) {
      var r = ev.target;
      if (r.type !== 'radio') return;
      var row = r.closest('.att-row');
      var inTime = row.querySelector('[data-in]');
      if (!inTime) return;
      if ((r.value === 'P' || r.value === 'L') && !inTime.value) {
        var d = new Date();
        inTime.value = row.getAttribute('data-start') ||
          String(d.getHours()).padStart(2, '0') + ':' + String(d.getMinutes()).padStart(2, '0');
      }
      if (r.value === '' || r.value === 'A' || r.value === 'E' || r.value === 'I') {
        inTime.value = '';
        var out = row.querySelector('[data-out]'); if (out) out.value = '';
      }
    });
  }

  // ---------- إبقاء التبويب النشط ظاهر في الموبايل ----------
  var on = document.querySelector('.tabs a.on');
  if (on && on.scrollIntoView) on.scrollIntoView({ inline: 'center', block: 'nearest' });

  // ---------- طباعة ----------
  document.addEventListener('click', function (ev) {
    if (ev.target.closest('[data-print]')) window.print();
  });
})();
