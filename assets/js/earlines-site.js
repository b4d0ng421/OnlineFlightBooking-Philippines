/* =========================================================
   EARLINES — customer site behaviour (v2)
   - search widget (trip toggle, swap, travellers, dates, validation)
   - results page (filters + sort)
   - motion: scroll progress, reveal, counters, ripple
   One file, one handler per feature (the old build bound the
   passenger "+" button twice, so it jumped by 2).
   ========================================================= */
(function () {
  'use strict';

  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  function $(s, c) { return (c || document).querySelector(s); }
  function $$(s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); }
  function ready(fn) {
    if (document.readyState !== 'loading') fn();
    else document.addEventListener('DOMContentLoaded', fn);
  }
  function pad(n) { return (n < 10 ? '0' : '') + n; }
  function ymd(d) { return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()); }
  function addDays(dateStr, n) {
    var p = dateStr.split('-');
    var d = new Date(+p[0], +p[1] - 1, +p[2]);
    d.setDate(d.getDate() + n);
    return ymd(d);
  }
  function peso(n) { return '\u20B1' + Math.round(n).toLocaleString('en-PH'); }

  /* ---------------------------------------------------------
     Page chrome: scroll progress bar + navbar state
     --------------------------------------------------------- */
  function initChrome() {
    var bar = document.createElement('div');
    bar.className = 'el-progress';
    bar.setAttribute('aria-hidden', 'true');
    document.body.appendChild(bar);
    var nav = $('.el-navbar');
    var ticking = false;

    function update() {
      var root = document.documentElement;
      var max = root.scrollHeight - root.clientHeight;
      bar.style.transform = 'scaleX(' + (max > 0 ? Math.min(root.scrollTop / max, 1) : 0) + ')';
      if (nav) nav.classList.toggle('scrolled', root.scrollTop > 10);
      ticking = false;
    }
    window.addEventListener('scroll', function () {
      if (!ticking) { ticking = true; requestAnimationFrame(update); }
    }, { passive: true });
    update();
  }

  /* ---------------------------------------------------------
     Search widget
     --------------------------------------------------------- */
  function initBooker() {
    var form = $('#bookerForm');
    if (!form) return;

    var dep = $('#dep_city'), arr = $('#arr_city');
    var depDate = $('#dep_date'), retDate = $('#ret_date'), retField = $('#retField');
    var tripType = $('#tripType'), tripToggle = $('#tripToggle');
    var trav = $('#travField'), travBtn = $('#travBtn'), travSummary = $('#travSummary');
    var paxInput = $('#paxInput'), paxValue = $('#paxValue'), classInput = $('#classInput');

    /* --- cities --- */
    function markPlaceholder(sel) { sel.classList.toggle('is-placeholder', sel.value === '0'); }
    function syncCities() {
      $$('option', dep).forEach(function (o) { o.disabled = (o.value === '0') || (o.value === arr.value && arr.value !== '0'); });
      $$('option', arr).forEach(function (o) { o.disabled = (o.value === '0') || (o.value === dep.value && dep.value !== '0'); });
      markPlaceholder(dep);
      markPlaceholder(arr);
    }
    function clearInvalid(e) {
      var f = e.target.closest('.el-field');
      if (f) f.classList.remove('is-invalid');
    }
    dep.addEventListener('change', function (e) { syncCities(); clearInvalid(e); });
    arr.addEventListener('change', function (e) { syncCities(); clearInvalid(e); });

    $('#swapBtn').addEventListener('click', function () {
      var a = dep.value, b = arr.value;
      $$('option', dep).concat($$('option', arr)).forEach(function (o) { o.disabled = (o.value === '0'); });
      dep.value = b || '0';
      arr.value = a || '0';
      syncCities();
    });

    function flash(el) {
      if (!el) return;
      var f = el.closest ? el.closest('.el-field') : el;
      if (!f) return;
      f.classList.remove('is-flash');
      void f.offsetWidth;
      f.classList.add('is-flash');
    }
    function goToForm() {
      form.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'center' });
    }

    /* popular-route chips */
    $$('.el-chip[data-from]').forEach(function (chip) {
      chip.addEventListener('click', function () {
        dep.value = chip.getAttribute('data-from');
        arr.value = chip.getAttribute('data-to');
        syncCities();
        flash(dep); flash(arr);
        if (!depDate.value) depDate.focus();
      });
    });

    /* destination cards pre-fill "To" */
    $$('.el-dest-card[data-city]').forEach(function (card) {
      card.addEventListener('click', function () {
        var city = card.getAttribute('data-city');
        $$('option', dep).concat($$('option', arr)).forEach(function (o) { o.disabled = (o.value === '0'); });
        if (dep.value === city) dep.value = '0';
        arr.value = city;
        syncCities();
        goToForm();
        flash(arr);
        if (dep.value === '0') flash(dep);
      });
    });

    /* generic "go search" buttons */
    $$('[data-focus-search]').forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        goToForm();
        flash(dep.value === '0' ? dep : (arr.value === '0' ? arr : depDate));
      });
    });

    /* --- dates --- */
    var today = ymd(new Date());
    depDate.min = today;
    retDate.min = today;
    if (!depDate.value) depDate.value = addDays(today, 1);

    function ensureReturn() {
      retDate.min = depDate.value || today;
      if (!retDate.value || retDate.value < depDate.value) retDate.value = addDays(depDate.value, 3);
    }
    depDate.addEventListener('change', function (e) {
      clearInvalid(e);
      if (tripType.value === 'round') ensureReturn();
      else retDate.min = depDate.value || today;
    });

    /* --- trip type --- */
    function setTrip(mode) {
      tripType.value = mode;
      tripToggle.setAttribute('data-mode', mode);
      $$('button[data-trip]', tripToggle).forEach(function (b) {
        b.classList.toggle('active', b.getAttribute('data-trip') === mode);
      });
      if (mode === 'one') {
        retField.classList.add('is-disabled');
        retDate.required = false;
        retDate.disabled = true;
      } else {
        retField.classList.remove('is-disabled');
        retDate.disabled = false;
        retDate.required = true;
        ensureReturn();
      }
    }
    $$('button[data-trip]', tripToggle).forEach(function (b) {
      b.addEventListener('click', function () { setTrip(b.getAttribute('data-trip')); });
    });

    /* --- travellers & class --- */
    function summary() {
      var n = parseInt(paxInput.value, 10) || 1;
      travSummary.textContent = n + (n === 1 ? ' Traveller' : ' Travellers') + ' \u00B7 ' + (classInput.value === 'B' ? 'Business' : 'Economy');
    }
    function setPax(n) {
      n = Math.max(1, Math.min(9, n));
      paxInput.value = n;
      paxValue.textContent = n;
      paxValue.classList.remove('bump');
      void paxValue.offsetWidth;
      paxValue.classList.add('bump');
      summary();
    }
    $('.el-stepper-minus', trav).addEventListener('click', function () { setPax((parseInt(paxInput.value, 10) || 1) - 1); });
    $('.el-stepper-plus', trav).addEventListener('click', function () { setPax((parseInt(paxInput.value, 10) || 1) + 1); });
    $$('.el-class-opt', trav).forEach(function (opt) {
      opt.addEventListener('click', function () {
        classInput.value = opt.getAttribute('data-class');
        $$('.el-class-opt', trav).forEach(function (o) { o.classList.toggle('active', o === opt); });
        summary();
      });
    });
    function setOpen(open) {
      trav.classList.toggle('is-open', open);
      travBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    }
    travBtn.addEventListener('click', function () { setOpen(!trav.classList.contains('is-open')); });
    $('#travDone').addEventListener('click', function () { setOpen(false); });
    document.addEventListener('click', function (e) {
      if (!trav.contains(e.target)) setOpen(false);
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') setOpen(false);
    });

    /* --- validation: friendly shake instead of an alert --- */
    form.addEventListener('submit', function (e) {
      var bad = null;
      [dep, arr].forEach(function (sel) {
        if (sel.value === '0') {
          sel.closest('.el-field').classList.add('is-invalid');
          bad = bad || sel;
        }
      });
      if (bad) {
        e.preventDefault();
        bad.focus();
      }
    });

    syncCities();
    setTrip(tripType.value === 'one' ? 'one' : 'round');
    summary();
  }

  /* ---------------------------------------------------------
     Scroll reveal (+ small stagger between siblings)
     --------------------------------------------------------- */
  function initReveal() {
    $$('.el-tracker, .el-boardingpass, .el-page .el-card, .el-page-sub, .el-section-head').forEach(function (el) {
      el.classList.add('reveal');
    });
    var items = $$('.reveal');
    if (!items.length) return;

    if (reduce || !('IntersectionObserver' in window)) {
      items.forEach(function (el) { el.classList.add('in'); });
      return;
    }
    var seen = new Map();
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('in');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

    items.forEach(function (el) {
      var n = seen.get(el.parentNode) || 0;
      seen.set(el.parentNode, n + 1);
      el.style.setProperty('--d', (Math.min(n, 6) * 0.07) + 's');
      io.observe(el);
    });
  }

  /* ---------------------------------------------------------
     Count-up numbers
     --------------------------------------------------------- */
  function initCounters() {
    var nums = $$('[data-count]');
    if (!nums.length) return;

    function run(el) {
      var target = parseInt(el.getAttribute('data-count'), 10) || 0;
      if (reduce || target === 0) { el.textContent = target.toLocaleString('en-PH'); return; }
      var start = null;
      function step(ts) {
        if (!start) start = ts;
        var p = Math.min((ts - start) / 1400, 1);
        var eased = 1 - Math.pow(1 - p, 3);
        el.textContent = Math.round(target * eased).toLocaleString('en-PH');
        if (p < 1) requestAnimationFrame(step);
      }
      requestAnimationFrame(step);
    }
    if (!('IntersectionObserver' in window)) { nums.forEach(run); return; }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) { run(entry.target); io.unobserve(entry.target); }
      });
    }, { threshold: 0.4 });
    nums.forEach(function (n) { io.observe(n); });
  }

  /* ---------------------------------------------------------
     Results page: filters + sorting
     --------------------------------------------------------- */
  function initResults() {
    var list = $('#flightList');
    if (!list) return;
    var cards = $$('.el-flight-card', list);
    var filters = $('#filters'), sortTabs = $('#sortTabs');
    var count = $('#resCount'), empty = $('#noResults'), toggle = $('#filterToggle');

    // one flight only: nothing to filter or sort
    if (cards.length < 2) {
      if (toggle) toggle.style.display = 'none';
      if (sortTabs) sortTabs.style.display = 'none';
      return;
    }

    var data = cards.map(function (c) {
      return {
        el: c,
        price: +c.getAttribute('data-price'),
        dep: +c.getAttribute('data-dep'),
        dur: +c.getAttribute('data-dur'),
        hour: +c.getAttribute('data-hour'),
        airline: c.getAttribute('data-airline'),
        time: ($('.el-fc-point strong', c) || {}).textContent || ''
      };
    });

    var prices = data.map(function (d) { return d.price; });
    var minP = Math.min.apply(null, prices), maxP = Math.max.apply(null, prices);
    var airlineCount = {};
    data.forEach(function (d) { airlineCount[d.airline] = (airlineCount[d.airline] || 0) + 1; });
    var airlineNames = Object.keys(airlineCount).sort();

    var slots = [
      { k: 'early', label: 'Early', range: '12am \u2013 6am', a: 0, b: 6 },
      { k: 'morning', label: 'Morning', range: '6am \u2013 12pm', a: 6, b: 12 },
      { k: 'afternoon', label: 'Afternoon', range: '12pm \u2013 6pm', a: 12, b: 18 },
      { k: 'evening', label: 'Evening', range: '6pm \u2013 12am', a: 18, b: 24 }
    ];
    var state = { sort: 'price', maxPrice: maxP, airlines: {}, slots: {} };

    function fmtDur(m) {
      var h = Math.floor(m / 60), r = m % 60;
      return h > 0 ? (h + 'h' + (r ? ' ' + r + 'm' : '')) : r + 'm';
    }
    var cheapest = data.slice().sort(function (a, b) { return a.price - b.price; })[0];
    var earliest = data.slice().sort(function (a, b) { return a.dep - b.dep; })[0];
    var shortest = data.slice().sort(function (a, b) { return a.dur - b.dur; })[0];

    /* sort tabs */
    sortTabs.innerHTML =
      '<button type="button" class="el-sort-tab active" data-sort="price"><b>Cheapest</b><span>' + peso(cheapest.price) + '</span></button>' +
      '<button type="button" class="el-sort-tab" data-sort="dep"><b>Earliest</b><span>' + earliest.time + '</span></button>' +
      '<button type="button" class="el-sort-tab" data-sort="dur"><b>Shortest</b><span>' + fmtDur(shortest.dur) + '</span></button>';
    $$('.el-sort-tab', sortTabs).forEach(function (tab) {
      tab.addEventListener('click', function () {
        state.sort = tab.getAttribute('data-sort');
        $$('.el-sort-tab', sortTabs).forEach(function (t) { t.classList.toggle('active', t === tab); });
        apply();
      });
    });

    /* filter panel */
    var html = '';
    if (minP !== maxP) {
      html += '<div class="el-filter-block"><h4>Max price <button type="button" id="fReset">Reset</button></h4>' +
        '<input type="range" class="el-range" id="fPrice" min="' + Math.floor(minP) + '" max="' + Math.ceil(maxP) + '" value="' + Math.ceil(maxP) + '">' +
        '<div class="el-range-val"><span>' + peso(minP) + '</span><b id="fPriceVal">' + peso(maxP) + '</b></div></div>';
    } else {
      html += '<div class="el-filter-block"><h4>Filters <button type="button" id="fReset">Reset</button></h4></div>';
    }
    html += '<div class="el-filter-block"><h4>Departure time</h4><div class="el-time-grid">' +
      slots.map(function (s) {
        return '<button type="button" class="el-time-chip" data-slot="' + s.k + '">' + s.label + '<small>' + s.range + '</small></button>';
      }).join('') + '</div></div>';
    if (airlineNames.length > 1) {
      html += '<div class="el-filter-block"><h4>Airlines</h4>' +
        airlineNames.map(function (n) {
          return '<label class="el-check"><input type="checkbox" data-airline="' + n.replace(/"/g, '&quot;') + '"> ' +
            n.replace(/</g, '&lt;') + '<span class="count">' + airlineCount[n] + '</span></label>';
        }).join('') + '</div>';
    }
    filters.innerHTML = html;

    var range = $('#fPrice', filters), rangeVal = $('#fPriceVal', filters);
    if (range) {
      range.addEventListener('input', function () {
        state.maxPrice = +range.value;
        rangeVal.textContent = peso(state.maxPrice);
        apply();
      });
    }
    $$('.el-time-chip', filters).forEach(function (chip) {
      chip.addEventListener('click', function () {
        var k = chip.getAttribute('data-slot');
        if (state.slots[k]) delete state.slots[k]; else state.slots[k] = true;
        chip.classList.toggle('active', !!state.slots[k]);
        apply();
      });
    });
    $$('input[data-airline]', filters).forEach(function (box) {
      box.addEventListener('change', function () {
        var n = box.getAttribute('data-airline');
        if (box.checked) state.airlines[n] = true; else delete state.airlines[n];
        apply();
      });
    });

    function reset() {
      state.maxPrice = maxP; state.airlines = {}; state.slots = {};
      if (range) { range.value = Math.ceil(maxP); rangeVal.textContent = peso(maxP); }
      $$('.el-time-chip', filters).forEach(function (c) { c.classList.remove('active'); });
      $$('input[data-airline]', filters).forEach(function (b) { b.checked = false; });
      apply();
    }
    $('#fReset', filters).addEventListener('click', reset);
    $('#resetFilters').addEventListener('click', reset);
    if (toggle) {
      toggle.addEventListener('click', function () { filters.classList.toggle('open'); });
    }

    function slotKey(h) {
      for (var i = 0; i < slots.length; i++) if (h >= slots[i].a && h < slots[i].b) return slots[i].k;
      return 'evening';
    }
    function apply() {
      var anyAirline = Object.keys(state.airlines).length > 0;
      var anySlot = Object.keys(state.slots).length > 0;
      var vis = data.filter(function (d) {
        return d.price <= state.maxPrice &&
          (!anyAirline || state.airlines[d.airline]) &&
          (!anySlot || state.slots[slotKey(d.hour)]);
      });
      vis.sort(function (a, b) {
        if (state.sort === 'dep') return a.dep - b.dep || a.price - b.price;
        if (state.sort === 'dur') return a.dur - b.dur || a.price - b.price;
        return a.price - b.price || a.dep - b.dep;
      });
      data.forEach(function (d) { d.el.classList.add('is-hidden'); });
      vis.forEach(function (d) { d.el.classList.remove('is-hidden'); list.appendChild(d.el); });
      count.innerHTML = vis.length + ' flight' + (vis.length === 1 ? '' : 's') + ' <span>found</span>';
      empty.classList.toggle('show', vis.length === 0);
    }
    apply();
  }

  /* ---------------------------------------------------------
     Ripple on buttons
     --------------------------------------------------------- */
  function initRipple() {
    var sel = '.el-btn, .el-search-submit, .el-btn-solid, .el-btn-ghost, .btn-login, .user-auth-submit, .el-pop-done, .el-modify';
    document.addEventListener('click', function (e) {
      if (reduce || !e.target.closest) return;
      var btn = e.target.closest(sel);
      if (!btn) return;
      var r = btn.getBoundingClientRect();
      var size = Math.max(r.width, r.height) * 2;
      var hasPos = e.clientX || e.clientY;
      var x = hasPos ? e.clientX - r.left : r.width / 2;
      var y = hasPos ? e.clientY - r.top : r.height / 2;
      var s = document.createElement('span');
      s.className = 'el-ripple';
      s.style.width = s.style.height = size + 'px';
      s.style.left = (x - size / 2) + 'px';
      s.style.top = (y - size / 2) + 'px';
      if (getComputedStyle(btn).position === 'static') btn.style.position = 'relative';
      btn.style.overflow = 'hidden';
      btn.appendChild(s);
      setTimeout(function () { if (s.parentNode) s.parentNode.removeChild(s); }, 650);
    });
  }

  /* ---------------------------------------------------------
     Confirm before destructive actions (cancel ticket)
     --------------------------------------------------------- */
  function initConfirm() {
    $$('form.confirm-delete').forEach(function (f) {
      f.addEventListener('submit', function (e) {
        var msg = f.getAttribute('data-confirm') || 'Are you sure?';
        if (!window.confirm(msg)) e.preventDefault();
      });
    });
  }

  ready(function () {
    initChrome();
    initBooker();
    initReveal();
    initCounters();
    initResults();
    initRipple();
    initConfirm();
  });
})();