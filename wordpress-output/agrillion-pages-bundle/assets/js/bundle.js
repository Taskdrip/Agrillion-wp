/* Agrillion Pages Bundle — Frontend JS */
(function () {
  'use strict';

  /* ── NAVBAR SCROLL ─────────────────────────────────── */
  var navbar = document.getElementById('apb-navbar');
  if (navbar) {
    window.addEventListener('scroll', function () {
      navbar.style.background = window.scrollY > 40
        ? 'rgba(10,15,13,0.97)'
        : 'rgba(10,15,13,0.88)';
    });
  }

  /* ── HAMBURGER / MOBILE MENU ───────────────────────── */
  var ham  = document.getElementById('apb-hamburger');
  var body = document.body;
  if (ham) {
    ham.addEventListener('click', function () {
      body.classList.toggle('apb-mobile-menu-open');
      ham.setAttribute('aria-expanded', body.classList.contains('apb-mobile-menu-open'));
    });
  }

  /* ── MARKETPLACE FILTER ────────────────────────────── */
  var filterBtns = document.querySelectorAll('.apb-market-filter');
  var grid       = document.getElementById('apb-market-grid');
  var emptyMsg   = document.getElementById('apb-market-empty');

  filterBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      filterBtns.forEach(function (b) { b.classList.remove('active'); });
      btn.classList.add('active');
      var cat = btn.dataset.cat;
      filterCards(cat, document.getElementById('apb-market-search') ? document.getElementById('apb-market-search').value : '');
    });
  });

  var searchInput = document.getElementById('apb-market-search');
  if (searchInput) {
    searchInput.addEventListener('input', function () {
      var activeCat = document.querySelector('.apb-market-filter.active');
      var cat = activeCat ? activeCat.dataset.cat : 'All';
      filterCards(cat, this.value);
    });
  }

  function filterCards(cat, q) {
    if (!grid) return;
    var cards   = grid.querySelectorAll('.apb-product-card');
    var visible = 0;
    q = (q || '').toLowerCase().trim();

    cards.forEach(function (card) {
      var name   = (card.dataset.name   || '').toLowerCase();
      var origin = (card.dataset.origin || '').toLowerCase();
      var text   = card.textContent.toLowerCase();
      var matchCat = (cat === 'All') || name.indexOf(cat.toLowerCase()) !== -1;
      var matchQ   = !q || text.indexOf(q) !== -1;

      if (matchCat && matchQ) {
        card.style.display = '';
        visible++;
      } else {
        card.style.display = 'none';
      }
    });

    if (emptyMsg) emptyMsg.style.display = visible === 0 ? 'block' : 'none';
  }

  /* ── CONTACT FORM (standalone — no Agrillion Core) ── */
  var form = document.getElementById('apb-contact-form');
  if (form && typeof agrillionCore === 'undefined') {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var btn = form.querySelector('[type=submit]');
      var res = document.getElementById('apb-contact-result');
      var data = {};
      new FormData(form).forEach(function (v, k) { data[k] = v; });

      btn.disabled = true;
      btn.textContent = 'Sending…';
      if (res) { res.style.display = 'none'; res.className = 'apb-alert'; }

      var xhr = new XMLHttpRequest();
      xhr.open('POST', (typeof apbVars !== 'undefined' ? apbVars.ajaxUrl : '/wp-admin/admin-ajax.php'), true);
      xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
      xhr.onload = function () {
        try {
          var r = JSON.parse(xhr.responseText);
          if (res) {
            res.className = 'apb-alert ' + (r.success ? 'apb-alert-success' : 'apb-alert-error');
            res.textContent = r.success ? (r.data && r.data.message ? r.data.message : '✓ Message sent!') : (r.data || 'Error occurred.');
            res.style.display = 'block';
          }
          if (r.success) form.reset();
        } catch (err) { /* silent */ }
        btn.disabled = false;
        btn.textContent = 'Send Message';
      };
      xhr.onerror = function () {
        if (res) { res.className = 'apb-alert apb-alert-error'; res.textContent = 'Network error. Please try again.'; res.style.display = 'block'; }
        btn.disabled = false; btn.textContent = 'Send Message';
      };

      var params = 'action=apb_contact&nonce=' + encodeURIComponent(data['apb_contact_nonce'] || '');
      ['name','email','company','subject','message'].forEach(function (k) {
        if (data[k]) params += '&' + k + '=' + encodeURIComponent(data[k]);
      });
      xhr.send(params);
    });
  }

  /* ── SMOOTH SCROLL ─────────────────────────────────── */
  document.querySelectorAll('a[href^="#"]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      var target = document.querySelector(a.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  /* ── LOCALIZE AJAX URL ─────────────────────────────── */
  // wp_localize_script adds apbVars to global scope with ajaxUrl + nonce
})();
