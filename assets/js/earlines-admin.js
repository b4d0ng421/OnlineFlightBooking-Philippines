document.addEventListener('DOMContentLoaded', function () {

  // Sidebar "New Airline" quick form
  var toggle = document.getElementById('addAirlineToggle');
  var form = document.getElementById('addAirlineForm');
  if (toggle && form) {
    toggle.addEventListener('click', function () {
      form.classList.toggle('open');
    });
  }

  // Dashboard board tabs
  var tabButtons = document.querySelectorAll('[data-tab-target]');
  if (tabButtons.length) {
    tabButtons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var targetId = btn.getAttribute('data-tab-target');

        document.querySelectorAll('[data-tab-target]').forEach(function (b) {
          b.classList.remove('active');
        });
        document.querySelectorAll('.tab-panel').forEach(function (p) {
          p.classList.remove('active');
        });

        btn.classList.add('active');
        var panel = document.getElementById(targetId);
        if (panel) panel.classList.add('active');
      });
    });
  }

  // Count-up animation for dashboard stat numbers
  document.querySelectorAll('.stat-value').forEach(function (el) {
    var raw = el.textContent.trim();
    var match = raw.match(/^([^\d]*)([\d,]+)([^\d]*)$/);
    if (!match) return;
    var prefix = match[1];
    var target = parseInt(match[2].replace(/,/g, ''), 10);
    var suffix = match[3];
    if (isNaN(target)) return;
    var duration = 900;
    var startTime = null;
    function step(ts) {
      if (!startTime) startTime = ts;
      var progress = Math.min((ts - startTime) / duration, 1);
      var value = Math.floor(progress * target);
      el.textContent = prefix + value.toLocaleString() + suffix;
      if (progress < 1) requestAnimationFrame(step);
      else el.textContent = prefix + target.toLocaleString() + suffix;
    }
    requestAnimationFrame(step);
  });

  // Board row action panels (custom, replaces Bootstrap dropdown)
  document.querySelectorAll('.row-actions-toggle').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      var panel = btn.nextElementSibling;
      var isOpen = panel.classList.contains('open');
      document.querySelectorAll('.row-actions-panel.open').forEach(function (p) {
        p.classList.remove('open');
      });
      if (!isOpen) panel.classList.add('open');
    });
  });
  document.addEventListener('click', function () {
    document.querySelectorAll('.row-actions-panel.open').forEach(function (p) {
      p.classList.remove('open');
    });
  });
  document.querySelectorAll('.row-actions-panel').forEach(function (panel) {
    panel.addEventListener('click', function (e) { e.stopPropagation(); });
  });

  // Mobile: collapsible sidebar (top bar + hamburger below 900px)
  var sidebar = document.querySelector('.sidebar');
  var sidebarToggle = document.getElementById('sidebarToggle');
  if (sidebar && sidebarToggle) {
    sidebarToggle.addEventListener('click', function () {
      var open = sidebar.classList.toggle('open');
      sidebarToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      var icon = sidebarToggle.querySelector('i');
      if (icon) icon.className = open ? 'fa fa-times' : 'fa fa-bars';
    });
  }

  // Tables: copy each column heading onto its cells (data-label) so the CSS can
  // turn rows into stacked cards on narrow screens, and wrap light tables in a
  // scroll container so they never push the page sideways.
  document.querySelectorAll('table.board, table.data-table').forEach(function (table) {
    var heads = Array.prototype.map.call(table.querySelectorAll('thead th'), function (th) {
      return th.textContent.trim();
    });
    table.querySelectorAll('tbody tr').forEach(function (row) {
      if (row.children.length !== heads.length) return; // e.g. the colspan "no rows" message
      Array.prototype.forEach.call(row.children, function (cell, i) {
        if (heads[i]) cell.setAttribute('data-label', heads[i]);
      });
    });
    if (table.classList.contains('data-table') && !table.parentNode.classList.contains('table-scroll')) {
      var wrap = document.createElement('div');
      wrap.className = 'table-scroll';
      table.parentNode.insertBefore(wrap, table);
      wrap.appendChild(table);
    }
  });

  // Confirm before destructive actions (delete flight / delete airline)
  document.querySelectorAll('form.confirm-delete').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      var msg = f.getAttribute('data-confirm') || 'Are you sure?';
      if (!window.confirm(msg)) {
        e.preventDefault();
      }
    });
  });
});

/* =========================================================
   MOTION & POLISH LAYER (admin)
   ========================================================= */
(function () {
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  document.addEventListener('DOMContentLoaded', function () {
    // Give siblings an index (--i) so CSS can stagger their entrance
    document.querySelectorAll('.stat-grid, .review-grid, tbody').forEach(function (group) {
      Array.prototype.forEach.call(group.children, function (el, i) {
        el.style.setProperty('--i', Math.min(i, 12));
      });
    });
  });

  // Ripple on buttons
  var rippleSel = '.logout-btn, .pill-btn, .tab-btn, .row-action-btn, .btn-primary, .auth-submit, .sidebar-toggle';
  document.addEventListener('click', function (e) {
    if (reduce) return;
    var btn = e.target.closest && e.target.closest(rippleSel);
    if (!btn) return;
    var r = btn.getBoundingClientRect();
    var size = Math.max(r.width, r.height) * 2;
    var x = (e.clientX || e.clientY) ? e.clientX - r.left : r.width / 2;
    var y = (e.clientX || e.clientY) ? e.clientY - r.top : r.height / 2;
    var s = document.createElement('span');
    s.className = 'ad-ripple';
    s.style.width = s.style.height = size + 'px';
    s.style.left = (x - size / 2) + 'px';
    s.style.top = (y - size / 2) + 'px';
    btn.appendChild(s);
    setTimeout(function () { if (s.parentNode) s.parentNode.removeChild(s); }, 650);
  });
})();