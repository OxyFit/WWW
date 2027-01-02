<?php
/**
 * OxyFit — Central domain & ecosystem configuration.
 *
 * Single source of truth for every OxyFit URL:
 *   - Public website:  https://www.oxyfit.org   (bare oxyfit.org -> www)
 *   - Documentation:   https://docs.oxyfit.org  (docs only)
 *   - Legal:           https://legal.oxyfit.org  (policies only)
 *   - SaaS / tenants:  https://oxyfit.app, https://<tenant>.oxyfit.app, https://demo.oxyfit.app
 *   - API / mobile:    https://oxyfit.app/api
 *
 * Every link, canonical tag, redirect, e-mail template, configuration screen,
 * deployment script and mobile configuration reads from here. Never hardcode a
 * domain elsewhere. Deployments may override values through the environment,
 * but the defaults always follow the public / docs / SaaS separation.
 */

if (!function_exists('oxyfitDomainEnv')) {
    function oxyfitDomainEnv(string $key, string $default = ''): string
    {
        $value = getenv($key);
        if ($value === false || trim((string)$value) === '') {
            return $default;
        }
        return trim((string)$value);
    }
}

if (!function_exists('oxyfitDomainBoolEnv')) {
    function oxyfitDomainBoolEnv(string $key, bool $default = false): bool
    {
        $value = strtolower(oxyfitDomainEnv($key, $default ? '1' : '0'));
        return in_array($value, ['1', 'true', 'yes', 'on'], true);
    }
}

if (!function_exists('oxyfitDomainNormalizeUrl')) {
    function oxyfitDomainNormalizeUrl(string $url, string $fallback): string
    {
        $url = rtrim(trim($url), '/');
        if ($url === '' || !preg_match('#^https?://[^\s/]+#i', $url)) {
            return rtrim($fallback, '/');
        }
        return $url;
    }
}

if (!function_exists('oxyfitDomainConfig')) {
    /**
     * Resolve the complete central domain configuration (cached per request).
     */
    function oxyfitDomainConfig(): array
    {
        static $config = null;
        if (is_array($config)) {
            return $config;
        }

        $publicUrl = oxyfitDomainNormalizeUrl(
            oxyfitDomainEnv('OXYFIT_PUBLIC_SITE_URL', ''),
            'https://www.oxyfit.org'
        );
        $publicHost = strtolower((string)(parse_url($publicUrl, PHP_URL_HOST) ?: 'www.oxyfit.org'));
        $publicBareHost = preg_replace('/^www\./i', '', $publicHost) ?: 'oxyfit.org';

        $saasDomain = strtolower(oxyfitDomainEnv('OXYFIT_PLATFORM_BASE_DOMAIN', 'oxyfit.app'));
        $saasDomain = preg_replace('/[^a-z0-9.-]/', '', $saasDomain) ?: 'oxyfit.app';
        $saasUrl = oxyfitDomainNormalizeUrl(
            oxyfitDomainEnv('OXYFIT_SAAS_URL', ''),
            'https://' . $saasDomain
        );
        $saasHost = strtolower((string)(parse_url($saasUrl, PHP_URL_HOST) ?: $saasDomain));

        $docsUrl = oxyfitDomainNormalizeUrl(
            oxyfitDomainEnv('OXYFIT_DOCS_URL', ''),
            'https://docs.oxyfit.org'
        );
        $docsHost = strtolower((string)(parse_url($docsUrl, PHP_URL_HOST) ?: 'docs.oxyfit.org'));

        $legalUrl = oxyfitDomainNormalizeUrl(
            oxyfitDomainEnv('OXYFIT_LEGAL_URL', ''),
            'https://legal.oxyfit.org'
        );
        $legalHost = strtolower((string)(parse_url($legalUrl, PHP_URL_HOST) ?: 'legal.oxyfit.org'));

        $loginUrl = rtrim(oxyfitDomainNormalizeUrl(
            oxyfitDomainEnv('OXYFIT_LOGIN_URL', ''),
            $saasUrl
        ), '/') . '/';

        $apiUrl = rtrim(oxyfitDomainNormalizeUrl(
            oxyfitDomainEnv('OXYFIT_API_URL', ''),
            $saasUrl . '/api'
        ), '/');

        $demoUrl = rtrim(oxyfitDomainNormalizeUrl(
            oxyfitDomainEnv('OXYFIT_DEMO_URL', ''),
            'https://demo.' . $saasDomain
        ), '/');

        $mobileConfigUrl = rtrim(oxyfitDomainNormalizeUrl(
            oxyfitDomainEnv('OXYFIT_MOBILE_CONFIG_URL', ''),
            $apiUrl . '/public/mobile-config'
        ), '/');

        // Store badges are only clickable when a verified official listing URL is supplied.
        // The Android Play listing is intentionally empty until an official listing is verified.
        $androidAppUrl = trim(oxyfitDomainEnv('OXYFIT_ANDROID_APP_URL', ''));
        if ($androidAppUrl !== '' && !preg_match('#^https://play\.google\.com/store/apps/details\?id=[A-Za-z0-9._]+$#', $androidAppUrl)) {
            $androidAppUrl = '';
        }
        $iosAppUrl = trim(oxyfitDomainEnv('OXYFIT_IOS_APP_URL', ''));
        if ($iosAppUrl !== '' && !preg_match('#^https://apps\.apple\.com/[^\s]+$#', $iosAppUrl)) {
            $iosAppUrl = '';
        }

        $validEmail = static function (string $value, string $fallback): string {
            return filter_var(trim($value), FILTER_VALIDATE_EMAIL) ? trim($value) : $fallback;
        };
        $enquiryEmail = $validEmail(oxyfitDomainEnv('OXYFIT_ENQUIRY_EMAIL', ''), 'enquiry@oxyfit.org');
        // Public site exposes only the enquiry mailbox. Internal sender identities
        // (notifications, support, no-reply) live in the private app config and are
        // never published in public pages, assets, docs or public API payloads.
        $emailEnv = oxyfitDomainEnv('OXYFIT_PUBLIC_EMAIL', '');
        $productEmail = $validEmail($emailEnv, $enquiryEmail);
        $phoneEnv = oxyfitDomainEnv('OXYFIT_PUBLIC_PHONE', '');
        $productPhone = preg_match('/^\+?[0-9][0-9\s\-().]{5,29}$/', $phoneEnv) ? $phoneEnv : '+91 80070 60308';

        $config = [
            'publicUrl' => $publicUrl,
            'publicHost' => $publicHost,
            'publicBareHost' => $publicBareHost,
            'docsUrl' => $docsUrl,
            'docsHost' => $docsHost,
            'legalUrl' => $legalUrl,
            'legalHost' => $legalHost,
            'saasDomain' => $saasDomain,
            'saasHost' => $saasHost,
            'saasUrl' => $saasUrl,
            'loginUrl' => $loginUrl,
            'apiUrl' => $apiUrl,
            'demoUrl' => $demoUrl,
            'demoHost' => strtolower((string)(parse_url($demoUrl, PHP_URL_HOST) ?: ('demo.' . $saasDomain))),
            'tenantPattern' => 'https://{tenant}.' . $saasDomain,
            'mobileConfigUrl' => $mobileConfigUrl,
            'androidAppUrl' => $androidAppUrl,
            'iosAppUrl' => $iosAppUrl,
            'contactEmail' => $productEmail,
            'enquiryEmail' => $enquiryEmail,
            'contactPhone' => $productPhone,
            'contactPhoneE164' => '+' . preg_replace('/\D+/', '', $productPhone),
            'whatsappUrl' => 'https://wa.me/' . ltrim('+' . preg_replace('/\D+/', '', $productPhone), '+'),
            'legacyPublicHost' => 'www.' . $saasDomain,
            'legacyDocsHost' => 'docs.' . $saasDomain,
            'apexRedirectToPublic' => oxyfitDomainBoolEnv('OXYFIT_APEX_REDIRECT_TO_PUBLIC', false),
            'localHosts' => ['localhost', '127.0.0.1', '::1', '[::1]'],
        ];
        return $config;
    }
}

if (!function_exists('oxyfitDomainDefineConstants')) {
    /**
     * Publish the central domain values as constants for legacy call sites.
     */
    function oxyfitDomainDefineConstants(): void
    {
        $c = oxyfitDomainConfig();
        $definitions = [
            'OXYFIT_PUBLIC_DOMAIN' => $c['publicHost'],
            'OXYFIT_PUBLIC_BARE_DOMAIN' => $c['publicBareHost'],
            'OXYFIT_PUBLIC_URL' => $c['publicUrl'],
            'OXYFIT_PRODUCT_URL' => $c['publicUrl'],
            'OXYFIT_DOCS_DOMAIN' => $c['docsHost'],
            'OXYFIT_DOCS_URL' => $c['docsUrl'],
            'OXYFIT_LEGAL_DOMAIN' => $c['legalHost'],
            'OXYFIT_LEGAL_URL' => $c['legalUrl'],
            'OXYFIT_SAAS_DOMAIN' => $c['saasHost'],
            'OXYFIT_PLATFORM_BASE_DOMAIN' => $c['saasDomain'],
            'OXYFIT_SAAS_URL' => $c['saasUrl'],
            'OXYFIT_LOGIN_URL' => $c['loginUrl'],
            'OXYFIT_API_URL' => $c['apiUrl'],
            'OXYFIT_DEMO_URL' => $c['demoUrl'],
            'OXYFIT_TENANT_PATTERN' => $c['tenantPattern'],
            'OXYFIT_MOBILE_CONFIG_URL' => $c['mobileConfigUrl'],
            'OXYFIT_ANDROID_APP_URL' => $c['androidAppUrl'],
            'OXYFIT_IOS_APP_URL' => $c['iosAppUrl'],
            'OXYFIT_PRODUCT_EMAIL' => $c['contactEmail'],
            'OXYFIT_ENQUIRY_EMAIL' => $c['enquiryEmail'],
            'OXYFIT_PRODUCT_PHONE' => $c['contactPhone'],
            'OXYFIT_PRODUCT_PHONE_E164' => $c['contactPhoneE164'],
            'OXYFIT_PRODUCT_WHATSAPP' => $c['whatsappUrl'],
        ];
        foreach ($definitions as $name => $value) {
            if (!defined($name)) {
                define($name, $value);
            }
        }
    }
}

if (!function_exists('oxyfitPublicUrl')) {
    /** Build an absolute URL on the canonical public website. */
    function oxyfitPublicUrl(string $path = ''): string
    {
        $c = oxyfitDomainConfig();
        $path = trim($path);
        if ($path === '' || $path === '/') return $c['publicUrl'] . '/';
        return $c['publicUrl'] . '/' . ltrim($path, '/');
    }
}

if (!function_exists('oxyfitDocsUrl')) {
    /** Build an absolute URL on the canonical documentation host. */
    function oxyfitDocsUrl(string $path = ''): string
    {
        $c = oxyfitDomainConfig();
        $path = trim($path);
        if ($path === '' || $path === '/') return $c['docsUrl'] . '/';
        return $c['docsUrl'] . '/' . ltrim($path, '/');
    }
}

if (!function_exists('oxyfitTenantUrl')) {
    /** Build a tenant subdomain URL under the SaaS base domain. */
    function oxyfitTenantUrl(string $tenant, string $path = ''): string
    {
        $c = oxyfitDomainConfig();
        $label = strtolower(trim($tenant));
        $label = preg_replace('/[^a-z0-9-]/', '', $label);
        if ($label === '') return $c['saasUrl'] . '/';
        $url = 'https://' . $label . '.' . $c['saasDomain'];
        $path = trim($path);
        return $url . ($path === '' || $path === '/' ? '/' : '/' . ltrim($path, '/'));
    }
}

if (!function_exists('oxyfitDomainClassifyHost')) {
    /**
     * Pure reserved-host classification shared by the app, public site and docs.
     * Tenant/custom hosts are resolved against the database by the app resolver.
     */
    function oxyfitDomainClassifyHost(string $host): array
    {
        $c = oxyfitDomainConfig();
        $host = strtolower(trim($host));
        $host = preg_replace('/:\d+$/', '', $host) ?? '';
        $out = ['host' => $host, 'kind' => 'unknown', 'canonicalHost' => $host, 'redirect' => '', 'isLocal' => false];

        if ($host === '') return $out;
        if (in_array($host, $c['localHosts'], true)) {
            $out['kind'] = 'local';
            $out['isLocal'] = true;
            return $out;
        }
        if ($host === $c['publicHost']) {
            $out['kind'] = 'public';
            return $out;
        }
        if ($host === $c['publicBareHost']) {
            $out['kind'] = 'public';
            $out['canonicalHost'] = $c['publicHost'];
            $out['redirect'] = $c['publicUrl'];
            return $out;
        }
        if ($host === $c['docsHost']) {
            $out['kind'] = 'docs';
            return $out;
        }
        if ($host === $c['legalHost']) {
            $out['kind'] = 'legal';
            return $out;
        }
        if ($host === $c['legacyDocsHost']) {
            $out['kind'] = 'docs_legacy';
            $out['canonicalHost'] = $c['docsHost'];
            $out['redirect'] = $c['docsUrl'];
            return $out;
        }
        if ($host === $c['legacyPublicHost']) {
            $out['kind'] = 'public_legacy';
            $out['canonicalHost'] = $c['publicHost'];
            $out['redirect'] = $c['publicUrl'];
            return $out;
        }
        if ($host === $c['saasDomain']) {
            // The SaaS apex always routes as the app host; oxyfitEnforceHostPolicy
            // optionally redirects public GET/HEAD traffic to the website while
            // keeping /api and /cron available for mobile and API clients.
            $out['kind'] = 'app';
            return $out;
        }
        if ($host === 'app.' . $c['saasDomain']) {
            $out['kind'] = 'app';
            return $out;
        }
        if ($host === $c['demoHost']) {
            $out['kind'] = 'tenant_candidate';
            return $out;
        }
        $suffix = '.' . $c['saasDomain'];
        if (substr($host, -strlen($suffix)) === $suffix) {
            $label = substr($host, 0, -strlen($suffix));
            if ($label !== '' && strpos($label, '.') === false) {
                if (in_array($label, ['www', 'docs', 'legal', 'app', 'api', 'admin', 'static', 'cdn', 'mail'], true)) {
                    return $out;
                }
                $out['kind'] = 'tenant_candidate';
                return $out;
            }
        }
        return $out;
    }
}

if (!function_exists('oxyfitDetectSetupBaseUrl')) {
    /**
     * Auto-detect the current installation origin for the setup wizard's
     * Application Base URL field. This is only a suggested value: the host is
     * still validated server-side on submit (including the explicit demo opt-in).
     */
    function oxyfitDetectSetupBaseUrl(): string
    {
        $host = trim((string)($_SERVER['HTTP_HOST'] ?? ''));
        if ($host === '') {
            $host = trim((string)($_SERVER['SERVER_NAME'] ?? ''));
        }
        if ($host === '') {
            return '';
        }
        if (strpos($host, ',') !== false) {
            $host = trim(explode(',', $host)[0]);
        }
        $host = preg_replace('/\s+/', '', $host) ?? '';
        if ($host === '' || preg_match('#[/\\\\@?\#]#', $host)) {
            return '';
        }
        $https = !empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off';
        $protoHeader = (string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '');
        if ($protoHeader !== '' && strtolower(trim(explode(',', $protoHeader)[0])) === 'https') {
            $https = true;
        }
        if ((string)($_SERVER['SERVER_PORT'] ?? '') === '443') {
            $https = true;
        }
        return ($https ? 'https' : 'http') . '://' . strtolower($host);
    }
}

if (!function_exists('oxyfitValidateSetupHost')) {
    /**
     * Validate the Application Base URL required during a fresh installation.
     * A normal installation requires an explicit production FQDN (rejecting
     * blank values, IPs, ports, local/reserved TLDs and platform domains).
     * When the administrator explicitly ticks "Is this a demo?", the only
     * accepted value is exactly https://demo.oxyfit.app.
     *
     * @return array{valid:bool,host:string,url:string,error:string}
     */
    function oxyfitValidateSetupHost(string $value, bool $demoConfirmed = false): array
    {
        $c = oxyfitDomainConfig();
        $demoHost = strtolower((string)($c['demoHost'] ?? 'demo.oxyfit.app')) ?: 'demo.oxyfit.app';
        $demoUrl = 'https://' . $demoHost;
        $raw = trim($value);
        if ($demoConfirmed) {
            if ($raw === '') {
                return ['valid' => false, 'host' => '', 'url' => '', 'error' => 'When "Is this a demo?" is checked, Application Base URL must be exactly ' . $demoUrl . '.'];
            }
            // When the administrator explicitly confirms "Is this a demo?", only
            // the exact HTTPS demo origin is accepted (no scheme omission, port,
            // path, credentials, query string or fragment).
            $demoPattern = '#^https://' . preg_quote($demoHost, '#') . '/?$#i';
            if (!preg_match($demoPattern, $raw)) {
                return ['valid' => false, 'host' => '', 'url' => '', 'error' => 'When "Is this a demo?" is checked, Application Base URL must be exactly ' . $demoUrl . ' (HTTPS, no port, path or query string).'];
            }
            return ['valid' => true, 'host' => $demoHost, 'url' => $demoUrl, 'error' => ''];
        }
        if ($raw === '') {
            return ['valid' => false, 'host' => '', 'url' => '', 'error' => 'Application Base URL is required. Enter the production FQDN where this OxyFit installation will run (for example https://app.yourcompany.com).'];
        }
        if (strpos($raw, '://') === false) {
            $raw = 'https://' . $raw;
        }
        $parts = parse_url($raw);
        if (!is_array($parts) || empty($parts['host'])) {
            return ['valid' => false, 'host' => '', 'url' => '', 'error' => 'Please enter a valid Application Base URL with a production FQDN.'];
        }
        $scheme = strtolower((string)($parts['scheme'] ?? ''));
        if (!in_array($scheme, ['http', 'https'], true)) {
            return ['valid' => false, 'host' => '', 'url' => '', 'error' => 'Application Base URL must start with http:// or https://.'];
        }
        if (!empty($parts['user']) || !empty($parts['pass']) || isset($parts['port']) || isset($parts['query']) || isset($parts['fragment'])) {
            return ['valid' => false, 'host' => '', 'url' => '', 'error' => 'Application Base URL must be a clean production FQDN without credentials, port, query string or fragment.'];
        }
        $host = strtolower((string)$parts['host']);
        if (strpos($host, '..') !== false) {
            return ['valid' => false, 'host' => '', 'url' => '', 'error' => 'Please enter a valid production FQDN.'];
        }
        $host = rtrim($host, '.');
        if ($host === $demoHost || $host === 'demo.oxyfit.app') {
            return ['valid' => false, 'host' => '', 'url' => '', 'error' => 'demo.oxyfit.app is only allowed for a demo installation. Tick "Is this a demo?" to install the demo at ' . $demoUrl . ', or enter your own production FQDN.'];
        }
        $ipCandidate = trim($host, '[]');
        if (filter_var($ipCandidate, FILTER_VALIDATE_IP)) {
            return ['valid' => false, 'host' => '', 'url' => '', 'error' => 'IP addresses and local hosts cannot be used. Enter a production FQDN such as app.yourcompany.com.'];
        }
        if (strlen($host) > 253 || !preg_match('/^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+(?:[a-z]{2,63}|xn--[a-z0-9-]{2,59})$/', $host)) {
            return ['valid' => false, 'host' => '', 'url' => '', 'error' => 'Enter a valid production FQDN with a public domain suffix (for example app.yourcompany.com).'];
        }
        $labels = explode('.', $host);
        $tld = (string)end($labels);
        $blockedTlds = ['localhost', 'local', 'localdomain', 'test', 'invalid', 'example', 'internal', 'lan', 'home', 'arpa', 'onion'];
        if (in_array($tld, $blockedTlds, true)) {
            return ['valid' => false, 'host' => '', 'url' => '', 'error' => 'Local, test and reserved domains cannot be used. Enter a production FQDN.'];
        }
        $blockedHosts = array_filter([
            strtolower((string)($c['demoHost'] ?? '')),
            strtolower((string)($c['publicHost'] ?? '')),
            strtolower((string)($c['publicBareHost'] ?? '')),
            strtolower((string)($c['docsHost'] ?? '')),
            strtolower((string)($c['legalHost'] ?? '')),
            strtolower((string)($c['saasDomain'] ?? '')),
            strtolower((string)($c['saasHost'] ?? '')),
            'demo.oxyfit.app',
        ]);
        if (in_array($host, $blockedHosts, true)) {
            return ['valid' => false, 'host' => '', 'url' => '', 'error' => 'demo.oxyfit.app and reserved OxyFit public, docs, legal and app hosts cannot be used for a new installation. Enter your own production FQDN or a public tenant subdomain such as https://studio.oxyfit.app.'];
        }
        // Public tenant subdomains under the SaaS wildcard (https://<subdomain>.oxyfit.app)
        // are valid application base URLs. Apex, nested, reserved-label, non-HTTPS and
        // other OxyFit platform hosts remain rejected.
        $saasDomainForSetup = strtolower((string)($c['saasDomain'] ?? 'oxyfit.app')) ?: 'oxyfit.app';
        $saasBasesForSetup = array_values(array_unique(array_filter([$saasDomainForSetup, 'oxyfit.app'], static function ($b) {
            return is_string($b) && preg_match('/^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}$/', $b) === 1;
        })));
        $setupPlatformSubdomain = false;
        foreach ($saasBasesForSetup as $saasBase) {
            $saasSuffix = '.' . $saasBase;
            if (substr($host, -strlen($saasSuffix)) !== $saasSuffix) continue;
            $label = substr($host, 0, -strlen($saasSuffix));
            if ($label === '' || strpos($label, '.') !== false) continue;
            if (in_array($label, ['www', 'docs', 'legal', 'app', 'api', 'admin', 'static', 'cdn', 'mail'], true)) {
                return ['valid' => false, 'host' => '', 'url' => '', 'error' => 'Reserved OxyFit platform hosts (www, docs, legal, app, api, admin, static, cdn, mail) cannot be used for a new installation. Enter your own production FQDN or a public tenant subdomain such as https://studio.oxyfit.app.'];
            }
            if ($scheme !== 'https') {
                return ['valid' => false, 'host' => '', 'url' => '', 'error' => 'OxyFit public tenant subdomains (https://*.oxyfit.app) require HTTPS. Enter https://' . $host . '.'];
            }
            $setupPlatformSubdomain = true;
            break;
        }
        $platformRoots = array_values(array_unique(array_filter([
            strtolower((string)($c['saasDomain'] ?? '')),
            strtolower((string)($c['publicBareHost'] ?? '')),
            'oxyfit.app',
            'oxyfit.org',
        ])));
        $envPlatform = getenv('OXYFIT_PLATFORM_DOMAINS');
        if ($envPlatform !== false && trim((string)$envPlatform) !== '') {
            foreach (preg_split('/[\s,]+/', (string)$envPlatform) as $pd) {
                $pd = strtolower(trim((string)$pd));
                if ($pd !== '') $platformRoots[] = $pd;
            }
        }
        if (!$setupPlatformSubdomain) {
            foreach (array_unique($platformRoots) as $root) {
                if ($host === $root || substr($host, -strlen('.' . $root)) === '.' . $root) {
                    return ['valid' => false, 'host' => '', 'url' => '', 'error' => 'Reserved OxyFit platform hosts (including demo.oxyfit.app, www, docs, legal, apex and nested hosts) cannot be used for a new installation. Enter your own production FQDN or a public tenant subdomain such as https://studio.oxyfit.app.'];
                }
            }
        }
        foreach ($labels as $label) {
            if (in_array($label, ['demo', 'www', 'docs', 'legal', 'app', 'api', 'admin', 'static', 'cdn', 'mail'], true) && count($labels) <= 2) {
                return ['valid' => false, 'host' => '', 'url' => '', 'error' => 'Reserved host labels cannot be used. Enter a production FQDN such as app.yourcompany.com.'];
            }
        }
        $path = (string)($parts['path'] ?? '');
        if ($path === '/') $path = '';
        $path = rtrim($path, '/');
        $url = $scheme . '://' . $host . $path;
        return ['valid' => true, 'host' => $host, 'url' => $url, 'error' => ''];
    }
}
