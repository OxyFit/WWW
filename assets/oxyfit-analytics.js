/* OxyFit analytics/consent helper.
 * - Verifies the server-injected GTM container against the exact hostname (never substring).
 * - Never loads a second GTM container on the same page.
 * - Consent defaults are denied; analytics storage is only granted on explicit opt-in.
 * - Events are restricted to an allowlist and sanitised (no PII, tokens, emails, phones, raw records).
 * - SPA page views are de-duplicated per pathname; query strings are never sent. */
(function () {
  'use strict';

  function meta(name) {
    var el = document.querySelector('meta[name="' + name + '"]');
    return el ? String(el.getAttribute('content') || '').trim() : '';
  }

  var surface = meta('oxy-gtm-surface');
  var hostMeta = meta('oxy-gtm-host').toLowerCase();
  var containerMeta = meta('oxy-gtm-container');
  var host = (window.location.hostname || '').toLowerCase().replace(/\.$/, '');
  var RESERVED = ['www', 'docs', 'legal', 'app', 'api', 'admin', 'static', 'cdn', 'mail'];
  var WWW_CONTAINER = 'GTM-PRNT6C8R';
  var APP_CONTAINER = 'GTM-PZPQRRCC';

  function hostAllowedFor(surfaceName, hostname, container) {
    if (!hostname || hostname !== hostMeta) return false;
    if (surfaceName === 'www') {
      return container === WWW_CONTAINER && (hostname === 'www.oxyfit.org' || hostname === 'oxyfit.org');
    }
    if (surfaceName === 'app') {
      if (container !== APP_CONTAINER) return false;
      if (hostname === 'oxyfit.app' || hostname === 'www.oxyfit.app' || hostname === 'app.oxyfit.app' || hostname === 'demo.oxyfit.app') return true;
      var suffix = '.oxyfit.app';
      if (hostname.length <= suffix.length || hostname.slice(-suffix.length) !== suffix) return false;
      var label = hostname.slice(0, -suffix.length);
      return /^[a-z0-9]([a-z0-9-]*[a-z0-9])?$/.test(label) && RESERVED.indexOf(label) === -1;
    }
    return false;
  }

  var valid = hostAllowedFor(surface, host, containerMeta) && host === window.location.hostname.toLowerCase().replace(/\.$/, '');
  // Additional exact check against the live hostname in case of meta/host mismatch.
  if (valid && surface === 'www' && host !== 'www.oxyfit.org' && host !== 'oxyfit.org') valid = false;
  if (valid && surface === 'app' && hostMeta !== host) valid = false;

  function gtag() {
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push(arguments);
  }
  window.dataLayer = window.dataLayer || [];
  if (typeof window.gtag !== 'function') {
    window.gtag = function () { window.dataLayer.push(arguments); };
  }

  // Guard against duplicate GTM loader injection.
  var existing = document.querySelector('script[src*="googletagmanager.com/gtm.js"]');
  if (existing && valid) {
    var idMatch = /[?&]id=([^&]+)/.exec(existing.getAttribute('src') || '');
    if (idMatch && decodeURIComponent(idMatch[1]) !== containerMeta) valid = false;
  }

  var CONSENT_KEY = 'oxyfit_analytics_consent';
  var ALLOWED_EVENTS = {
    page_view: 1, login_success: 1, logout: 1, dashboard_view: 1, feature_navigation: 1,
    form_started: 1, form_completed: 1, subscription_checkout_started: 1, subscription_checkout_completed: 1,
    branch_scope_changed: 1
  };
  var ALLOWED_PARAMS = {
    page_path: 1, page_title: 1, feature_key: 1, feature_name: 1, dashboard: 1, scope: 1,
    method: 1, form_id: 1, plan_id: 1
  };

  function readConsent() {
    try { return localStorage.getItem(CONSENT_KEY) || ''; } catch (e) { return ''; }
  }
  function writeConsent(v) {
    try { localStorage.setItem(CONSENT_KEY, v); } catch (e) {}
  }

  function sanitizeValue(v) {
    if (v === null || v === undefined) return undefined;
    if (typeof v === 'number') return isFinite(v) ? v : undefined;
    if (typeof v === 'boolean') return v;
    var s = String(v).replace(/\s+/g, ' ').trim();
    if (!s) return undefined;
    // Never allow email addresses, phone numbers, tokens or URL query strings.
    if (/[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}/.test(s)) return undefined;
    if (/\+?\d[\d\s().-]{7,}\d/.test(s)) return undefined;
    if (/\?(?:[^=]+=[^&]*)/.test(s) || /#(?:access_token|token|session)=/i.test(s)) return undefined;
    if (/(?:bearer\s+|token[=:]\s*|password[=:]\s*)/i.test(s)) return undefined;
    if (s.length > 80) s = s.slice(0, 80);
    return s;
  }

  function cleanParams(params) {
    var out = {};
    if (!params || typeof params !== 'object') return out;
    Object.keys(params).forEach(function (k) {
      if (!ALLOWED_PARAMS[k]) return;
      var v = sanitizeValue(params[k]);
      if (v !== undefined) out[k] = v;
    });
    return out;
  }

  var queue = [];
  var consent = readConsent();

  function applyConsent(state) {
    consent = state;
    if (state === 'granted') {
      gtag('consent', 'update', {
        ad_storage: 'denied',
        ad_user_data: 'denied',
        ad_personalization: 'denied',
        analytics_storage: 'granted'
      });
    } else {
      gtag('consent', 'update', {
        ad_storage: 'denied',
        ad_user_data: 'denied',
        ad_personalization: 'denied',
        analytics_storage: 'denied'
      });
    }
  }

  function flush() {
    if (!valid || consent !== 'granted') return;
    while (queue.length) {
      var item = queue.shift();
      window.dataLayer.push({ event: item.name, ...item.params });
    }
  }

  var lastPath = null;
  function pagePath() {
    // Pathname only: query strings and fragments are stripped so no sensitive values leak.
    return String(window.location.pathname || '/').slice(0, 120);
  }
  function trackPageView() {
    if (!valid) return;
    var path = pagePath();
    if (path === lastPath) return;
    lastPath = path;
    track('page_view', { page_path: path, page_title: (document.title || '').slice(0, 80) });
  }
  function track(name, params) {
    if (!valid || !ALLOWED_EVENTS[name]) return;
    var clean = cleanParams(params);
    if (consent === 'granted') {
      window.dataLayer.push({ event: name, ...clean });
    } else if (consent !== 'denied') {
      // Buffer only while consent is undecided; an explicit denial drops events.
      queue.push({ name: name, params: clean });
      if (queue.length > 50) queue.shift();
    }
  }

  function grantConsent() { writeConsent('granted'); applyConsent('granted'); trackPageView(); flush(); hideBanner(); }
  function denyConsent() { writeConsent('denied'); applyConsent('denied'); queue.length = 0; hideBanner(); }

  function hideBanner() {
    var b = document.getElementById('oxy-consent-banner');
    if (b) b.remove();
  }

  function ensureBanner() {
    if (readConsent()) return;
    if (document.getElementById('oxy-consent-banner')) return;
    var b = document.createElement('div');
    b.id = 'oxy-consent-banner';
    b.setAttribute('role', 'region');
    b.setAttribute('aria-label', 'Analytics consent');
    b.innerHTML =
      '<p>We use privacy-safe product analytics to understand how OxyFit is used. No personal data is collected. <a href="https://legal.oxyfit.org/cookies" target="_blank" rel="noopener">Cookie policy</a></p>' +
      '<div class="oxy-consent-actions">' +
      '<button type="button" data-oxy-consent-deny>Decline</button>' +
      '<button type="button" data-oxy-consent-accept>Allow analytics</button>' +
      '</div>';
    var style = document.createElement('style');
    style.textContent =
      '#oxy-consent-banner{position:fixed;left:16px;right:16px;bottom:16px;z-index:1500;max-width:560px;display:flex;flex-wrap:wrap;align-items:center;gap:10px;padding:12px 14px;background:#fff;color:#0F172B;border:1px solid #e2e8f0;border-radius:10px;box-shadow:0 12px 32px -12px rgba(15,23,42,.28);font:500 12px/1.5 "Plus Jakarta Sans",system-ui,sans-serif}' +
      '#oxy-consent-banner p{margin:0;flex:1 1 260px;min-width:0}#oxy-consent-banner a{color:#DA092D;text-decoration:underline}' +
      '.oxy-consent-actions{display:flex;gap:8px;flex-shrink:0}.oxy-consent-actions button{height:32px;padding:0 12px;border-radius:8px;border:1px solid #e2e8f0;background:#f8fafc;color:#334155;font:600 12px "Plus Jakarta Sans",system-ui,sans-serif;cursor:pointer}' +
      '.oxy-consent-actions button[data-oxy-consent-accept]{background:#DA092D;border-color:#DA092D;color:#fff}' +
      '@media(max-width:767px){#oxy-consent-banner{bottom:72px;left:10px;right:10px;font-size:11px}}';
    b.querySelector('[data-oxy-consent-accept]').addEventListener('click', grantConsent);
    b.querySelector('[data-oxy-consent-deny]').addEventListener('click', denyConsent);
    document.body.appendChild(b);
    document.head.appendChild(style);
  }

  // Restore consent state (default remains denied from the server-rendered consent default).
  if (valid) {
    if (consent === 'granted') applyConsent('granted');
    else if (consent === 'denied') applyConsent('denied');
  }

  // SPA navigation hooks: de-duplicated page views on history changes.
  ['pushState', 'replaceState'].forEach(function (fn) {
    var orig = history[fn];
    if (typeof orig !== 'function') return;
    history[fn] = function () {
      var r = orig.apply(this, arguments);
      setTimeout(trackPageView, 0);
      return r;
    };
  });
  window.addEventListener('popstate', function () { setTimeout(trackPageView, 0); });

  window.oxyfitAnalytics = {
    container: valid ? containerMeta : '',
    track: track,
    pageView: trackPageView,
    grantConsent: grantConsent,
    denyConsent: denyConsent,
    getConsent: function () { return consent || 'unset'; },
    isEnabled: function () { return valid; }
  };

  function init() {
    if (!valid) return;
    trackPageView();
    if (consent === 'granted') flush();
    else ensureBanner();
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();
