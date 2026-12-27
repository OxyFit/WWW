/* OxyFit public website — navigation, feature explorer, contact/demo form and public bug reporting. */
(function () {
  'use strict';

  var apiMeta = document.querySelector('meta[name="oxy-api"]');
  var API = (apiMeta && apiMeta.content) || '../api';
  var contactEmailMeta = document.querySelector('meta[name="oxy-contact-email"]');
  var CONTACT_EMAIL = (contactEmailMeta && contactEmailMeta.content) || 'enquiry@oxyfit.org';
  var CSRF = '';
  function publicHeaders(extra) {
    var h = Object.assign({ Accept: 'application/json' }, extra || {});
    if (CSRF) h['X-CSRF-Token'] = CSRF;
    return h;
  }
  function captureCsrf(res) {
    try {
      var h = res && res.headers ? res.headers.get('X-CSRF-Token') : '';
      if (h) CSRF = h;
      var m = document.cookie.match(/(?:^|; )oxyfit_csrf=([^;]+)/);
      if (m) CSRF = decodeURIComponent(m[1]);
    } catch (_) {}
  }
  var $ = function (sel, root) { return (root || document).querySelector(sel); };
  var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };
  var fineHover = window.matchMedia('(hover: hover) and (pointer: fine)');

  /* ---------- Accessible screenshot lightbox ---------- */
  function initLightbox() {
    var triggers = $$('[data-lightbox]');
    if (!triggers.length) return;
    var lastFocus = null;
    var index = 0;
    var overlay = document.createElement('div');
    overlay.className = 'lightbox';
    overlay.hidden = true;
    overlay.setAttribute('role', 'dialog');
    overlay.setAttribute('aria-modal', 'true');
    overlay.setAttribute('aria-labelledby', 'lightbox-title');
    overlay.innerHTML = '<div class="lightbox-dialog" role="document">' +
      '<div class="lightbox-head"><div><h2 class="lightbox-title" id="lightbox-title"></h2><p class="lightbox-caption"></p></div>' +
      '<button type="button" class="lightbox-close" aria-label="Close image viewer"><span class="material-symbols-outlined" aria-hidden="true">close</span></button></div>' +
      '<div class="lightbox-stage"><button type="button" class="lightbox-nav lightbox-prev" aria-label="Previous screenshot"><span class="material-symbols-outlined" aria-hidden="true">chevron_left</span></button>' +
      '<img class="lightbox-img" src="" alt="">' +
      '<button type="button" class="lightbox-nav lightbox-next" aria-label="Next screenshot"><span class="material-symbols-outlined" aria-hidden="true">chevron_right</span></button></div>' +
      '<div class="lightbox-foot"><span class="lightbox-counter" aria-live="polite"></span><span>Use arrow keys to browse · Esc to close</span></div></div>';
    document.body.appendChild(overlay);
    var dialog = $('.lightbox-dialog', overlay);
    var img = $('.lightbox-img', overlay);
    var titleEl = $('.lightbox-title', overlay);
    var capEl = $('.lightbox-caption', overlay);
    var counter = $('.lightbox-counter', overlay);
    var closeBtn = $('.lightbox-close', overlay);
    var prevBtn = $('.lightbox-prev', overlay);
    var nextBtn = $('.lightbox-next', overlay);

    function itemFor(i) { return triggers[i]; }
    function render(i) {
      index = (i + triggers.length) % triggers.length;
      var t = itemFor(index);
      var image = $('img', t);
      var full = t.getAttribute('href') || (image && image.getAttribute('src')) || '';
      var title = t.getAttribute('data-lightbox-title') || (image && image.getAttribute('alt')) || 'Screenshot';
      var caption = t.getAttribute('data-lightbox-caption') || '';
      img.src = full;
      img.alt = caption ? title + ' — ' + caption : title;
      titleEl.textContent = title;
      capEl.textContent = caption;
      counter.textContent = (index + 1) + ' / ' + triggers.length;
      var multiple = triggers.length > 1;
      prevBtn.hidden = !multiple;
      nextBtn.hidden = !multiple;
    }
    function focusable() { return $$('button:not([hidden]), [href], [tabindex]:not([tabindex="-1"])', dialog).filter(function (n) { return !n.disabled && n.offsetParent !== null; }); }
    function open(i, trigger) {
      lastFocus = trigger || document.activeElement;
      render(i);
      overlay.hidden = false;
      document.body.classList.add('lightbox-open');
      closeBtn.focus();
    }
    function close() {
      overlay.hidden = true;
      document.body.classList.remove('lightbox-open');
      img.src = '';
      if (lastFocus && typeof lastFocus.focus === 'function') lastFocus.focus();
    }
    triggers.forEach(function (t, i) {
      t.addEventListener('click', function (e) { e.preventDefault(); open(i, t); });
    });
    closeBtn.addEventListener('click', close);
    prevBtn.addEventListener('click', function () { render(index - 1); closeBtn.focus(); });
    nextBtn.addEventListener('click', function () { render(index + 1); closeBtn.focus(); });
    overlay.addEventListener('click', function (e) { if (e.target === overlay) close(); });
    document.addEventListener('keydown', function (e) {
      if (overlay.hidden) return;
      if (e.key === 'Escape') { e.preventDefault(); close(); }
      else if (e.key === 'ArrowLeft') { e.preventDefault(); render(index - 1); }
      else if (e.key === 'ArrowRight') { e.preventDefault(); render(index + 1); }
      else if (e.key === 'Tab') {
        var f = focusable();
        if (!f.length) return;
        var first = f[0], last = f[f.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
      }
    });
    var touchX = null, touchY = null;
    overlay.addEventListener('touchstart', function (e) { if (e.touches.length === 1) { touchX = e.touches[0].clientX; touchY = e.touches[0].clientY; } }, { passive: true });
    overlay.addEventListener('touchend', function (e) {
      if (touchX === null || !e.changedTouches.length) return;
      var dx = e.changedTouches[0].clientX - touchX;
      var dy = e.changedTouches[0].clientY - touchY;
      touchX = null; touchY = null;
      if (Math.abs(dx) > 48 && Math.abs(dx) > Math.abs(dy)) render(index + (dx < 0 ? 1 : -1));
    }, { passive: true });
  }

  /* ---------- Header + mega menu ---------- */
  function initHeader() {
    var header = $('[data-header]');
    if (!header) return;
    var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 8); };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    var items = $$('[data-mega]', header);
    var scrim = $('[data-mega-scrim]');
    var openTimer = null;
    var closeTimer = null;

    function setOpen(item, open) {
      item.classList.toggle('is-open', open);
      var btn = $('.nav-trigger', item);
      if (btn) btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    }
    function closeAll(except) {
      items.forEach(function (it) { if (it !== except) setOpen(it, false); });
      if (scrim) scrim.classList.toggle('is-visible', !!except);
    }
    function open(item) {
      closeAll(item);
      setOpen(item, true);
    }

    items.forEach(function (item) {
      var btn = $('.nav-trigger', item);
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        clearTimeout(openTimer);
        if (item.classList.contains('is-open')) closeAll(null); else open(item);
      });
      item.addEventListener('mouseenter', function () {
        if (!fineHover.matches) return;
        clearTimeout(closeTimer);
        clearTimeout(openTimer);
        openTimer = setTimeout(function () { open(item); }, 90);
      });
      item.addEventListener('mouseleave', function () {
        if (!fineHover.matches) return;
        clearTimeout(openTimer);
        closeTimer = setTimeout(function () { if (item.classList.contains('is-open')) closeAll(null); }, 220);
      });
      item.addEventListener('focusout', function (e) {
        if (item.contains(e.relatedTarget)) return;
        setTimeout(function () {
          if (item.contains(document.activeElement)) return;
          setOpen(item, false);
          if (scrim && !items.some(function (i) { return i.classList.contains('is-open'); })) scrim.classList.remove('is-visible');
        }, 0);
      });
      item.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { closeAll(null); btn.focus(); }
        if (e.key === 'ArrowDown' && document.activeElement === btn) {
          e.preventDefault();
          open(item);
          var first = $('.mega a', item);
          if (first) first.focus();
        }
      });
    });
    document.addEventListener('click', function (e) {
      if (!e.target.closest('[data-mega]')) closeAll(null);
    });
    if (scrim) scrim.addEventListener('click', function () { closeAll(null); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeAll(null); });
    $$('.mega a', header).forEach(function (a) { a.addEventListener('click', function () { closeAll(null); }); });

    var toggle = $('[data-nav-toggle]');
    var mobile = $('#mobile-nav');
    if (toggle && mobile) {
      var setMobile = function (show) {
        mobile.toggleAttribute('hidden', !show);
        toggle.setAttribute('aria-expanded', show ? 'true' : 'false');
        toggle.setAttribute('aria-label', show ? 'Close menu' : 'Open menu');
        $('.material-symbols-outlined', toggle).textContent = show ? 'close' : 'menu';
        document.body.style.overflow = show ? 'hidden' : '';
      };
      toggle.addEventListener('click', function () { setMobile(mobile.hasAttribute('hidden')); });
      $$('a', mobile).forEach(function (a) { a.addEventListener('click', function () { setMobile(false); }); });
      window.addEventListener('resize', function () { if (window.innerWidth > 1080 && !mobile.hasAttribute('hidden')) setMobile(false); });
    }
  }

  /* ---------- Reveal + rotator ---------- */
  function initReveal() {
    var els = $$('.reveal');
    if (!('IntersectionObserver' in window)) { els.forEach(function (el) { el.classList.add('is-in'); }); return; }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); } });
    }, { rootMargin: '0px 0px -8% 0px' });
    els.forEach(function (el) { io.observe(el); });
  }

  function initRotator() {
    var el = $('[data-rotator]');
    if (!el) return;
    var words;
    try { words = JSON.parse(el.getAttribute('data-rotator') || '[]'); } catch (_) { words = []; }
    if (words.length < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    var i = 0;
    setInterval(function () {
      i = (i + 1) % words.length;
      var span = document.createElement('span');
      span.className = 'rotator-word';
      span.textContent = words[i];
      el.replaceChildren(span);
    }, 2600);
  }

  /* ---------- Feature explorer (accordion + search) ---------- */
  function initFeatureExplorer() {
    var root = $('[data-feature-explorer]');
    if (!root) return;
    var groups = $$('details.acc', root);
    var search = $('[data-feature-search]', root);
    var toggleAll = $('[data-toggle-all]', root);
    var empty = $('[data-feature-empty]', root);

    function openFromHash() {
      var id = decodeURIComponent(location.hash.replace('#', ''));
      var target = id ? document.getElementById(id) : null;
      if (target && target.matches('details.acc')) {
        target.open = true;
        setTimeout(function () { target.scrollIntoView({ behavior: 'smooth', block: 'start' }); }, 40);
      }
    }
    openFromHash();
    window.addEventListener('hashchange', openFromHash);

    function syncToggleLabel() {
      if (!toggleAll) return;
      var visible = groups.filter(function (g) { return !g.hidden; });
      toggleAll.textContent = visible.length && visible.every(function (g) { return g.open; }) ? 'Collapse all' : 'Expand all';
    }
    groups.forEach(function (g) { g.addEventListener('toggle', syncToggleLabel); });
    if (toggleAll) {
      toggleAll.addEventListener('click', function () {
        var visible = groups.filter(function (g) { return !g.hidden; });
        var allOpen = visible.every(function (g) { return g.open; });
        visible.forEach(function (g) { g.open = !allOpen; });
        syncToggleLabel();
      });
    }

    function highlight(node, q) {
      var text = node.getAttribute('data-raw');
      if (text === null) { text = node.textContent; node.setAttribute('data-raw', text); }
      if (!q) { node.textContent = text; return; }
      node.replaceChildren();
      var lower = text.toLowerCase();
      var i = 0;
      var at;
      while ((at = lower.indexOf(q, i)) !== -1) {
        node.append(text.slice(i, at));
        var m = document.createElement('mark');
        m.textContent = text.slice(at, at + q.length);
        node.append(m);
        i = at + q.length;
      }
      node.append(text.slice(i));
    }

    if (search) {
      search.addEventListener('input', function () {
        var q = search.value.trim().toLowerCase();
        var shown = 0;
        groups.forEach(function (g) {
          var groupHit = q !== '' && ($('.acc-title', g).textContent || '').toLowerCase().indexOf(q) !== -1;
          var anyItem = false;
          $$('.acc-item', g).forEach(function (it) {
            var hit = !q || groupHit || it.textContent.toLowerCase().indexOf(q) !== -1;
            it.hidden = !hit;
            if (hit) anyItem = true;
            $$('[data-hl]', it).forEach(function (n) { highlight(n, q); });
          });
          g.hidden = !anyItem;
          if (q && anyItem) g.open = true;
          if (anyItem) shown += 1;
        });
        if (empty) empty.hidden = shown !== 0;
        syncToggleLabel();
      });
    }
    syncToggleLabel();
  }

  /* ---------- Contact / demo form ---------- */
  function initContactForm() {
    var form = $('[data-contact-form]');
    if (!form) return;
    var status = $('[data-form-status]', form);
    var qEl = $('[data-captcha-question]', form);
    var refresh = $('[data-captcha-refresh]', form);
    var submit = $('[data-submit]', form);
    var state = { token: '', sending: false };
    var params = new URLSearchParams(location.search);

    function preselect(name, value) {
      var sel = form.elements[name];
      if (sel && value && Array.prototype.some.call(sel.options, function (o) { return o.value === value; })) sel.value = value;
    }
    preselect('type', params.get('type'));
    var btype = form.elements.businessType;
    if (btype && params.get('business')) {
      Array.prototype.forEach.call(btype.options, function (o) { if (o.getAttribute('data-id') === params.get('business')) btype.value = o.value; });
    }

    function fieldOf(name) { return form.elements[name]; }
    function setError(name, msg) {
      var el = fieldOf(name);
      if (!el) return;
      var wrap = el.closest('.field');
      var err = wrap ? $('.field-error', wrap) : null;
      if (wrap) wrap.classList.toggle('has-error', !!msg);
      if (err) err.textContent = msg || '';
      el.setAttribute('aria-invalid', msg ? 'true' : 'false');
    }
    function showStatus(kind, msg) {
      if (!status) return;
      status.className = 'form-status ' + (kind === 'ok' ? 'ok' : 'err');
      var ic = document.createElement('span');
      ic.className = 'material-symbols-outlined';
      ic.textContent = kind === 'ok' ? 'check_circle' : 'error';
      var tx = document.createElement('span');
      tx.textContent = msg;
      status.replaceChildren(ic, tx);
      status.hidden = false;
      status.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
    function setQuestion(text) {
      if (!qEl) return;
      var ic = document.createElement('span');
      ic.className = 'material-symbols-outlined';
      ic.textContent = 'shield';
      qEl.replaceChildren(ic, text);
    }

    function loadCaptcha() {
      state.token = '';
      setQuestion('Loading…');
      if (fieldOf('captchaAnswer')) fieldOf('captchaAnswer').value = '';
      if (refresh) refresh.disabled = true;
      return fetch(API + '/public/captcha', { credentials: 'same-origin', cache: 'no-store' })
        .then(function (r) { captureCsrf(r); return r.ok ? r.json() : Promise.reject(new Error('HTTP ' + r.status)); })
        .then(function (d) {
          state.token = d.captchaToken || d.token || '';
          if (d.csrfToken) CSRF = d.csrfToken;
          if (!state.token) throw new Error('no token');
          var q = d.question || ('What is ' + d.num1 + ' + ' + d.num2 + '?');
          setQuestion(q.replace(/^What is\s*/i, '').replace(/\?$/, '') + ' = ?');
        })
        .catch(function () {
          setQuestion('Unavailable');
          setError('captchaAnswer', 'The security check could not load. Select "New check" to try again.');
        })
        .finally(function () { if (refresh) refresh.disabled = false; });
    }

    function value(n) { return ((fieldOf(n) || {}).value || '').trim(); }
    function syncDemoHints() {
      var isDemo = value('type') === 'demo';
      $$('[data-demo-only]', form).forEach(function (el) {
        el.style.display = isDemo ? '' : 'none';
      });
    }
    function validate() {
      var ok = true;
      var isDemo = value('type') === 'demo';
      ['name', 'email', 'phone', 'business', 'businessType', 'approximateUsers', 'preferredDate', 'preferredTime', 'message', 'captchaAnswer'].forEach(function (n) { setError(n, ''); });
      if (value('name').length < 2) { setError('name', 'Please enter the contact person name.'); ok = false; }
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value('email'))) { setError('email', 'Please enter a valid email address.'); ok = false; }
      var digits = value('phone').replace(/\D/g, '');
      if (isDemo && digits.length < 10) { setError('phone', 'Please enter a phone number with 10 to 15 digits.'); ok = false; }
      if (value('phone') && (digits.length < 10 || digits.length > 15)) { setError('phone', 'Enter 10 to 15 digits, or leave it blank.'); ok = false; }
      if (isDemo && value('business').length < 2) { setError('business', 'Please enter your business name.'); ok = false; }
      if (isDemo && !value('businessType')) { setError('businessType', 'Please select your business category.'); ok = false; }
      if (isDemo && !value('approximateUsers')) { setError('approximateUsers', 'Please select approximate users.'); ok = false; }
      if (isDemo && !value('preferredDate')) { setError('preferredDate', 'Please choose a preferred demo date.'); ok = false; }
      if (isDemo && !value('preferredTime')) { setError('preferredTime', 'Please choose a preferred demo time.'); ok = false; }
      if (value('message').length < 10) { setError('message', 'Please add a few more details (at least 10 characters).'); ok = false; }
      if (!/^\d+$/.test(value('captchaAnswer'))) { setError('captchaAnswer', 'Please answer the security check with a number.'); ok = false; }
      return ok;
    }

    if (refresh) refresh.addEventListener('click', function () { setError('captchaAnswer', ''); loadCaptcha(); });
    ['name', 'email', 'phone', 'business', 'businessType', 'approximateUsers', 'preferredDate', 'preferredTime', 'message', 'captchaAnswer'].forEach(function (n) {
      var el = fieldOf(n);
      if (el) el.addEventListener('input', function () { setError(n, ''); });
      if (el) el.addEventListener('change', function () { setError(n, ''); });
    });
    if (fieldOf('type')) fieldOf('type').addEventListener('change', syncDemoHints);
    syncDemoHints();

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (state.sending) return;
      if (status) status.hidden = true;
      if (!validate()) {
        var bad = $('.has-error .input, .has-error .textarea, .has-error .select', form);
        if (bad) bad.focus();
        return;
      }
      if (!state.token) { loadCaptcha(); setError('captchaAnswer', 'Please answer the new security check.'); return; }
      var business = value('business');
      var payload = {
        type: value('type') || 'general',
        name: value('name'),
        contactPerson: value('name'),
        email: value('email'),
        phone: value('phone'),
        business: business,
        businessName: business,
        businessType: value('businessType'),
        businessCategory: value('businessType'),
        approximateUsers: value('approximateUsers'),
        preferredDate: value('preferredDate'),
        preferredTime: value('preferredTime'),
        preferredDetails: value('preferredDetails'),
        preferredDemoDetails: value('preferredDetails'),
        subject: business ? 'Enquiry from ' + business : '',
        message: value('message'),
        website: value('website'),
        captchaToken: state.token,
        captchaAnswer: value('captchaAnswer')
      };
      state.sending = true;
      var label = submit ? submit.textContent : '';
      if (submit) { submit.disabled = true; submit.textContent = 'Sending…'; }
      fetch(API + '/public/contact', {
        method: 'POST',
        credentials: 'same-origin',
        headers: publicHeaders({ 'Content-Type': 'application/json' }),
        body: JSON.stringify(payload)
      })
        .then(function (r) { return r.json().catch(function () { return {}; }).then(function (d) { return { ok: r.ok, d: d }; }); })
        .then(function (res) {
          if (res.ok && res.d.success) {
            form.reset();
            syncDemoHints();
            showStatus('ok', res.d.message || 'Thank you. We will be in touch shortly.');
          } else {
            var msg = res.d.error || 'We could not send your message. Please try again.';
            if (/security|captcha|verification/i.test(msg)) setError('captchaAnswer', 'That answer was not right. Please try the new check.');
            else showStatus('err', msg);
          }
          loadCaptcha();
        })
        .catch(function () {
          showStatus('err', 'Network error. Please check your connection, or email ' + CONTACT_EMAIL + '.');
          loadCaptcha();
        })
        .finally(function () {
          state.sending = false;
          if (submit) { submit.disabled = false; submit.textContent = label; }
        });
    });

    loadCaptcha();
  }

  /* ---------- Public bug report form ---------- */
  function initBugForm() {
    var form = $('[data-bug-form]');
    if (!form) return;
    var status = $('[data-form-status]', form);
    var qEl = $('[data-captcha-question]', form);
    var refresh = $('[data-captcha-refresh]', form);
    var submit = $('[data-submit]', form);
    var state = { token: '', sending: false };

    function fieldOf(name) { return form.elements[name]; }
    function value(n) { return ((fieldOf(n) || {}).value || '').trim(); }
    function setError(name, msg) {
      var el = fieldOf(name);
      if (!el) return;
      var wrap = el.closest('.field');
      var err = wrap ? $('.field-error', wrap) : null;
      if (wrap) wrap.classList.toggle('has-error', !!msg);
      if (err) err.textContent = msg || '';
      el.setAttribute('aria-invalid', msg ? 'true' : 'false');
    }
    function showStatus(kind, msg) {
      if (!status) return;
      status.className = 'form-status ' + (kind === 'ok' ? 'ok' : 'err');
      var ic = document.createElement('span');
      ic.className = 'material-symbols-outlined';
      ic.textContent = kind === 'ok' ? 'check_circle' : 'error';
      var tx = document.createElement('span');
      tx.textContent = msg;
      status.replaceChildren(ic, tx);
      status.hidden = false;
      status.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
    function setQuestion(text) {
      if (!qEl) return;
      var ic = document.createElement('span');
      ic.className = 'material-symbols-outlined';
      ic.textContent = 'shield';
      qEl.replaceChildren(ic, text);
    }
    function loadCaptcha() {
      state.token = '';
      setQuestion('Loading…');
      if (fieldOf('captchaAnswer')) fieldOf('captchaAnswer').value = '';
      if (refresh) refresh.disabled = true;
      return fetch(API + '/public/captcha', { credentials: 'same-origin', cache: 'no-store' })
        .then(function (r) { captureCsrf(r); return r.ok ? r.json() : Promise.reject(new Error('HTTP ' + r.status)); })
        .then(function (d) {
          state.token = d.captchaToken || d.token || '';
          if (d.csrfToken) CSRF = d.csrfToken;
          if (!state.token) throw new Error('no token');
          var q = d.question || ('What is ' + d.num1 + ' + ' + d.num2 + '?');
          setQuestion(q.replace(/^What is\s*/i, '').replace(/\?$/, '') + ' = ?');
        })
        .catch(function () {
          setQuestion('Unavailable');
          setError('captchaAnswer', 'The security check could not load. Select "New check" to try again.');
        })
        .finally(function () { if (refresh) refresh.disabled = false; });
    }
    function validate() {
      var ok = true;
      ['subject', 'description', 'pageUrl', 'captchaAnswer'].forEach(function (n) { setError(n, ''); });
      if (value('subject').length < 4) { setError('subject', 'Please enter a short subject.'); ok = false; }
      if (value('description').length < 15) { setError('description', 'Please describe the issue in at least 15 characters.'); ok = false; }
      var email = value('email');
      if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email)) { setError('email', 'Please enter a valid email address or leave it blank.'); ok = false; }
      if (!/^\d+$/.test(value('captchaAnswer'))) { setError('captchaAnswer', 'Please answer the security check with a number.'); ok = false; }
      return ok;
    }
    if (refresh) refresh.addEventListener('click', function () { setError('captchaAnswer', ''); loadCaptcha(); });
    ['subject', 'description', 'email', 'pageUrl', 'captchaAnswer'].forEach(function (n) {
      var el = fieldOf(n);
      if (el) el.addEventListener('input', function () { setError(n, ''); });
    });
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (state.sending) return;
      if (status) status.hidden = true;
      if (!validate()) {
        var bad = $('.has-error .input, .has-error .textarea, .has-error .select', form);
        if (bad) bad.focus();
        return;
      }
      if (!state.token) { loadCaptcha(); setError('captchaAnswer', 'Please answer the new security check.'); return; }
      state.sending = true;
      var label = submit ? submit.textContent : '';
      if (submit) { submit.disabled = true; submit.textContent = 'Sending…'; }
      fetch(API + '/public/bug-report', {
        method: 'POST',
        credentials: 'same-origin',
        headers: publicHeaders({ 'Content-Type': 'application/json' }),
        body: JSON.stringify({
          subject: value('subject'),
          description: value('description'),
          bugType: value('bugType') || 'Other',
          pageUrl: value('pageUrl'),
          name: value('name'),
          email: value('email'),
          environment: value('environment'),
          website: value('website'),
          captchaToken: state.token,
          captchaAnswer: value('captchaAnswer')
        })
      })
        .then(function (r) { return r.json().catch(function () { return {}; }).then(function (d) { return { ok: r.ok, d: d }; }); })
        .then(function (res) {
          if (res.ok && res.d.success) {
            var ref = res.d.reference ? ' Your reference is ' + res.d.reference + '.' : '';
            form.reset();
            showStatus('ok', (res.d.message || 'Thank you. Your report has been submitted.') + ref);
          } else {
            var msg = res.d.error || 'We could not submit your report. Please try again.';
            if (/security|captcha|verification/i.test(msg)) setError('captchaAnswer', 'That answer was not right. Please try the new check.');
            else showStatus('err', msg);
          }
          loadCaptcha();
        })
        .catch(function () {
          showStatus('err', 'Network error. Please check your connection, or email ' + CONTACT_EMAIL + '.');
          loadCaptcha();
        })
        .finally(function () {
          state.sending = false;
          if (submit) { submit.disabled = false; submit.textContent = label; }
        });
    });
    loadCaptcha();
  }

  function boot() {
    initHeader();
    initReveal();
    initRotator();
    initFeatureExplorer();
    initContactForm();
    initBugForm();
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot, { once: true });
  else boot();
})();

/* ---------- Pricing calculator (server-validated quote) ---------- */
(function () {
  'use strict';
  function bootPricing() {
    var root = document.querySelector('[data-pricing-app]');
    if (!root) return;
    var API = (document.querySelector('meta[name="oxy-api"]') || {}).content || '../api';
    var CSRF = '';
    var state = { pricing: null, quote: null };

    function el(sel) { return root.querySelector(sel); }
    function money(sym, n) {
      var v = Number(n || 0);
      try { return (sym || '') + v.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }
      catch (_) { return (sym || '') + v.toFixed(2); }
    }
    function esc(s) { return String(s == null ? '' : s); }
    var form = el('[data-pricing-form]');
    var branchesInput = form ? form.elements.branches : null;
    var cycleSelect = form ? form.elements.billingCycle : null;
    var calcBtn = el('[data-pricing-calculate]');
    var statusEl = el('[data-pricing-status]');
    var breakdown = el('[data-pricing-breakdown]');
    var cycleWrap = el('[data-pricing-cycle-wrap]');
    var planWrap = el('[data-pricing-plan-wrap]');
    var planSelect = form ? form.elements.planId : null;
    var planHint = el('[data-pricing-plan-hint]');
    var addonWrap = el('[data-pricing-addons-wrap]');
    var addonList = el('[data-pricing-addon-list]');
    var discountInput = form ? form.elements.discountCode : null;
    var unconf = el('[data-pricing-unconfigured]');
    var checkoutLink = el('[data-pricing-checkout]');
    var enquiryLink = el('[data-pricing-enquiry]');
    function selectedAddons() {
      if (!addonList) return [];
      var out = [];
      addonList.querySelectorAll('[data-pricing-addon-id]').forEach(function (row) {
        var qtyInput = row.querySelector('input[type="number"]');
        var qty = qtyInput ? parseInt(qtyInput.value || '0', 10) : 0;
        if (qty > 0) out.push({ id: row.getAttribute('data-pricing-addon-id'), quantity: qty });
      });
      return out;
    }

    function setStatus(msg) { if (statusEl) statusEl.textContent = msg; }
    function setFieldError(name, msg) {
      var field = form ? form.elements[name] : null;
      if (!field) return;
      var wrap = field.closest('.field');
      var err = wrap ? wrap.querySelector('.field-error') : null;
      if (wrap) wrap.classList.toggle('has-error', !!msg);
      if (err) err.textContent = msg || '';
      field.setAttribute('aria-invalid', msg ? 'true' : 'false');
    }

    function renderPricing(p) {
      state.pricing = p;
      var configured = !!(p && p.configured);
      var sym = (p && p.currencySymbol) || (p && p.currency) || '';
      var plans = (p && Array.isArray(p.plans)) ? p.plans.filter(function (pl) { return pl && pl.active !== false && pl.configured !== false; }) : [];
      if (unconf) unconf.hidden = configured;
      if (calcBtn) calcBtn.disabled = !configured;
      if (cycleWrap) cycleWrap.hidden = !configured;
      if (el('[data-pricing-plan-name]') && p && p.planName) el('[data-pricing-plan-name]').textContent = p.planName;
      if (el('[data-pricing-plan-summary]') && p && p.planSummary) el('[data-pricing-plan-summary]').textContent = p.planSummary;
      var rateEl = el('[data-pricing-rate]');
      if (rateEl) {
        if (configured) {
          var activePlan = plans.find(function (pl) { return planSelect && pl.id === planSelect.value; }) || plans[0] || null;
          var shownBase = activePlan ? activePlan.basePrice : p.baseSubscription;
          var shownRate = activePlan ? activePlan.additionalBranchPrice : p.branchAddOnRate;
          var shownIncluded = activePlan ? Number(activePlan.includedBranches || 1) : 1;
          rateEl.hidden = false;
          rateEl.textContent = money(sym, shownBase) + ' base per billing period · ' + shownIncluded + ' branch' + (shownIncluded === 1 ? '' : 'es') + ' included · ' + money(sym, shownRate) + ' per additional branch' + (Number(p.taxRate) > 0 ? ' · ' + Number(p.taxRate) + '% ' + (p.taxLabel || 'tax') : '');
        } else { rateEl.hidden = true; }
      }
      var incEl = el('[data-pricing-inclusions]');
      if (incEl) {
        incEl.replaceChildren();
        var items = (p && p.inclusions && p.inclusions.length) ? p.inclusions : ['One branch included in the base subscription', 'Additional branches as paid add-ons', 'Applicable taxes calculated at checkout'];
        items.forEach(function (it) {
          var li = document.createElement('li');
          var ic = document.createElement('span'); ic.className = 'material-symbols-outlined'; ic.textContent = 'check_circle';
          li.append(ic, document.createTextNode(it));
          incEl.append(li);
        });
      }
      var addWrap = el('[data-pricing-addons-wrap]');
      var addEl = el('[data-pricing-addons]');
      if (addWrap && addEl) {
        addEl.replaceChildren();
        var addons = (p && Array.isArray(p.addons)) ? p.addons : [];
        addWrap.hidden = addons.length === 0;
        addons.forEach(function (it) {
          var li = document.createElement('li');
          var ic = document.createElement('span'); ic.className = 'material-symbols-outlined'; ic.textContent = 'check_circle';
          li.append(ic, document.createTextNode(it));
          addEl.append(li);
        });
      }
      var notesEl = el('[data-pricing-notes]');
      if (notesEl) {
        var notes = (p && p.notes) || '';
        notesEl.hidden = !notes;
        notesEl.textContent = notes;
      }
      if (cycleSelect && p && Array.isArray(p.billingCycles)) {
        cycleSelect.replaceChildren();
        p.billingCycles.forEach(function (c) {
          var o = document.createElement('option');
          o.value = c.key;
          o.textContent = c.label + (Number(c.discountPct) > 0 ? ' (' + Number(c.discountPct) + '% off)' : '');
          if (c.key === p.defaultCycle) o.selected = true;
          cycleSelect.append(o);
        });
      }
      if (planWrap && planSelect) {
        planWrap.hidden = !configured || plans.length === 0;
        if (plans.length) {
          var prevPlan = planSelect.value;
          planSelect.replaceChildren();
          plans.forEach(function (pl, idx) {
            var o = document.createElement('option');
            o.value = pl.id;
            o.textContent = (pl.name || pl.id) + (Number(pl.trialDays) > 0 ? ' · ' + pl.trialDays + '-day trial' : '');
            if ((prevPlan && prevPlan === pl.id) || (!prevPlan && idx === 0)) o.selected = true;
            planSelect.append(o);
          });
        }
      }
      if (planHint) {
        var curPlan = plans.find(function (pl) { return planSelect && pl.id === planSelect.value; }) || plans[0] || null;
        planHint.textContent = curPlan && curPlan.summary ? curPlan.summary : 'Choose the plan that matches your organisation.';
      }
      var catalog = (p && Array.isArray(p.addonCatalog) && p.addonCatalog.length) ? p.addonCatalog.filter(function (ad) { return ad && ad.price !== null && ad.price !== undefined; }) : [];
      if (addonWrap && addonList) {
        addonWrap.hidden = !configured || catalog.length === 0;
        addonList.replaceChildren();
        catalog.forEach(function (ad) {
          var row = document.createElement('div');
          row.className = 'pricing-addon-row';
          row.setAttribute('data-pricing-addon-id', ad.id);
          var info = document.createElement('div');
          var strong = document.createElement('strong'); strong.textContent = ad.label || ad.id;
          var small = document.createElement('small'); small.style.display = 'block'; small.style.color = 'var(--muted)';
          small.textContent = money(sym, ad.price) + ' per ' + (ad.unit === 'cycle' ? 'billing cycle' : 'month');
          info.append(strong, small);
          var qty = document.createElement('input');
          qty.type = 'number'; qty.min = '0'; qty.max = '1000'; qty.step = '1'; qty.value = '0';
          qty.className = 'input'; qty.style.maxWidth = '92px';
          qty.setAttribute('aria-label', 'Quantity for ' + (ad.label || ad.id));
          qty.addEventListener('change', function () { if (state.pricing && state.pricing.configured) calculate(true); });
          row.append(info, qty);
          addonList.append(row);
        });
      }
      if (checkoutLink) {
        checkoutLink.hidden = !(configured && p && p.checkoutEnabled);
        checkoutLink.setAttribute('aria-disabled', (configured && p && p.checkoutEnabled) ? 'false' : 'true');
      }
      if (!configured) {
        state.quote = null;
        if (breakdown) breakdown.replaceChildren();
        setStatus('Pricing is not published yet. Enquire for a tailored quote.');
      } else {
        setStatus('Rates shown are configured by OxyFit. Calculate a total for your branch count.');
      }
      if (configured) calculate(true);
    }

    function calculate(silent) {
      var p = state.pricing;
      if (!p || !p.configured) return;
      var raw = branchesInput ? String(branchesInput.value || '').trim() : '';
      setFieldError('branches', '');
      if (!/^\d+$/.test(raw)) { setFieldError('branches', 'Please enter a whole number of branches.'); return; }
      var n = parseInt(raw, 10);
      if (n < 1 || n > 500) { setFieldError('branches', 'Number of branches must be between 1 and 500.'); return; }
      if (calcBtn) calcBtn.disabled = true;
      setStatus('Calculating…');
      fetch(API + '/public/pricing/quote', {
        method: 'POST',
        credentials: 'same-origin',
        headers: Object.assign({ 'Content-Type': 'application/json', Accept: 'application/json' }, CSRF ? { 'X-CSRF-Token': CSRF } : {}),
        body: JSON.stringify({
          branches: n,
          billingCycle: cycleSelect ? cycleSelect.value : '',
          planId: planSelect ? planSelect.value : '',
          addons: selectedAddons(),
          discountCode: discountInput ? discountInput.value.trim() : ''
        })
      })
        .then(function (r) {
          try { var h = r.headers.get('X-CSRF-Token'); if (h) CSRF = h; } catch (_) {}
          return r.json().catch(function () { return {}; }).then(function (d) { return { ok: r.ok, d: d }; });
        })
        .then(function (res) {
          if (calcBtn) calcBtn.disabled = false;
          if (res.ok && res.d.success && res.d.quote) {
            state.quote = res.d.quote;
            renderQuote(res.d.quote);
            setStatus('Quote calculated on the server using the current configured rates.');
          } else {
            state.quote = null;
            var msg = res.d.error || 'Could not calculate a quote.';
            setFieldError('branches', msg);
            setStatus(msg);
            if (!silent && breakdown) breakdown.replaceChildren();
          }
        })
        .catch(function () {
          if (calcBtn) calcBtn.disabled = false;
          setStatus('Network error. Please try again or email us for a quote.');
        });
    }

    function renderQuote(q) {
      if (!breakdown) return;
      var sym = q.currencySymbol || q.currency || '';
      breakdown.replaceChildren();
      function row(label, value, cls) {
        var d = document.createElement('div'); d.className = 'row' + (cls ? ' ' + cls : '');
        var l = document.createElement('span'); l.textContent = label;
        var v = document.createElement('span'); v.textContent = value;
        d.append(l, v); breakdown.append(d);
      }
      if (q.planName) row('Selected plan', q.planName + (Number(q.trialDays) > 0 ? ' (' + q.trialDays + '-day trial available)' : ''));
      row('Base subscription (' + q.billingCycleLabel + ')', money(sym, q.baseSubscription));
      row('Included branches', String(q.includedBranches));
      row('Additional branches × add-on rate', q.additionalBranches + ' × ' + money(sym, q.branchAddOnRate) + ' = ' + money(sym, q.branchAddOns));
      if (Array.isArray(q.addonLines) && q.addonLines.length) {
        q.addonLines.forEach(function (line) {
          row('Add-on: ' + line.label + ' × ' + line.quantity, money(sym, line.total));
        });
      }
      if (q.billingMonths > 1) row('Billing period', q.billingMonths + ' months');
      if (Number(q.cycleDiscountAmount) > 0) row('Cycle discount (' + q.discountPct + '%)', '−' + money(sym, q.cycleDiscountAmount));
      if (q.discountCode && Number(q.promoDiscountAmount) > 0) row('Promotion ' + q.discountCode.code + ' (' + q.discountCode.label + ')', '−' + money(sym, q.promoDiscountAmount));
      row('Subtotal', money(sym, q.subtotal));
      row((q.taxLabel || 'Applicable taxes') + ' (' + Number(q.taxRate) + '%)', money(sym, q.taxAmount));
      row('Total payable', money(sym, q.total), 'total');

      var summary = 'Subscription quote: ' + q.branches + ' branch(es), ' + q.billingCycleLabel + ' billing. ' + q.formula + '. Total: ' + money(sym, q.total) + ' (base ' + money(sym, q.baseSubscription) + ', additional branches ' + q.additionalBranches + ' × ' + money(sym, q.branchAddOnRate) + ' = ' + money(sym, q.branchAddOns) + ', taxes ' + money(sym, q.taxAmount) + ').';
      var params = new URLSearchParams({ type: 'subscription', branches: String(q.branches), cycle: q.billingCycle });
      if (q.planId && q.planId !== 'default') params.set('plan', q.planId);
      if (q.discountCode && q.discountCode.code) params.set('promo', q.discountCode.code);
      var target = 'contact?' + params.toString() + '#contact-form';
      if (enquiryLink) enquiryLink.href = target;
      if (checkoutLink) {
        checkoutLink.href = target;
        var allowed = !!(state.pricing && state.pricing.checkoutEnabled);
        checkoutLink.setAttribute('aria-disabled', allowed ? 'false' : 'true');
        if (allowed) checkoutLink.hidden = false;
      }
      var msgField = document.querySelector('[data-contact-form] [name="message"]');
      if (msgField && !msgField.value.trim()) {
        var pref = summary;
        var pre = (state.pricing && state.pricing.planName) || 'OxyFit Subscription';
        msgField.value = 'I would like to proceed with ' + pre + '. ' + pref;
      }
    }

    var initial = null;
    try { initial = JSON.parse(root.getAttribute('data-initial-pricing') || 'null'); } catch (_) { initial = null; }
    if (initial) renderPricing(initial);
    if (!initial) {
      fetch(API + '/public/pricing', { credentials: 'same-origin', cache: 'no-store' })
        .then(function (r) { return r.json().catch(function () { return {}; }); })
        .then(function (d) {
          var p = d && d.pricing;
          if (!p) throw new Error('no pricing');
          renderPricing(p);
        })
        .catch(function () {
          setStatus('Pricing could not load right now. Please refresh or contact us for a quote.');
          if (unconf) unconf.hidden = false;
        });
    }
    if (form) {
      form.addEventListener('submit', function (e) { e.preventDefault(); calculate(false); });
      if (branchesInput) branchesInput.addEventListener('input', function () { setFieldError('branches', ''); });
      if (cycleSelect) cycleSelect.addEventListener('change', function () { if (state.pricing && state.pricing.configured) calculate(true); });
      if (planSelect) planSelect.addEventListener('change', function () { if (state.pricing && state.pricing.configured) { renderPricing(state.pricing); } });
      if (discountInput) discountInput.addEventListener('input', function () { setFieldError('discountCode', ''); });
      if (calcBtn) calcBtn.addEventListener('click', function () { calculate(false); });
    }
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', bootPricing, { once: true });
  else bootPricing();
})();

document.addEventListener('DOMContentLoaded', initLightbox);
