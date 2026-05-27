/* Agrillion Pages Bundle v1.1.0 — Frontend JS (Flutterwave Checkout) */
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
  if (ham) {
    ham.addEventListener('click', function () {
      document.body.classList.toggle('apb-mobile-menu-open');
    });
  }

  /* ── MARKETPLACE FILTER & SEARCH ──────────────────── */
  var filterBtns = document.querySelectorAll('.apb-market-filter');
  var grid       = document.getElementById('apb-market-grid');
  var emptyMsg   = document.getElementById('apb-market-empty');

  filterBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      filterBtns.forEach(function (b) { b.classList.remove('active'); });
      btn.classList.add('active');
      runFilter(btn.dataset.cat, searchVal());
    });
  });

  var searchInput = document.getElementById('apb-market-search');
  if (searchInput) {
    searchInput.addEventListener('input', function () {
      var activeCat = document.querySelector('.apb-market-filter.active');
      runFilter(activeCat ? activeCat.dataset.cat : 'All', this.value);
    });
  }

  function searchVal() {
    return searchInput ? searchInput.value : '';
  }

  function runFilter(cat, q) {
    if (!grid) return;
    var cards   = grid.querySelectorAll('.apb-product-card');
    var visible = 0;
    q = (q || '').toLowerCase().trim();
    cards.forEach(function (card) {
      var name   = (card.dataset.name   || '').toLowerCase();
      var text   = card.textContent.toLowerCase();
      var matchCat = (cat === 'All') || name.indexOf(cat.toLowerCase()) !== -1;
      var matchQ   = !q || text.indexOf(q) !== -1;
      card.style.display = (matchCat && matchQ) ? '' : 'none';
      if (matchCat && matchQ) visible++;
    });
    if (emptyMsg) emptyMsg.style.display = visible === 0 ? 'block' : 'none';
  }

  /* ══════════════════════════════════════════════════ */
  /*  CHECKOUT MODAL                                     */
  /* ══════════════════════════════════════════════════ */

  var vars = (typeof apbVars !== 'undefined') ? apbVars : {};

  var currentCommodity = {};

  var overlay    = document.getElementById('apb-checkout-overlay');
  var tyOverlay  = document.getElementById('apb-thankyou-overlay');
  var closeBtn   = document.getElementById('apb-modal-close');
  var tyClose    = document.getElementById('apb-thankyou-close');
  var qtyInput   = document.getElementById('apb-qty');
  var totalEl    = document.getElementById('apb-total-display');
  var payBtn     = document.getElementById('apb-pay-btn');
  var errEl      = document.getElementById('apb-checkout-error');

  /* Open checkout modal when "Buy Now" is clicked */
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('.apb-buy-now');
    if (!btn) return;

    currentCommodity = {
      name:      btn.dataset.name      || '',
      price:     parseFloat(btn.dataset.price) || 0,
      unit:      btn.dataset.unit      || 'MT',
      img:       btn.dataset.img       || '',
      origin:    btn.dataset.origin    || '',
      currency:  btn.dataset.currency  || vars.currency || 'USD',
    };

    populateModal(currentCommodity);
    openModal(overlay);
  });

  function populateModal(c) {
    setText('apb-modal-commodity-name', c.name);
    setAttr('apb-summary-img', 'src', c.img);
    setText('apb-summary-origin', '📍 ' + c.origin);
    setText('apb-summary-unit-price', formatMoney(c.price, c.currency) + ' per ' + c.unit);
    setText('apb-qty-unit-label', '(' + c.unit + ')');
    if (qtyInput) qtyInput.value = '1';
    updateTotal(c);
    if (errEl) errEl.style.display = 'none';
  }

  function updateTotal(c) {
    var qty = parseFloat((qtyInput && qtyInput.value) || 1) || 1;
    var total = c.price * qty;
    if (totalEl) totalEl.textContent = formatNum(total);
    if (typeof c._qty !== 'undefined') c._qty = qty;
    c._total = total;
    c._qty   = qty;
  }

  if (qtyInput) {
    qtyInput.addEventListener('input', function () { updateTotal(currentCommodity); });
  }

  /* ── CLOSE MODALS ─────────────────────────────────── */
  if (closeBtn) {
    closeBtn.addEventListener('click', function () { closeModal(overlay); });
  }
  if (tyClose) {
    tyClose.addEventListener('click', function () { closeModal(tyOverlay); });
  }

  // Click outside to close
  [overlay, tyOverlay].forEach(function (m) {
    if (!m) return;
    m.addEventListener('click', function (e) {
      if (e.target === m) closeModal(m);
    });
  });

  // ESC key
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { closeModal(overlay); closeModal(tyOverlay); }
  });

  function openModal(m)  { if (m) { m.style.display = 'flex'; document.body.style.overflow = 'hidden'; } }
  function closeModal(m) { if (m) { m.style.display = 'none'; document.body.style.overflow = ''; } }

  /* ── FORM SUBMIT → SAVE ORDER → FLUTTERWAVE ───────── */
  var form = document.getElementById('apb-checkout-form');
  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (errEl) errEl.style.display = 'none';

      var name     = val('apb-buyer-name');
      var email    = val('apb-buyer-email');
      var phone    = val('apb-buyer-phone');
      var company  = val('apb-buyer-company');
      var delivery = val('apb-delivery-address');

      if (!name || !email || !phone || !delivery) {
        showErr('Please fill in all required fields.');
        return;
      }
      if (!isEmail(email)) {
        showErr('Please enter a valid email address.');
        return;
      }

      var qty      = parseFloat(qtyInput.value) || 1;
      var total    = currentCommodity.price * qty;
      var currency = currentCommodity.currency || vars.currency || 'USD';
      var txRef    = 'AGR-' + Date.now() + '-' + Math.random().toString(36).substring(2, 7).toUpperCase();

      if (payBtn) { payBtn.disabled = true; payBtn.textContent = '⏳ Initialising payment…'; }

      // 1. Save pending order first
      ajaxPost({
        action:          'apb_save_order',
        nonce:           vars.nonce || '',
        tx_ref:          txRef,
        commodity:       currentCommodity.name,
        quantity:        qty,
        unit:            currentCommodity.unit,
        unit_price:      currentCommodity.price,
        total_amount:    total,
        currency:        currency,
        customer_name:   name,
        customer_email:  email,
        customer_phone:  phone,
        customer_company: company,
      }, function (r) {
        // 2. Launch Flutterwave
        launchFlutterwave({
          txRef:    txRef,
          amount:   total,
          currency: currency,
          name:     name,
          email:    email,
          phone:    phone,
          delivery: delivery,
        });
      }, function () {
        showErr('Could not save order. Please try again.');
        resetPayBtn();
      });
    });
  }

  function launchFlutterwave(cfg) {
    if (typeof FlutterwaveCheckout === 'undefined') {
      showErr('Payment system not loaded. Please refresh and try again.');
      resetPayBtn();
      return;
    }

    FlutterwaveCheckout({
      public_key:      vars.flwPubKey || 'FLWPUBK-6fe7271da24da0f40d7c35b865dbefd3-X',
      tx_ref:          cfg.txRef,
      amount:          cfg.amount,
      currency:        cfg.currency,
      payment_options: 'card, banktransfer, ussd, mobilemoney',
      customer: {
        email:        cfg.email,
        phone_number: cfg.phone,
        name:         cfg.name,
      },
      meta: {
        commodity:    currentCommodity.name,
        delivery_to:  cfg.delivery,
        source:       'Agrillion Global Marketplace',
      },
      customizations: {
        title:       'Agrillion Global LLC',
        description: 'Payment for ' + currentCommodity.name + ' — ' + cfg.amount + ' ' + cfg.currency,
        logo:        vars.siteLogo || '',
      },
      callback: function (response) {
        if (response.status === 'successful' || response.status === 'completed') {
          verifyPayment(response, cfg.txRef);
        } else {
          showErr('Payment was not completed. Please try again.');
          resetPayBtn();
        }
      },
      onclose: function () {
        resetPayBtn();
      },
    });
  }

  function verifyPayment(response, txRef) {
    if (payBtn) { payBtn.disabled = true; payBtn.textContent = '⏳ Verifying payment…'; }

    ajaxPost({
      action:         'apb_verify_payment',
      nonce:          vars.nonce || '',
      transaction_id: response.transaction_id,
      tx_ref:         txRef,
    }, function (r) {
      // SUCCESS — show thank you
      closeModal(overlay);
      populateThankYou(r.data);
      openModal(tyOverlay);
      resetPayBtn();
      if (form) form.reset();
    }, function (errMsg) {
      showErr('Payment verification failed: ' + (errMsg || 'please contact us at info@agrillionglobal.com'));
      resetPayBtn();
    });
  }

  function populateThankYou(data) {
    var order = data.order || {};
    var cur   = data.currency || vars.currency || 'USD';
    setText('apb-receipt-commodity', order.commodity || currentCommodity.name);
    setText('apb-receipt-quantity',  (order.quantity || '') + ' ' + (order.unit || currentCommodity.unit || 'MT'));
    setText('apb-receipt-amount',    cur + ' ' + formatNum(data.amount || currentCommodity._total || 0));
    setText('apb-receipt-ref',       data.tx_ref || '—');
  }

  /* ── CONTACT FORM (standalone) ─────────────────────── */
  var contactForm = document.getElementById('apb-contact-form');
  if (contactForm && typeof agrillionCore === 'undefined') {
    contactForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var btn = contactForm.querySelector('[type=submit]');
      var res = document.getElementById('apb-contact-result');
      var fd  = new FormData(contactForm);

      btn.disabled = true; btn.textContent = 'Sending…';
      if (res) { res.style.display = 'none'; }

      var params = 'action=apb_contact&nonce=' + encodeURIComponent(fd.get('apb_contact_nonce') || '');
      ['name','email','company','subject','message'].forEach(function (k) {
        var v = fd.get(k); if (v) params += '&' + k + '=' + encodeURIComponent(v);
      });

      var xhr = new XMLHttpRequest();
      xhr.open('POST', vars.ajaxUrl || '/wp-admin/admin-ajax.php', true);
      xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
      xhr.onload = function () {
        try {
          var r = JSON.parse(xhr.responseText);
          if (res) {
            res.className = 'apb-alert ' + (r.success ? 'apb-alert-success' : 'apb-alert-error');
            res.textContent = r.success ? (r.data && r.data.message ? r.data.message : '✓ Message sent!') : (r.data || 'Error.');
            res.style.display = 'block';
          }
          if (r.success && contactForm) contactForm.reset();
        } catch(x) {}
        btn.disabled = false; btn.textContent = 'Send Message';
      };
      xhr.onerror = function () {
        if (res) { res.className = 'apb-alert apb-alert-error'; res.textContent = 'Network error. Please try again.'; res.style.display = 'block'; }
        btn.disabled = false; btn.textContent = 'Send Message';
      };
      xhr.send(params);
    });
  }

  /* ── SMOOTH SCROLL ─────────────────────────────────── */
  document.querySelectorAll('a[href^="#"]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      var tgt = document.querySelector(a.getAttribute('href'));
      if (tgt) { e.preventDefault(); tgt.scrollIntoView({ behavior: 'smooth' }); }
    });
  });

  /* ── HELPERS ───────────────────────────────────────── */
  function ajaxPost(data, onSuccess, onError) {
    var params = Object.keys(data).map(function (k) {
      return encodeURIComponent(k) + '=' + encodeURIComponent(data[k]);
    }).join('&');

    var xhr = new XMLHttpRequest();
    xhr.open('POST', vars.ajaxUrl || '/wp-admin/admin-ajax.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function () {
      try {
        var r = JSON.parse(xhr.responseText);
        if (r.success) { onSuccess(r); }
        else { if (onError) onError(r.data || 'Error'); }
      } catch(x) { if (onError) onError('Parse error'); }
    };
    xhr.onerror = function () { if (onError) onError('Network error'); };
    xhr.send(params);
  }

  function val(id) {
    var el = document.getElementById(id);
    return el ? el.value.trim() : '';
  }
  function setText(id, text) {
    var el = document.getElementById(id);
    if (el) el.textContent = text;
  }
  function setAttr(id, attr, val) {
    var el = document.getElementById(id);
    if (el) el.setAttribute(attr, val);
  }
  function showErr(msg) {
    if (errEl) { errEl.textContent = msg; errEl.style.display = 'block'; }
  }
  function resetPayBtn() {
    if (payBtn) { payBtn.disabled = false; payBtn.textContent = '🔒 Proceed to Secure Payment'; }
  }
  function formatNum(n) {
    return Number(n).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  }
  function formatMoney(n, cur) {
    return (cur || 'USD') + ' ' + formatNum(n);
  }
  function isEmail(e) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(e);
  }
})();
