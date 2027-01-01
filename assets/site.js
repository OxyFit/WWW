/* OxyFit public website — navigation, feature explorer, contact/demo form and public bug reporting. */
(function () {
  'use strict';

  var apiMeta = document.querySelector('meta[name="oxy-api"]');
  var API = (apiMeta && apiMeta.content) || '../api';
  var contactEmailMeta = document.querySelector('meta[name="oxy-contact-email"]');
  var CONTACT_EMAIL = (contactEmailMeta && contactEmailMeta.content) || 'enquiry@oxyfit.org';
  var CONTACT_URL = 'https://www.oxyfit.org/contact';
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

  /* ---------- Header, mega menu and mobile navigation ---------- */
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
      if (!btn) return;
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
          var first = $('.mega a, .nav-drop a', item);
          if (first) first.focus();
        }
      });
    });
    document.addEventListener('click', function (e) {
      if (!e.target.closest('[data-mega]')) closeAll(null);
    });
    if (scrim) scrim.addEventListener('click', function () { closeAll(null); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeAll(null); });
    $$('.mega a, .nav-drop a', header).forEach(function (a) { a.addEventListener('click', function () { closeAll(null); }); });

    var toggle = $('[data-nav-toggle]');
    var mobile = $('#mobile-nav');
    if (toggle && mobile) {
      var setMobile = function (show) {
        mobile.toggleAttribute('hidden', !show);
        toggle.setAttribute('aria-expanded', show ? 'true' : 'false');
        toggle.setAttribute('aria-label', show ? 'Close menu' : 'Open menu');
        var ico = $('.material-symbols-outlined', toggle);
        if (ico) ico.textContent = show ? 'close' : 'menu';
        document.body.style.overflow = show ? 'hidden' : '';
        if (show) closeAll(null);
      };
      toggle.addEventListener('click', function () { setMobile(mobile.hasAttribute('hidden')); });
      $$('a', mobile).forEach(function (a) { a.addEventListener('click', function () { setMobile(false); }); });
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !mobile.hasAttribute('hidden')) { setMobile(false); toggle.focus(); } });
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
    var messageField = form.elements.message;
    if (messageField && !messageField.value.trim()) {
      var prefill = [];
      if (params.get('cycle')) prefill.push('Billing cycle: ' + params.get('cycle'));
      if (params.get('branches')) prefill.push('Total branches: ' + params.get('branches'));
      if (params.get('package')) prefill.push('Branch package: ' + params.get('package'));
      if (params.get('enterprise') === '1') prefill.push('Enterprise enquiry');
      if (prefill.length) {
        messageField.value = 'I would like a subscription quote. ' + prefill.join('; ') + '. Please confirm pricing and next steps.';
      }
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
    function loadFormToken() {
      state.token = '';
      return fetch(API + '/public/form-token?scope=contact', { credentials: 'same-origin', cache: 'no-store' })
        .then(function (r) { captureCsrf(r); return r.ok ? r.json() : Promise.reject(new Error('HTTP ' + r.status)); })
        .then(function (d) {
          state.token = d.formToken || '';
          if (d.csrfToken) CSRF = d.csrfToken;
          if (!state.token) throw new Error('no token');
        })
        .catch(function () { state.token = ''; });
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
      ['name', 'email', 'phone', 'business', 'businessType', 'approximateUsers', 'preferredDate', 'preferredTime', 'message'].forEach(function (n) { setError(n, ''); });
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
      return ok;
    }

    ['name', 'email', 'phone', 'business', 'businessType', 'approximateUsers', 'preferredDate', 'preferredTime', 'message'].forEach(function (n) {
      var el = fieldOf(n);
      if (el) el.addEventListener('input', function () { setError(n, ''); });
      if (el) el.addEventListener('change', function () { setError(n, ''); });
    });
    if (fieldOf('type')) fieldOf('type').addEventListener('change', syncDemoHints);
    syncDemoHints();
    var contactStarted = false;
    form.addEventListener('focusin', function () {
      if (contactStarted) return;
      contactStarted = true;
      if (window.oxyfitAnalytics) window.oxyfitAnalytics.track('form_started', { form_id: 'contact' });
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
      if (!state.token) { loadFormToken(); showStatus('err', 'Your form session expired. Please submit again.'); return; }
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
        formToken: state.token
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
            if (window.oxyfitAnalytics) window.oxyfitAnalytics.track('form_completed', { form_id: 'contact' });
            form.reset();
            syncDemoHints();
            showStatus('ok', res.d.message || 'Thank you. We will be in touch shortly.');
          } else {
            var msg = res.d.error || 'We could not send your message. Please try again.';
            showStatus('err', msg);
          }
          loadFormToken();
        })
        .catch(function () {
          showStatus('err', 'Network error. Please check your connection, or email ' + CONTACT_EMAIL + '.');
          loadFormToken();
        })
        .finally(function () {
          state.sending = false;
          if (submit) { submit.disabled = false; submit.textContent = label; }
        });
    });

    loadFormToken();
  }

  /* ---------- Public bug report form ---------- */
  function initBugForm() {
    var form = $('[data-bug-form]');
    if (!form) return;
    var status = $('[data-form-status]', form);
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
    function loadFormToken() {
      state.token = '';
      return fetch(API + '/public/form-token?scope=bug_report', { credentials: 'same-origin', cache: 'no-store' })
        .then(function (r) { captureCsrf(r); return r.ok ? r.json() : Promise.reject(new Error('HTTP ' + r.status)); })
        .then(function (d) {
          state.token = d.formToken || '';
          if (d.csrfToken) CSRF = d.csrfToken;
          if (!state.token) throw new Error('no token');
        })
        .catch(function () { state.token = ''; });
    }
    function validate() {
      var ok = true;
      ['subject', 'description', 'pageUrl'].forEach(function (n) { setError(n, ''); });
      if (value('subject').length < 4) { setError('subject', 'Please enter a short subject.'); ok = false; }
      if (value('description').length < 15) { setError('description', 'Please describe the issue in at least 15 characters.'); ok = false; }
      var email = value('email');
      if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email)) { setError('email', 'Please enter a valid email address or leave it blank.'); ok = false; }
      return ok;
    }
    ['subject', 'description', 'email', 'pageUrl'].forEach(function (n) {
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
      if (!state.token) { loadFormToken(); showStatus('err', 'Your form session expired. Please submit again.'); return; }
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
          formToken: state.token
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
            showStatus('err', msg);
          }
          loadFormToken();
        })
        .catch(function () {
          showStatus('err', 'Network error. Please check your connection, or email ' + CONTACT_EMAIL + '.');
          loadFormToken();
        })
        .finally(function () {
          state.sending = false;
          if (submit) { submit.disabled = false; submit.textContent = label; }
        });
    });
    loadFormToken();
  }

  function boot() {
    initHeader();
    initReveal();
    initRotator();
    initFeatureExplorer();
    initContactForm();
    initBugForm();
    initLightbox();
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot, { once: true });
  else boot();
})();

/* ---------- Pricing cycle switcher and server-validated branch calculator ---------- */
(function () {
  'use strict';
  function bootPricing() {
    var API = (document.querySelector('meta[name="oxy-api"]') || {}).content || '../api';
    var CSRF = '';
    var $ = function (sel, root) { return (root || document).querySelector(sel); };
    var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };

    function money(symbol, value) {
      var n = Number(value || 0);
      var hasPaise = Math.abs(n - Math.round(n)) > 0.004;
      try {
        return (symbol || '') + n.toLocaleString('en-IN', { minimumFractionDigits: hasPaise ? 2 : 0, maximumFractionDigits: 2 });
      } catch (_) {
        return (symbol || '') + (hasPaise ? n.toFixed(2) : String(Math.round(n)));
      }
    }
    function periodText(months) { return months === 1 ? '/ month' : '/ ' + months + ' months'; }
    function summaryText(cycle, baseMonthly, symbol) {
      var months = Math.max(1, Number(cycle.months) || 1);
      var price = Number(cycle.price) || 0;
      var saving = Math.max(0, baseMonthly * months - price);
      var out = months === 1 ? 'Billed monthly.' : 'Works out to ' + money(symbol, price / months) + ' / month.';
      if (saving > 0) out += ' You save ' + money(symbol, saving) + '.';
      return out;
    }

    /* Cycle switcher and historical pricing card */
    var pricingRoot = $('[data-pricing]');
    if (pricingRoot) {
      var data = {};
      try { data = JSON.parse(($('#pricing-data') || {}).textContent || '{}') || {}; } catch (_) { data = {}; }
      var plans = Array.isArray(data.plans) ? data.plans : [];
      var baseMonthly = Number(data.baseMonthly) || 0;
      var buttons = $$('[data-cycle]', pricingRoot);
      var rows = $$('[data-plan-row]', pricingRoot);
      var selectedKey = '';
      buttons.forEach(function (b) { if (b.getAttribute('aria-pressed') === 'true') selectedKey = b.getAttribute('data-cycle'); });
      if (!selectedKey) {
        var popular = plans.filter(function (p) { return p.popular; })[0];
        selectedKey = (popular && popular.key) || (plans[0] && plans[0].key) || '';
      }
      function setText(sel, text) { var n = $(sel, pricingRoot); if (n) n.textContent = text; }
      function selectCycle(key, updateHash) {
        var cycle = plans.filter(function (p) { return p.key === key; })[0] || plans[0];
        if (!cycle) return;
        selectedKey = cycle.key;
        var symbol = '₹';
        var months = Math.max(1, Number(cycle.months) || 1);
        buttons.forEach(function (b) { b.setAttribute('aria-pressed', b.getAttribute('data-cycle') === cycle.key ? 'true' : 'false'); });
        rows.forEach(function (r) { r.classList.toggle('is-current', r.getAttribute('data-plan-row') === cycle.key); });
        setText('[data-plan-name]', cycle.label + ' plan');
        setText('[data-plan-price]', money(symbol, cycle.price));
        setText('[data-plan-period]', periodText(months));
        setText('[data-plan-meta]', summaryText(cycle, baseMonthly, symbol));
        setText('[data-plan-summary]', cycle.summary || '');
        var badge = $('[data-plan-badge]', pricingRoot);
        if (badge) { badge.hidden = !cycle.badge; badge.textContent = cycle.badge || ''; }
        var cta = $('[data-plan-cta]', pricingRoot);
        if (cta) cta.setAttribute('href', CONTACT_URL + '?type=subscription&cycle=' + encodeURIComponent(cycle.key) + '#contact-form');
        if (updateHash && history.replaceState) {
          try { history.replaceState(null, '', '#cycle-' + cycle.key); } catch (_) {}
        }
        // Keep calculator billing cycle in sync.
        var calcCycle = document.querySelector('[data-pricing-form] [name="billingCycle"]');
        if (calcCycle && calcCycle.value !== cycle.key) { calcCycle.value = cycle.key; }
      }
      buttons.forEach(function (b) { b.addEventListener('click', function () { selectCycle(b.getAttribute('data-cycle'), false); }); });
      rows.forEach(function (r) {
        var go = function () { selectCycle(r.getAttribute('data-plan-row'), false); };
        r.addEventListener('click', go);
        r.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); go(); } });
      });
      if (plans.length) selectCycle(selectedKey, false);
    }

    /* Branch calculator */
    var root = document.querySelector('[data-pricing-app]');
    if (!root) return;
    var state = { pricing: null, quote: null, busy: false };
    var form = $('[data-pricing-form]', root);
    var branchesInput = form ? form.elements.branches : null;
    var cycleSelect = form ? form.elements.billingCycle : null;
    var packageSelect = form ? form.elements.packageId : null;
    var calcBtn = $('[data-pricing-calculate]', root);
    var statusEl = $('[data-pricing-status]', root);
    var breakdown = $('[data-pricing-breakdown]', root);
    var formulaEl = $('[data-pricing-formula]', root);
    var enquiryLink = $('[data-pricing-enquiry]', root);
    var enterpriseBtn = $('[data-pricing-enterprise]', root);
    var enterpriseNote = $('[data-enterprise-note]', root);
    var rateMessage = $('[data-branch-rate-message]', root);

    function setStatus(msg) { if (statusEl) statusEl.textContent = msg; }
    function setFieldError(name, msg) {
      var field = form ? form.elements[name] : null;
      if (!field) return;
      var wrap = field.closest('.field');
      var err = wrap ? $('.field-error', wrap) : null;
      if (wrap) wrap.classList.toggle('has-error', !!msg);
      if (err) err.textContent = msg || '';
      field.setAttribute('aria-invalid', msg ? 'true' : 'false');
    }
    function currentBranches() {
      var raw = branchesInput ? String(branchesInput.value || '').trim() : '';
      if (!/^\d+$/.test(raw)) return null;
      var n = parseInt(raw, 10);
      return (n >= 1 && n <= 500) ? n : null;
    }
    function matchingPackage(branches) {
      var packages = (state.pricing && Array.isArray(state.pricing.branchPackages)) ? state.pricing.branchPackages : [];
      var chosen = packageSelect ? packageSelect.value : '';
      if (chosen) {
        var explicit = packages.filter(function (p) { return p.id === chosen; })[0];
        if (explicit) return explicit;
      }
      return packages.filter(function (p) { return branches >= Number(p.minBranches) && branches <= Number(p.maxBranches); })[0] || null;
    }
    function updateEnterpriseUi() {
      var branches = currentBranches();
      var pkg = branches ? matchingPackage(branches) : null;
      var isEnterprise = !!(pkg && pkg.enterprise) || (branches !== null && branches > 10 && !packageSelect);
      if (enterpriseNote) enterpriseNote.hidden = !isEnterprise;
      if (enterpriseBtn) enterpriseBtn.hidden = !isEnterprise;
      if (enquiryLink) {
        var params = new URLSearchParams({ type: 'subscription' });
        if (branches) params.set('branches', String(branches));
        if (cycleSelect && cycleSelect.value) params.set('cycle', cycleSelect.value);
        if (pkg) params.set('package', pkg.id);
        if (isEnterprise) params.set('enterprise', '1');
        enquiryLink.href = CONTACT_URL + '?' + params.toString() + '#contact-form';
        if (enterpriseBtn) enterpriseBtn.href = enchantHref(params);
      }
    }
    function enchantHref(params) {
      var next = new URLSearchParams(params.toString());
      next.set('enterprise', '1');
      return CONTACT_URL + '?' + next.toString() + '#contact-form';
    }

    function renderPricing(pricing) {
      state.pricing = pricing;
      var cycles = Array.isArray(pricing.billingCycles) ? pricing.billingCycles : [];
      if (cycleSelect) {
        var previous = cycleSelect.value;
        cycleSelect.replaceChildren();
        cycles.forEach(function (cy) {
          var opt = document.createElement('option');
          opt.value = cy.key;
          var label = cy.label || cy.name || cy.key;
          if (Number(cy.price) > 0) label += ' — ' + money(pricing.currencySymbol || '₹', cy.price) + ' (' + periodText(Math.max(1, Number(cy.months) || 1)).replace('/ ', 'per ') + ')';
          opt.textContent = label;
          cycleSelect.append(opt);
        });
        var preferred = previous || pricing.defaultCycle || (cycles[0] && cycles[0].key) || '';
        var popular = cycles.filter(function (c) { return c.popular; })[0];
        var pressed = $('[data-pricing] [data-cycle][aria-pressed="true"]');
        if (pressed) preferred = pressed.getAttribute('data-cycle');
        else if (popular) preferred = popular.key;
        if (cycles.some(function (c) { return c.key === preferred; })) cycleSelect.value = preferred;
      }
      if (packageSelect) {
        packageSelect.replaceChildren();
        var auto = document.createElement('option');
        auto.value = '';
        auto.textContent = 'Auto-select package for my branch count';
        packageSelect.append(auto);
        (Array.isArray(pricing.branchPackages) ? pricing.branchPackages : []).forEach(function (pkg) {
          var opt = document.createElement('option');
          opt.value = pkg.id;
          var range = Number(pkg.minBranches) === Number(pkg.maxBranches)
            ? Number(pkg.minBranches) + ' branches'
            : Number(pkg.minBranches) + '–' + Number(pkg.maxBranches) + ' branches';
          var detail = pkg.enterprise ? 'Enterprise enquiry' : (Number(pkg.discountPct) > 0 ? Number(pkg.discountPct) + '% discount' : 'Standard rate');
          opt.textContent = (pkg.label || pkg.id) + ' · ' + range + ' · ' + detail;
          packageSelect.append(opt);
        });
      }
      if (rateMessage) {
        rateMessage.textContent = pricing.branchRateConfigured
          ? 'Additional branch rates are configured. Your estimate updates as you change billing frequency, branches or package.'
          : 'The base subscription for one branch is shown. Per-branch add-on rates are confirmed on your tailored quotation — request a quote for multiple branches or Enterprise.';
      }
      if (formulaEl && pricing.formula) formulaEl.textContent = pricing.formula;
      updateEnterpriseUi();
      calculate(true);
    }

    function calculate(silent) {
      var pricing = state.pricing;
      if (!pricing || state.busy) return;
      var n = currentBranches();
      setFieldError('branches', '');
      if (n === null) {
        if (!silent) setFieldError('branches', 'Please enter a whole number of branches between 1 and 500.');
        if (!silent) setStatus('Enter a branch count between 1 and 500.');
        return;
      }
      updateEnterpriseUi();
      var pkg = packageSelect ? packageSelect.value : '';
      if (calcBtn) calcBtn.disabled = true;
      state.busy = true;
      setStatus('Calculating your estimate…');
      var payload = {
        branches: n,
        cycle: cycleSelect ? cycleSelect.value : '',
        packageId: pkg || ''
      };
      fetch(API + '/public/pricing/quote', {
        method: 'POST',
        credentials: 'same-origin',
        headers: Object.assign({ 'Content-Type': 'application/json', Accept: 'application/json' }, CSRF ? { 'X-CSRF-Token': CSRF } : {}),
        body: JSON.stringify(payload)
      })
        .then(function (r) {
          try { var h = r.headers.get('X-CSRF-Token'); if (h) CSRF = h; } catch (_) {}
          return r.json().catch(function () { return {}; }).then(function (d) { return { ok: r.ok, d: d }; });
        })
        .then(function (res) {
          if (res.ok && res.d.success && res.d.quote) {
            state.quote = res.d.quote;
            renderQuote(res.d.quote);
            if (res.d.quote.enterpriseEnquiry) setStatus('Enterprise branch count detected. Review the estimate and send an Enterprise enquiry for a tailored quotation.');
            else if (Number(res.d.quote.additionalBranches) > 0 && Number(res.d.quote.branchAddOnRate) <= 0) setStatus('Base subscription calculated. Additional branch pricing is confirmed on your tailored quotation.');
            else setStatus('Estimate calculated on the server using the current configured rates.');
          } else {
            state.quote = null;
            var msg = res.d.error || 'Could not calculate an estimate right now.';
            var baseOnly = n === 1 && !silent;
            setStatus(msg);
            if (!silent) setFieldError('branches', msg);
            renderUnavailable(n, msg, baseOnly);
          }
        })
        .catch(function () {
          setStatus('Network error. Please try again or email us for a quote.');
        })
        .finally(function () {
          state.busy = false;
          if (calcBtn) calcBtn.disabled = false;
        });
    }

    function renderUnavailable(branches, message, baseOnly) {
      if (!breakdown) return;
      breakdown.replaceChildren();
      var wrap = document.createElement('div');
      wrap.className = 'pricing-unavailable';
      var icon = document.createElement('span');
      icon.className = 'material-symbols-outlined';
      icon.textContent = 'request_quote';
      var body = document.createElement('div');
      var strong = document.createElement('strong');
      strong.textContent = baseOnly ? 'Base subscription available for one branch' : 'Tailored quote required for ' + branches + ' branches';
      var p = document.createElement('p');
      p.textContent = message;
      body.append(strong, p);
      var links = document.createElement('div');
      links.className = 'pricing-unavailable-actions';
      var a = document.createElement('a');
      a.className = 'btn btn-primary btn-sm';
      var params = new URLSearchParams({ type: 'subscription', branches: String(branches) });
      if (cycleSelect && cycleSelect.value) params.set('cycle', cycleSelect.value);
      if (packageSelect && packageSelect.value) params.set('package', packageSelect.value);
      a.href = CONTACT_URL + '?' + params.toString() + '#contact-form';
      a.textContent = 'Request a tailored quote';
      links.append(a);
      wrap.append(icon, body, links);
      breakdown.append(wrap);
    }

    function renderQuote(q) {
      if (!breakdown) return;
      var symbol = q.currencySymbol || '₹';
      breakdown.replaceChildren();
      function row(label, value, cls, hint) {
        var d = document.createElement('div');
        d.className = 'row' + (cls ? ' ' + cls : '');
        var left = document.createElement('span');
        left.textContent = label;
        if (hint) {
          var small = document.createElement('small');
          small.className = 'row-hint';
          small.textContent = hint;
          left.append(small);
        }
        var right = document.createElement('span');
        right.textContent = value;
        d.append(left, right);
        breakdown.append(d);
      }
      row('Base Subscription (' + q.billingCycleLabel + ')', money(symbol, q.baseSubscription), '', 'Includes ' + q.includedBranches + ' branch' + (Number(q.includedBranches) === 1 ? '' : 'es') + '. Billed for ' + q.billingMonths + ' month' + (Number(q.billingMonths) === 1 ? '' : 's') + '.');
      row('Branch package', q.packageLabel || 'Standard', '', Number(q.packageDiscountPct) > 0 ? Number(q.packageDiscountPct) + '% discount applies to eligible additional-branch charges.' : 'No package discount on additional branches.');
      row('Included Branches', String(q.includedBranches));
      row('Additional Branches', String(q.additionalBranches));
      if (Number(q.additionalBranches) > 0) {
        row('Per-branch charge', money(symbol, q.branchAddOnRate), '', 'Per branch per month × ' + q.billingMonths + ' month' + (Number(q.billingMonths) === 1 ? '' : 's') + '.');
        row('Branch charges (before discounts)', money(symbol, q.branchAddOns));
        if (Number(q.branchCycleDiscountAmount) > 0) row('Billing-cycle discount on branches', '−' + money(symbol, q.branchCycleDiscountAmount));
        if (Number(q.packageDiscountAmount) > 0) row('Package discount (' + Number(q.packageDiscountPct) + '%)', '−' + money(symbol, q.packageDiscountAmount));
        row('Additional branches after discounts', money(symbol, Math.max(0, Number(q.branchAddOns) - Number(q.branchCycleDiscountAmount || 0) - Number(q.packageDiscountAmount || 0))));
      }
      if (Number(q.baseCycleSavings) > 0) row('Billing-cycle saving on base', '−' + money(symbol, q.baseCycleSavings));
      if (Array.isArray(q.addonLines) && q.addonLines.length) q.addonLines.forEach(function (line) { row('Add-on: ' + line.label + ' × ' + line.quantity, money(symbol, line.total)); });
      if (q.discountCode && Number(q.promoDiscountAmount) > 0) row('Promotion ' + q.discountCode.code, '−' + money(symbol, q.promoDiscountAmount));
      row('Billing period', q.billingMonths + ' month' + (Number(q.billingMonths) === 1 ? '' : 's'));
      row('Subtotal', money(symbol, q.subtotal));
      row((q.taxLabel || 'Applicable taxes') + ' (' + Number(q.taxRate) + '%)', money(symbol, q.taxAmount), '', Number(q.taxRate) > 0 ? 'Applied to the subtotal.' : 'GST is added to the invoice where applicable.');
      row('Total payable', money(symbol, q.total), 'total');
      if (formulaEl && q.formula) formulaEl.textContent = q.formula + '.';

      var params = new URLSearchParams({
        type: 'subscription', branches: String(q.branches), cycle: q.billingCycle
      });
      if (q.packageId) params.set('package', q.packageId);
      if (q.enterpriseEnquiry) params.set('enterprise', '1');
      if (enquiryLink) enquiryLink.href = CONTACT_URL + '?' + params.toString() + '#contact-form';
      if (enterpriseBtn) enterpriseBtn.href = enchantHref(params);
      var msgField = document.querySelector('[data-contact-form] [name="message"]');
      if (msgField && !msgField.value.trim()) {
        msgField.value = 'I would like a subscription quote for ' + q.branches + ' branch' + (q.branches === 1 ? '' : 'es') + ' on ' + q.billingCycleLabel + ' billing' + (q.packageLabel ? ' (' + q.packageLabel + ')' : '') + '. Estimated total: ' + money(symbol, q.total) + ' including ' + (q.taxLabel || 'taxes') + ' of ' + money(symbol, q.taxAmount) + '.';
      }
    }

    var initial = null;
    try { initial = JSON.parse(root.getAttribute('data-initial-pricing') || 'null'); } catch (_) { initial = null; }
    function refreshFromApi() {
      return fetch(API + '/public/pricing', { credentials: 'same-origin', cache: 'no-store' })
        .then(function (r) { return r.json().catch(function () { return {}; }); })
        .then(function (d) {
          var p = d && d.pricing;
          if (!p) throw new Error('no pricing');
          renderPricing(p);
        })
        .catch(function () {
          setStatus('Pricing is currently being updated. Please request a tailored quote.');
          if (breakdown) {
            breakdown.replaceChildren();
            var p = document.createElement('p');
            p.className = 'pricing-breakdown-empty';
            p.textContent = 'Our team will confirm current pricing and branch rates on your quotation.';
            breakdown.append(p);
          }
        });
    }
    if (initial && Array.isArray(initial.billingCycles) && initial.billingCycles.length) renderPricing(initial);
    else refreshFromApi();

    if (form) {
      form.addEventListener('submit', function (e) { e.preventDefault(); calculate(false); });
      if (branchesInput) branchesInput.addEventListener('input', function () { setFieldError('branches', ''); updateEnterpriseUi(); });
      if (branchesInput) branchesInput.addEventListener('change', function () { calculate(true); });
      if (cycleSelect) cycleSelect.addEventListener('change', function () {
        if (pricingRoot) {
          var btn = $('[data-cycle="' + cycleSelect.value + '"]', pricingRoot);
          if (btn) btn.click();
        }
        calculate(true);
      });
      if (packageSelect) packageSelect.addEventListener('change', function () { updateEnterpriseUi(); calculate(true); });
      if (calcBtn) calcBtn.addEventListener('click', function () { calculate(false); });
    }
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', bootPricing, { once: true });
  else bootPricing();
})();
