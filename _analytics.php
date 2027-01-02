<?php
/**
 * OxyFit — Analytics / Google Tag Manager host isolation.
 *
 * Container map (exact hostname matching against the trusted domain configuration):
 *   Public marketing website: www.oxyfit.org                  -> GTM-PRNT6C8R
 *   SaaS product (Core):      www.oxyfit.app, oxyfit.app      -> GTM-PZPQRRCC
 *   Demo workspace:           demo.oxyfit.app                 -> GTM-PZPQRRCC
 *   Customer tenant subdomain <tenant>.oxyfit.app             -> GTM-PZPQRRCC
 *
 * Any other hostname (localhost, preview hosts, docs, legal, unknown domains)
 * receives no container. Never uses substring matching.
 */

if (!defined('OXYFIT_GTM_PUBLIC_CONTAINER')) {
    define('OXYFIT_GTM_PUBLIC_CONTAINER', 'GTM-PRNT6C8R');
}
if (!defined('OXYFIT_GTM_SAAS_CONTAINER')) {
    define('OXYFIT_GTM_SAAS_CONTAINER', 'GTM-PZPQRRCC');
}

if (!function_exists('oxyfitAnalyticsConfig')) {
    function oxyfitAnalyticsConfig(): array
    {
        if (!function_exists('oxyfitDomainConfig')) {
            foreach ([__DIR__ . '/_domains.php', __DIR__ . '/../config/_domains.php', __DIR__ . '/../public/_domains.php'] as $f) {
                if (is_file($f)) { require_once $f; break; }
            }
        }
        $d = function_exists('oxyfitDomainConfig') ? oxyfitDomainConfig() : [];
        return [
            'publicHost' => strtolower((string)($d['publicHost'] ?? 'www.oxyfit.org')),
            'publicBareHost' => strtolower((string)($d['publicBareHost'] ?? 'oxyfit.org')),
            'saasDomain' => strtolower((string)($d['saasDomain'] ?? 'oxyfit.app')),
            'saasHost' => strtolower((string)($d['saasHost'] ?? 'www.oxyfit.app')),
            'demoHost' => strtolower((string)($d['demoHost'] ?? 'demo.oxyfit.app')),
            'publicContainer' => OXYFIT_GTM_PUBLIC_CONTAINER,
            'saasContainer' => OXYFIT_GTM_SAAS_CONTAINER,
            'reservedLabels' => ['www', 'docs', 'legal', 'app', 'api', 'admin', 'static', 'cdn', 'mail'],
        ];
    }
}

if (!function_exists('oxyfitAnalyticsNormalizeHost')) {
    /** Parse a Host header / URL host into a strict lowercase hostname (no port, no trailing dot). */
    function oxyfitAnalyticsNormalizeHost(?string $host): string
    {
        $host = strtolower(trim((string)$host));
        if ($host === '') return '';
        if (strpos($host, '://') !== false) {
            $host = (string)(parse_url($host, PHP_URL_HOST) ?: '');
        }
        $host = preg_replace('/:\d+$/', '', $host) ?? '';
        $host = rtrim($host, '.');
        if ($host === '' || strlen($host) > 253) return '';
        if (!preg_match('/^[a-z0-9]([a-z0-9-]*[a-z0-9])?(\.[a-z0-9]([a-z0-9-]*[a-z0-9])?)*$/', $host)) return '';
        return $host;
    }
}

if (!function_exists('oxyfitAnalyticsRequestHost')) {
    function oxyfitAnalyticsRequestHost(): string
    {
        $host = (string)($_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? '');
        return oxyfitAnalyticsNormalizeHost($host);
    }
}

if (!function_exists('oxyfitGtmContainerForHost')) {
    /**
     * Resolve the single allowed GTM container for an exact hostname and surface.
     * $surface is 'public' (marketing website) or 'app' (Core SaaS).
     */
    function oxyfitGtmContainerForHost(string $host, string $surface): ?string
    {
        $host = oxyfitAnalyticsNormalizeHost($host);
        if ($host === '') return null;
        $c = oxyfitAnalyticsConfig();

        if ($surface === 'public') {
            // Marketing website: www.oxyfit.org (and its canonical apex redirect source) only.
            if ($host === $c['publicHost'] || $host === $c['publicBareHost']) {
                return $c['publicContainer'];
            }
            return null;
        }

        if ($surface === 'app') {
            $base = $c['saasDomain'];
            if ($host === $base || $host === 'www.' . $base || $host === 'app.' . $base) {
                return $c['saasContainer'];
            }
            if ($host === $c['demoHost']) {
                return $c['saasContainer'];
            }
            // Customer tenant: exactly one DNS label below the SaaS base domain,
            // excluding reserved infrastructure labels. Never matches nested/fake suffixes.
            $suffix = '.' . $base;
            if (substr($host, -strlen($suffix)) === $suffix) {
                $label = substr($host, 0, -strlen($suffix));
                if ($label !== '' && strpos($label, '.') === false
                    && preg_match('/^[a-z0-9]([a-z0-9-]*[a-z0-9])?$/', $label)
                    && !in_array($label, $c['reservedLabels'], true)) {
                    return $c['saasContainer'];
                }
            }
            return null;
        }

        return null;
    }
}

if (!function_exists('oxyfitAnalyticsContainerMeta')) {
    /** Server-validated container id for the current request, or '' when analytics must stay off. */
    function oxyfitAnalyticsContainerMeta(string $surface, ?string $host = null): string
    {
        $resolved = $host !== null ? oxyfitAnalyticsNormalizeHost($host) : oxyfitAnalyticsRequestHost();
        return oxyfitGtmContainerForHost($resolved, $surface) ?? '';
    }
}

if (!function_exists('oxyfitRenderGtmHead')) {
    /**
     * Emit the single GTM loader + dataLayer initialization with consent defaults.
     * Runs at most once per request; returns the container ID that was emitted.
     */
    function oxyfitRenderGtmHead(string $surface, ?string $host = null): string
    {
        static $emitted = [];
        $key = $surface . '|' . (string)$host;
        // Emit at most once per request/surface/host; repeated calls must never
        // print a bare container ID or inject a second loader.
        if (isset($emitted[$key])) return '';
        $container = oxyfitAnalyticsContainerMeta($surface, $host);
        if ($container === '') {
            $emitted[$key] = true;
            return '';
        }
        $hostNorm = $host !== null ? oxyfitAnalyticsNormalizeHost($host) : oxyfitAnalyticsRequestHost();
        $surfaceLabel = $surface === 'public' ? 'www' : 'app';
        $idJson = json_encode($container, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
        $hostJson = json_encode($hostNorm, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
        $html = <<<HTML
  <!-- Google Tag Manager (host-validated single container) -->
  <meta name="oxy-gtm-surface" content="{$surfaceLabel}">
  <meta name="oxy-gtm-host" content="{$hostJson}">
  <meta name="oxy-gtm-container" content="{$idJson}">
  <script>
    window.oxyfitGtmContainer = {$idJson};
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('consent', 'default', {
      ad_storage: 'denied',
      ad_user_data: 'denied',
      ad_personalization: 'denied',
      analytics_storage: 'denied',
      functionality_storage: 'granted',
      security_storage: 'granted'
    });
    gtag('js', new Date());
  </script>
  <script async src="https://www.googletagmanager.com/gtm.js?id={$container}"></script>

HTML;
        $emitted[$key] = true;
        return $html;
    }
}

if (!function_exists('oxyfitRenderGtmNoscript')) {
    /** Standard GTM noscript fallback immediately after the opening <body> tag, host-validated. */
    function oxyfitRenderGtmNoscript(string $surface, ?string $host = null): string
    {
        static $emitted = [];
        $key = $surface . '|' . (string)$host;
        if (isset($emitted[$key])) return '';
        $container = oxyfitAnalyticsContainerMeta($surface, $host);
        if ($container === '') { $emitted[$key] = true; return ''; }
        $emitted[$key] = true;
        return "<noscript><iframe src=\"https://www.googletagmanager.com/ns.html?id={$container}\" height=\"0\" width=\"0\" style=\"display:none;visibility:hidden\"></iframe></noscript>";
    }
}
