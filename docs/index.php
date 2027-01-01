<?php
/**
 * OxyFit documentation (self-contained).
 * Canonical host: https://docs.oxyfit.org/ (local dev also serves /docs and /public/docs).
 * Set OXYFIT_DOCS_BASE_PATH to override the detected base path.
 */
declare(strict_types=1);

require_once __DIR__ . '/_alert_client.php';
oxyfitAlertClientInstall('docs');
$manifest = require __DIR__ . '/manifest.php';
$topics = $manifest['topics'] ?? [];
$categories = $manifest['categories'] ?? [];

$requestPath = rawurldecode((string)(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/'));
$envBase = $_SERVER['OXYFIT_DOCS_BASE_PATH'] ?? getenv('OXYFIT_DOCS_BASE_PATH');
$base = '';
if (is_string($envBase) && trim($envBase) !== '') {
    $base = '/' . trim($envBase, '/');
    if ($base === '/') $base = '';
} else {
    $scriptName = str_replace('\\', '/', (string)($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
    if (substr($scriptName, -10) === '/index.php') {
        $dir = substr($scriptName, 0, -10);
    } else {
        $dir = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
    }
    $dir = ($dir === '.' || $dir === '/') ? '' : $dir;
    // App-root Apache rewrite maps /docs/* to public/docs/index.php while SCRIPT_NAME keeps
    // the physical /public/docs path. Prefer the public /docs URL prefix in that case.
    if (preg_match('#^(.*)/public/docs$#', $dir, $dirMatch)) {
        $prefix = $dirMatch[1];
        $docsAtPrefix = $prefix . '/docs';
        $publicDocsAtPrefix = $prefix . '/public/docs';
        if ($requestPath === $publicDocsAtPrefix || strpos($requestPath, $publicDocsAtPrefix . '/') === 0) {
            $base = $publicDocsAtPrefix;
        } else {
            $base = $docsAtPrefix;
        }
    } else {
        $base = $dir;
    }
}
// Never expose /index.php directly; keep every docs address extension-free.
if (preg_match('#/index\.php$#i', $requestPath)) {
    header('Location: ' . ($base === '' ? '/' : $base), true, 301);
    exit;
}
if ($base !== '' && ($requestPath === $base || strpos($requestPath, $base . '/') === 0)) {
    $rest = substr($requestPath, strlen($base));
} else {
    $rest = $requestPath;
}
$rest = trim($rest, '/');
$segments = $rest === '' ? [] : array_values(array_filter(explode('/', $rest), static fn($s) => $s !== ''));

$docsEnv = static function (string $key, string $fallback): string {
    $v = getenv($key);
    $v = is_string($v) ? trim($v) : '';
    return $v !== '' ? $v : $fallback;
};
$domainFile = is_file(dirname(__DIR__) . '/_domains.php') ? dirname(__DIR__) . '/_domains.php' : __DIR__ . '/_domains.php';
if (!is_file($domainFile) || !function_exists('oxyfitDomainConfig')) {
    if (is_file($domainFile)) require_once $domainFile;
}
if (!function_exists('oxyfitDomainConfig')) {
    http_response_code(500);
    header('Content-Type: text/html; charset=UTF-8');
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Configuration error</title></head><body style="font-family:system-ui,sans-serif;padding:2rem"><h1>Configuration error</h1><p>The central OxyFit domain configuration file is missing.</p></body></html>';
    exit;
}
$domain = oxyfitDomainConfig();
$requestHostRaw = strtolower(trim((string)($_SERVER['HTTP_HOST'] ?? '')));
$requestHost = preg_replace('/:\d+$/', '', $requestHostRaw);
if (!preg_match('/^[a-z0-9.-]+$/', (string)$requestHost)) $requestHost = '';
$requestScheme = (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off') ? 'https' : 'http';
if (strtolower(trim((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''))) === 'https') $requestScheme = 'https';
$appRoot = dirname(__DIR__, 2);
$docsInApp = is_file($appRoot . '/api/router.php');
$docsHostValid = $requestHost !== '' && strpos($requestHostRaw, ' ') === false && strpos($requestHostRaw, '/') === false
    && strpos($requestHostRaw, ',') === false && strpos($requestHostRaw, "\n") === false && strpos($requestHostRaw, "\r") === false
    && preg_match('/^[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?(?:\.[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?)*$/', $requestHost) === 1;
$docsFail = static function (int $code): void {
    http_response_code($code);
    header('Content-Type: text/html; charset=UTF-8');
    $heading = $code === 421 ? '421 Misdirected Request' : '400 — Unrecognized host';
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Unrecognized host</title></head><body style="font-family:system-ui,sans-serif;padding:2rem"><h1>' . $heading . '</h1><p>This domain is not configured for this OxyFit documentation deployment.</p></body></html>';
    exit;
};
if (!$docsHostValid) $docsFail(400);
if (!in_array($requestHost, $domain['localHosts'], true)) {
    $class = function_exists('oxyfitDomainClassifyHost') ? oxyfitDomainClassifyHost($requestHost) : ['kind' => 'unknown'];
    $kind = (string)($class['kind'] ?? 'unknown');
    $method = strtoupper((string)($_SERVER['REQUEST_METHOD'] ?? 'GET'));
    $isRead = in_array($method, ['GET', 'HEAD'], true);
    $query = (string)($_SERVER['QUERY_STRING'] ?? '');
    $docsRedirect = static function (string $target) use ($query): void {
        if ($query !== '') $target .= (strpos($target, '?') === false ? '?' : '&') . $query;
        header('Location: ' . $target, true, 301);
        exit;
    };
    $suffixAfterDocs = static function (string $path): string {
        if (preg_match('#^/(?:public/)?docs(?:/(.*))?$#', $path, $m)) {
            $rest = trim((string)($m[1] ?? ''), '/');
            return $rest === '' ? '/' : '/' . $rest;
        }
        return $path === '' ? '/' : $path;
    };
    $pathOnly = $requestPath === '' ? '/' : $requestPath;
    // Legacy documentation host and public site /docs paths canonicalise to docs.oxyfit.org.
    if ($kind === 'docs_legacy') {
        $docsRedirect(rtrim($domain['docsUrl'], '/') . $suffixAfterDocs($pathOnly));
    }
    if ($kind === 'public_legacy' || $requestHost === $domain['publicBareHost']) {
        if (preg_match('#^/(?:public/)?docs(?:/|$)#', $pathOnly)) {
            $docsRedirect(rtrim($domain['docsUrl'], '/') . $suffixAfterDocs($pathOnly));
        }
        $docsRedirect(rtrim($domain['publicUrl'], '/') . ($pathOnly === '/' ? '/' : $pathOnly));
    }
    if ($kind === 'public') {
        if (preg_match('#^/(?:public/)?docs(?:/|$)#', $pathOnly)) {
            $docsRedirect(rtrim($domain['docsUrl'], '/') . $suffixAfterDocs($pathOnly));
        }
        $docsFail(421);
    }
    if ($kind !== 'docs') {
        $allowUnknown = in_array(strtolower(trim((string)(getenv('OXYFIT_ALLOW_UNKNOWN_HOSTS') ?: ''))), ['1', 'true', 'yes'], true);
        if (!$allowUnknown) $docsFail($kind === 'unknown' ? 400 : 421);
    } elseif ($requestScheme !== 'https' && $isRead) {
        $docsRedirect(rtrim($domain['docsUrl'], '/') . $suffixAfterDocs($pathOnly));
    }
}
$siteUrl = rtrim($docsEnv('OXYFIT_PUBLIC_SITE_URL', $domain['publicUrl']), '/');
$contactUrl = 'https://www.oxyfit.org/contact';
$loginUrl = rtrim($docsEnv('OXYFIT_LOGIN_URL', $domain['loginUrl']), '/') . '/';
$configuredCanonicalBase = trim((string)getenv('OXYFIT_DOCS_CANONICAL_BASE'));
$canonicalBase = rtrim($docsEnv('OXYFIT_DOCS_CANONICAL_BASE', $domain['docsUrl']), '/');
$contactEmail = $docsEnv('OXYFIT_PUBLIC_EMAIL', $domain['contactEmail']);
if (!filter_var($contactEmail, FILTER_VALIDATE_EMAIL) || in_array(strtolower($contactEmail), ['oxyfit@oxyfit.app', 'info@oxyfit.app'], true)) $contactEmail = $domain['contactEmail'];
$contactPhone = $docsEnv('OXYFIT_PUBLIC_PHONE', $domain['contactPhone']);
if (!preg_match('/^\+?[0-9][0-9\s\-().]{5,29}$/', $contactPhone)) $contactPhone = $domain['contactPhone'];

// Branding defaults (site-config.json in public/data and, when present, the app's Branding module).
$brand = ['appTitle' => 'OxyFit', 'logoUrl' => 'assets/img/oxyfit-logo.png', 'faviconUrl' => 'assets/img/oxyfit-icon.png', 'primaryColor' => '#DA092D'];
$configFile = __DIR__ . '/../data/site-config.json';
if (is_file($configFile)) {
    $decoded = json_decode((string)file_get_contents($configFile), true);
    if (is_array($decoded)) {
        foreach (['appTitle', 'logoUrl', 'faviconUrl', 'primaryColor'] as $k) {
            if (!empty($decoded[$k]) && is_string($decoded[$k])) $brand[$k] = $decoded[$k];
        }
        if (!empty($decoded['contactEmail']) && is_string($decoded['contactEmail']) && filter_var($decoded['contactEmail'], FILTER_VALIDATE_EMAIL) && !in_array(strtolower(trim($decoded['contactEmail'])), ['oxyfit@oxyfit.app', 'info@oxyfit.app'], true)) $contactEmail = $decoded['contactEmail'];
        if (!empty($decoded['contactPhone']) && is_string($decoded['contactPhone']) && preg_match('/^\+?[0-9][0-9\s\-().]{5,29}$/', $decoded['contactPhone'])) $contactPhone = $decoded['contactPhone'];
    }
}
$appRoot = dirname(__DIR__, 2);
$docsInApp = is_file($appRoot . '/api/router.php');
if ($docsInApp && is_file($appRoot . '/config/installed.lock') && is_file($appRoot . '/config/database.php')) {
    try {
        require_once $appRoot . '/config/app.php';
        require_once $appRoot . '/includes/db.php';
        $dbBrand = getPublicBrandingPayload(getDB()) ?: [];
        foreach (['appTitle', 'logoUrl', 'faviconUrl', 'primaryColor'] as $k) {
            if (!empty($dbBrand[$k]) && is_string($dbBrand[$k])) $brand[$k] = $dbBrand[$k];
        }
        if (!empty($dbBrand['contactEmail']) && is_string($dbBrand['contactEmail']) && filter_var($dbBrand['contactEmail'], FILTER_VALIDATE_EMAIL) && !in_array(strtolower(trim($dbBrand['contactEmail'])), ['oxyfit@oxyfit.app', 'info@oxyfit.app'], true)) $contactEmail = $dbBrand['contactEmail'];
        if (!empty($dbBrand['contactPhone']) && is_string($dbBrand['contactPhone']) && preg_match('/^\+?[0-9][0-9\s\-().]{5,29}$/', $dbBrand['contactPhone'])) $contactPhone = $dbBrand['contactPhone'];
    } catch (Throwable $e) {
        error_log('[docs] branding unavailable: ' . $e->getMessage());
    }
}
$contactPhoneE164 = '+' . preg_replace('/\D+/', '', $contactPhone);
$enquiryEmail = $domain['enquiryEmail'] ?? $contactEmail;
$appTitle = $brand['appTitle'] ?: 'OxyFit';
$brandColor = preg_match('/^#[0-9a-fA-F]{3,8}$/', (string)$brand['primaryColor']) ? $brand['primaryColor'] : '#DA092D';
/** Resolve branding asset paths for docs (public docs assets, app-root uploads, or external URLs). */
$docsAsset = static function (string $url, string $fallback) use ($base, $docsInApp, $appRoot, $siteUrl): string {
    $url = trim($url);
    if ($url === '' || strpos($url, '..') !== false) return $fallback;
    if (preg_match('#^https?://#i', $url)) return $url;
    if ($url[0] === '/' && substr($url, 0, 2) !== '//') return $url;
    if (!preg_match('#^(assets|uploads)/[A-Za-z0-9._~\-/% ]+$#', $url)) return $fallback;
    if (is_file(__DIR__ . '/' . $url)) return $base . '/' . $url;
    if ($docsInApp && is_file($appRoot . '/' . $url)) return '/' . $url;
    if (!$docsInApp && is_file($appRoot . '/' . $url)) return $siteUrl . '/' . $url;
    return $fallback;
};
$logoUrl = $docsAsset((string)$brand['logoUrl'], $base . '/assets/img/oxyfit-logo.png');
$faviconFinal = $docsAsset((string)($brand['faviconUrl'] ?? ''), $base . '/assets/img/oxyfit-icon.png');

// Resolve route.
$slug = '';
$isHome = true;
$notFound = false;
// Source files and the internal manifest must never be exposed; render a safe 404.
if ($rest !== '' && (preg_match('/\.(md|json)$/i', $rest) || strcasecmp(basename($rest), 'manifest.php') === 0 || strpos($rest, 'content/') === 0)) {
    $notFound = true;
} elseif ($rest !== '' && preg_match('/\.(php|html?)$/i', $rest)) {
    $notFound = true;
}
if (!$notFound && $segments) {
    $candidate = end($segments);
    if (count($segments) === 1 && isset($topics[$candidate])) {
        $slug = $candidate;
        $isHome = false;
    } elseif (count($segments) === 2 && isset($topics[$segments[1]])) {
        $topicCat = (string)($topics[$segments[1]]['category'] ?? '');
        if ($segments[0] === $topicCat || $segments[0] === (string)($topics[$segments[1]]['categoryTitle'] ?? '')) {
            $slug = $segments[1];
            $isHome = false;
        } else {
            $notFound = true;
        }
    } else {
        $notFound = true;
    }
    if (!$isHome && !$notFound && substr($requestPath, -1) === '/') {
        $target = $base . '/' . implode('/', $segments);
        $qs = (string)($_SERVER['QUERY_STRING'] ?? '');
        header('Location: ' . $target . ($qs !== '' ? '?' . $qs : ''), true, 301);
        exit;
    }
}

function oxyDocsE($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function oxyDocsInline(string $text, string $base, string $siteUrl): string {
    $text = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    $text = preg_replace_callback('/`([^`]+)`/', static fn($m) => '<code>' . $m[1] . '</code>', $text);
    $resolve = static function (string $url) use ($base): string {
        $url = html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $url = trim($url);
        if ($url === '' || strpos($url, '..') !== false) return '';
        if ($url[0] === '#') return $url;
        if (preg_match('#^(https?://|mailto:|tel:)#i', $url)) return $url;
        if (preg_match('#^javascript:#i', $url)) return '';
        if (strpos($url, 'images/') === 0) return $base . '/' . $url;
        if (strpos($url, '/') === 0) return $url;
        if ($url === 'contact') return 'https://www.oxyfit.org/contact';
        if (preg_match('/\.md$/i', $url)) $url = preg_replace('/\.md$/i', '', $url);
        return $base . '/' . $url;
    };
    $text = preg_replace_callback('/!\[([^\]]*)\]\(([^)\s]+)(?:\s+\"[^\"]*\")?\)/', static function ($m) use ($resolve) {
        $u = $resolve($m[2]);
        if ($u === '') return $m[1];
        return '<img src="' . oxyDocsE($u) . '" alt="' . $m[1] . '" loading="lazy" decoding="async">';
    }, $text);
    $text = preg_replace_callback('/\[([^\]]+)\]\(([^)\s]+)(?:\s+\"[^\"]*\")?\)/', static function ($m) use ($resolve) {
        $u = $resolve($m[2]);
        if ($u === '') return $m[1];
        $external = preg_match('#^https?://#i', $u) && strpos($u, $siteUrl . '/') !== 0 && $u !== $siteUrl ? ' target="_blank" rel="noopener"' : '';
        return '<a href="' . oxyDocsE($u) . '"' . $external . '>' . $m[1] . '</a>';
    }, $text);
    $text = preg_replace('/\*\*([^*]+)\*\*/', '<strong>$1</strong>', $text);
    return $text;
}

function oxyDocsMarkdown(string $md, string $base, string $siteUrl): string {
    $lines = preg_split('/\r\n|\r|\n/', $md);
    $html = '';
    $para = [];
    $list = null;
    $inCode = false;
    $code = [];
    $headingIds = [];
    $table = null;
    $flushPara = static function () use (&$para, &$html, $base, $siteUrl) {
        if ($para) {
            $html .= '<p>' . oxyDocsInline(implode(' ', $para), $base, $siteUrl) . "</p>\n";
            $para = [];
        }
    };
    $flushList = static function () use (&$list, &$html, $base, $siteUrl) {
        if ($list) {
            $html .= '<' . $list['tag'] . ">\n";
            foreach ($list['items'] as $item) {
                $html .= '<li>' . oxyDocsInline($item, $base, $siteUrl) . "</li>\n";
            }
            $html .= '</' . $list['tag'] . ">\n";
            $list = null;
        }
    };
    $flushTable = static function () use (&$table, &$html, $base, $siteUrl) {
        if ($table) {
            $html .= '<div class="docs-table-wrap"><table class="docs-md-table">';
            if (!empty($table['head'])) {
                $html .= '<thead><tr>';
                foreach ($table['head'] as $cell) $html .= '<th scope="col">' . oxyDocsInline($cell, $base, $siteUrl) . '</th>';
                $html .= '</tr></thead>';
            }
            $html .= '<tbody>';
            foreach ($table['rows'] as $row) {
                $html .= '<tr>';
                foreach ($row as $i => $cell) {
                    $html .= $i === 0 ? '<th scope="row">' : '<td>';
                    $html .= oxyDocsInline($cell, $base, $siteUrl);
                    $html .= $i === 0 ? '</th>' : '</td>';
                }
                $html .= '</tr>';
            }
            $html .= '</tbody></table></div>' . "\n";
            $table = null;
        }
    };
    foreach ($lines as $line) {
        if (!preg_match('/^\|(.+)\|\s*$/', $line)) {
            $flushTable();
        }
        if (preg_match('/^```/', $line)) {
            if (!$inCode) {
                $flushPara(); $flushList();
                $inCode = true; $code = [];
            } else {
                $html .= '<pre><code>' . htmlspecialchars(implode("\n", $code), ENT_QUOTES, 'UTF-8') . "</code></pre>\n";
                $inCode = false;
            }
            continue;
        }
        if ($inCode) { $code[] = $line; continue; }
        if (trim($line) === '') { $flushPara(); $flushList(); continue; }
        if (preg_match('/^(#{2,4})\s+(.+)$/', $line, $m)) {
            $flushPara(); $flushList();
            $level = strlen($m[1]);
            $raw = trim($m[2]);
            $id = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', preg_replace('/\*\*|`/', '', $raw)), '-'));
            if ($id !== '') {
                $n = $headingIds[$id] ?? 0;
                $headingIds[$id] = $n + 1;
                if ($n > 0) $id .= '-' . $n;
                $html .= '<h' . $level . ' id="' . oxyDocsE($id) . '">' . oxyDocsInline($raw, $base, $siteUrl) . '</h' . $level . ">\n";
            } else {
                $html .= '<h' . $level . '>' . oxyDocsInline($raw, $base, $siteUrl) . '</h' . $level . ">\n";
            }
            continue;
        }
        if (trim($line) === '---') { $flushPara(); $flushList(); $html .= "<hr>\n"; continue; }
        if (preg_match('/^\s*[-*]\s+(.+)$/', $line, $m)) {
            $flushPara();
            if (!$list || $list['tag'] !== 'ul') { $flushList(); $list = ['tag' => 'ul', 'items' => []]; }
            $list['items'][] = $m[1];
            continue;
        }
        if (preg_match('/^\s*\d+\.\s+(.+)$/', $line, $m)) {
            $flushPara();
            if (!$list || $list['tag'] !== 'ol') { $flushList(); $list = ['tag' => 'ol', 'items' => []]; }
            $list['items'][] = $m[1];
            continue;
        }
        if (preg_match('/^>\s?(.*)$/', $line, $m)) {
            $flushPara(); $flushList();
            $quote = trim($m[1]);
            $calloutClass = '';
            if (preg_match('/^\[!(NOTE|TIP|IMPORTANT)\]\s*(.*)$/i', $quote, $cm)) {
                $calloutClass = ' docs-callout docs-callout-note';
                $quote = $cm[2] !== '' ? $cm[2] : $cm[1];
            } elseif (preg_match('/^\[!(WARNING|CAUTION)\]\s*(.*)$/i', $quote, $cm)) {
                $calloutClass = ' docs-callout docs-callout-warning';
                $quote = $cm[2] !== '' ? $cm[2] : $cm[1];
            } elseif (preg_match('/^\*\*(Note|Tip|Important):?\*\*\s*(.*)$/i', $quote, $cm)) {
                $calloutClass = ' docs-callout docs-callout-note';
                $quote = $cm[2];
            } elseif (preg_match('/^\*\*(Warning|Caution|Danger):?\*\*\s*(.*)$/i', $quote, $cm)) {
                $calloutClass = ' docs-callout docs-callout-warning';
                $quote = $cm[2];
            }
            $html .= '<blockquote class="' . trim($calloutClass) . '">' . oxyDocsInline($quote, $base, $siteUrl) . "</blockquote>\n";
            continue;
        }
        if (preg_match('/^\|(.+)\|\s*$/', $line, $tm)) {
            $flushPara(); $flushList();
            $cells = array_map(static fn($c) => trim($c), explode('|', $tm[1]));
            $isSeparator = true;
            foreach ($cells as $c) {
                if (!preg_match('/^:?-{3,}:?$/', $c)) { $isSeparator = false; break; }
            }
            if ($isSeparator) continue;
            if ($table === null) {
                $table = ['head' => $cells, 'rows' => []];
            } else {
                $table['rows'][] = $cells;
            }
            continue;
        }
        $para[] = trim($line);
    }
    $flushPara(); $flushList(); $flushTable();
    if ($inCode && $code) {
        $html .= '<pre><code>' . htmlspecialchars(implode("\n", $code), ENT_QUOTES, 'UTF-8') . "</code></pre>\n";
    }
    return $html;
}

$topic = null;
$articleHtml = '';
$contentText = '';
if ($notFound) {
    http_response_code(404);
} elseif (!$isHome) {
    $topic = $topics[$slug];
    $file = __DIR__ . '/content/' . basename((string)($topic['file'] ?? ($slug . '.md')));
    if (!is_file($file)) {
        $notFound = true;
        http_response_code(404);
    } else {
        $md = (string)file_get_contents($file);
        $articleHtml = oxyDocsMarkdown($md, $base, $siteUrl);
        $contentText = trim((string)preg_replace('/\s+/', ' ', preg_replace('/[#*`>\[\]\(\)!]/', ' ', $md)));
        $contentText = function_exists('mb_substr') ? mb_substr($contentText, 0, 3000) : substr($contentText, 0, 3000);
    }
}

$releaseVersions = is_array($manifest['versions'] ?? null) ? $manifest['versions'] : [];
$projectVersions = is_array($manifest['projectVersions'] ?? null) ? $manifest['projectVersions'] : [];
$ecosystemRelease = (string)($manifest['ecosystemRelease'] ?? '');
$manifestCurrentVersion = (string)($manifest['currentVersion'] ?? '');
$docsVersion = $manifestCurrentVersion !== '' ? $manifestCurrentVersion : '2.1.0';
$versionFile = $appRoot . '/version.txt';
if (is_file($versionFile)) {
    $vf = trim((string)@file_get_contents($versionFile));
    if ($vf !== '' && preg_match('/^[0-9]+(?:\.[0-9]+){1,3}$/', $vf)) $docsVersion = $vf;
}
// Version selection is validated server-side against the published manifest.
// Only versions actually shipped are listed; no fabricated releases or dates.
$selectedVersion = trim((string)($_GET['version'] ?? ''));
$knownVersions = array_values(array_filter(array_map(static fn($v) => is_array($v) ? (string)($v['version'] ?? '') : '', $releaseVersions)));
if ($selectedVersion !== '' && !in_array($selectedVersion, $knownVersions, true)) {
    $selectedVersion = $docsVersion;
}
if ($selectedVersion === '') $selectedVersion = $docsVersion;
if ($selectedVersion !== $docsVersion) {
    // If the selected version matches a published historical snapshot, it would be
    // loaded here. Until snapshots exist, always serve the current published content.
    $selectedVersion = $docsVersion;
}
// Build an on-page table of contents from rendered h2/h3 headings.
$docsToc = [];
if (!$notFound && !$isHome && $articleHtml !== '') {
    if (preg_match_all('/<h([23])(?:\s+id="([^"]+)")?>([\s\S]*?)<\/h\1>/i', $articleHtml, $hm, PREG_SET_ORDER)) {
        foreach ($hm as $h) {
            $hid = trim((string)($h[2] ?? ''));
            $label = trim(strip_tags($h[3] ?? ''));
            if ($hid !== '' && $label !== '') {
                $docsToc[] = ['id' => $hid, 'label' => $label, 'level' => (int)$h[1]];
            }
        }
    }
}
$pageTitle = $notFound ? 'Page not found' : ($topic ? ($topic['title'] . ' — ' . $appTitle . ' Docs v' . $docsVersion) : ($appTitle . ' Documentation v' . $docsVersion));
$canonical = $canonicalBase . ($topic ? '/' . $slug : '');
$searchIndex = [];
foreach ($topics as $s => $t) {
    $f = __DIR__ . '/content/' . basename((string)($t['file'] ?? ($s . '.md')));
    $txt = is_file($f) ? (string)file_get_contents($f) : '';
    $plain = trim((string)preg_replace('/\s+/', ' ', preg_replace('/[#*`>\[\]\(\)!]/', ' ', $txt)));
    $searchIndex[] = [
        'slug' => $s,
        'title' => $t['title'],
        'category' => $t['categoryTitle'] ?? '',
        'summary' => $t['summary'] ?? '',
        'text' => function_exists('mb_substr') ? mb_substr($plain, 0, 1200) : substr($plain, 0, 1200),
        'url' => $base . '/' . $s,
    ];
}

// Previous / next topic in manifest order.
$orderedSlugs = [];
foreach ($categories as $cat) {
    foreach (($cat['topics'] ?? []) as $s) $orderedSlugs[] = $s;
}
$prevSlug = null; $nextSlug = null;
if ($topic) {
    $idx = array_search($slug, $orderedSlugs, true);
    if ($idx !== false) {
        $prevSlug = $orderedSlugs[$idx - 1] ?? null;
        $nextSlug = $orderedSlugs[$idx + 1] ?? null;
    }
}
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= oxyDocsE($pageTitle) ?></title>
  <?php $docDescription = $topic['summary'] ?? 'Step-by-step documentation for OxyFit membership management software.'; ?>
  <meta name="description" content="<?= oxyDocsE($docDescription) ?>">
  <meta property="og:site_name" content="<?= oxyDocsE($appTitle . ' Documentation') ?>">
  <meta property="og:title" content="<?= oxyDocsE($pageTitle) ?>">
  <meta property="og:description" content="<?= oxyDocsE($docDescription) ?>">
  <meta property="og:url" content="<?= oxyDocsE($canonical) ?>">
  <meta property="og:type" content="<?= $topic ? 'article' : 'website' ?>">
  <meta name="twitter:card" content="summary">
  <meta name="twitter:title" content="<?= oxyDocsE($pageTitle) ?>">
  <meta name="twitter:description" content="<?= oxyDocsE($docDescription) ?>">
  <link rel="canonical" href="<?= oxyDocsE($canonical) ?>">
  <meta name="theme-color" content="<?= oxyDocsE($brandColor) ?>">
  <link rel="icon" type="image/png" href="<?= oxyDocsE($faviconFinal) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,300..600,0..1,0">
  <link rel="stylesheet" href="<?= oxyDocsE($base) ?>/assets/docs.css">
  <script>document.documentElement.classList.add('js');</script>
</head>
<body style="--brand: <?= oxyDocsE($brandColor) ?>">
  <a class="skip-link" href="#docs-main">Skip to content</a>
  <header class="site-header docs-header">
    <div class="container header-row docs-header-row">
      <button type="button" class="docs-menu-btn" data-docs-menu aria-controls="docs-sidebar" aria-expanded="false" aria-label="Open documentation menu"><span class="material-symbols-outlined">menu</span></button>
      <a class="brand docs-brand" href="<?= oxyDocsE($base) ?>/">
        <img src="<?= oxyDocsE($logoUrl) ?>" alt="<?= oxyDocsE($appTitle) ?>" class="brand-logo docs-logo">
        <span class="docs-brand-text">Documentation</span>
      </a>
      <nav class="main-nav docs-main-nav" aria-label="Main">
        <ul class="nav-list" role="list">
          <li class="nav-item"><a class="nav-trigger" href="<?= oxyDocsE($contactUrl) ?>">Contact</a></li>
          <li class="nav-item"><a class="nav-trigger" href="<?= oxyDocsE($siteUrl) ?>/about">About</a></li>
          <li class="nav-item"><a class="nav-trigger" href="<?= oxyDocsE($siteUrl) ?>/bugs">Bug Tracker</a></li>
        </ul>
      </nav>
      <div class="header-actions docs-header-actions">
        <span class="docs-version-badge" title="Current documentation version">Current · v<?= oxyDocsE($docsVersion) ?></span>
        <a class="btn btn-demo btn-sm docs-demo-btn" href="<?= oxyDocsE($contactUrl) ?>">Contact Us</a>
      </div>
    </div>
  </header>

  <div class="docs-shell docs-container">
    <div class="docs-scrim" data-docs-scrim></div>
    <aside class="docs-sidebar" id="docs-sidebar" aria-label="Documentation navigation">
      <div class="docs-search">
        <span class="material-symbols-outlined">search</span>
        <input type="search" id="docs-search-input" placeholder="Search documentation" autocomplete="off" aria-label="Search documentation">
        <kbd>/</kbd>
      </div>
      <div class="docs-search-results" id="docs-search-results" hidden aria-live="polite"></div>
      <nav class="docs-nav" id="docs-nav">
<?php foreach ($categories as $cat): ?>
        <div class="docs-nav-group" data-nav-group>
          <p class="docs-nav-title"><span class="material-symbols-outlined"><?= oxyDocsE($cat['icon'] ?? 'article') ?></span><?= oxyDocsE($cat['title']) ?></p>
          <ul role="list">
<?php foreach (($cat['topics'] ?? []) as $s): $t = $topics[$s] ?? null; if (!$t) continue; ?>
            <li data-nav-item data-title="<?= oxyDocsE($t['title']) ?>" data-text="<?= oxyDocsE(($t['summary'] ?? '') . ' ' . $t['title']) ?>"><a href="<?= oxyDocsE($base) ?>/<?= oxyDocsE($s) ?>"<?= $slug === $s ? ' class="is-active" aria-current="page"' : '' ?>><?= oxyDocsE($t['title']) ?></a></li>
<?php endforeach; ?>
          </ul>
        </div>
<?php endforeach; ?>
      </nav>
      <div class="docs-sidebar-foot">
        <a href="mailto:<?= oxyDocsE($enquiryEmail) ?>"><span class="material-symbols-outlined">mail</span><?= oxyDocsE($enquiryEmail) ?> · Enquiries</a>
        <a href="mailto:<?= oxyDocsE($enquiryEmail) ?>"><span class="material-symbols-outlined">support_agent</span><?= oxyDocsE($enquiryEmail) ?> · Support</a>
        <a href="tel:<?= oxyDocsE($contactPhoneE164) ?>"><span class="material-symbols-outlined">call</span><?= oxyDocsE($contactPhone) ?></a>
      </div>
    </aside>

    <main class="docs-main" id="docs-main">
<?php if ($notFound): ?>
      <div class="docs-notfound">
        <span class="material-symbols-outlined">search_off</span>
        <h1>Page not found</h1>
        <p>We couldn't find that documentation page. Try searching, or start from the <a href="<?= oxyDocsE($base) ?>/">documentation home</a>.</p>
        <a class="btn btn-primary btn-sm" href="<?= oxyDocsE($base) ?>/">Back to documentation</a>
      </div>
<?php elseif ($isHome): ?>
      <div class="docs-hero">
        <span class="docs-eyebrow"><span class="material-symbols-outlined">menu_book</span> OxyFit documentation</span>
        <h1>How can we help?</h1>
        <p>Step-by-step guides for setting up, running and growing your business on OxyFit. Choose a topic below or search the documentation.</p>
        <div class="docs-hero-search">
          <span class="material-symbols-outlined">search</span>
          <input type="search" id="docs-hero-search" placeholder="Search guides, settings and troubleshooting..." autocomplete="off" aria-label="Search documentation">
        </div>
      </div>
      <div class="docs-cards">
<?php foreach ($categories as $cat): ?>
        <section class="docs-cat-card">
          <div class="docs-cat-head"><span class="material-symbols-outlined"><?= oxyDocsE($cat['icon'] ?? 'article') ?></span><h2><?= oxyDocsE($cat['title']) ?></h2></div>
          <ul role="list">
<?php foreach (($cat['topics'] ?? []) as $s): $t = $topics[$s] ?? null; if (!$t) continue; ?>
            <li><a href="<?= oxyDocsE($base) ?>/<?= oxyDocsE($s) ?>"><strong><?= oxyDocsE($t['title']) ?></strong><small><?= oxyDocsE($t['summary']) ?></small></a></li>
<?php endforeach; ?>
          </ul>
        </section>
<?php endforeach; ?>
      </div>
      <section class="docs-version-history" id="version-history" aria-labelledby="version-history-title">
        <div class="docs-version-head">
          <div>
            <span class="docs-eyebrow"><span class="material-symbols-outlined">history</span> Release history</span>
            <h2 id="version-history-title">Documentation versions</h2>
            <p>Current documentation version: <strong>v<?= oxyDocsE($docsVersion) ?></strong><?php if (!empty($projectVersions)): ?> · Core v<?= oxyDocsE((string)($projectVersions['core'] ?? $docsVersion)) ?> · Public v<?= oxyDocsE((string)($projectVersions['public'] ?? $docsVersion)) ?> · Legal site v<?= oxyDocsE((string)($projectVersions['legalSite'] ?? $docsVersion)) ?> (policy set v<?= oxyDocsE((string)($projectVersions['legalPolicy'] ?? '2.1.0')) ?>)<?php endif; ?><?php if ($ecosystemRelease !== ''): ?> · Ecosystem release <strong><?= oxyDocsE($ecosystemRelease) ?></strong><?php endif; ?>. Only released versions with verified dates are listed. See the <a href="<?= oxyDocsE($base) ?>/release-compatibility">release compatibility matrix</a>.</p>
          </div>
          <form class="docs-version-picker" method="get" action="<?= oxyDocsE($base) ?>/">
            <label for="docs-version-select">Version</label>
            <select id="docs-version-select" name="version" onchange="this.form.submit()"<?= count($releaseVersions) <= 1 ? ' aria-describedby="docs-version-note"' : '' ?>>
<?php foreach ($releaseVersions as $rv): $rvVer = (string)($rv['version'] ?? ''); if ($rvVer === '') continue; ?>
              <option value="<?= oxyDocsE($rvVer) ?>"<?= $rvVer === $docsVersion ? ' selected' : '' ?>><?= oxyDocsE($rvVer) ?><?= !empty($rv['status']) ? ' — ' . oxyDocsE((string)$rv['status']) : '' ?></option>
<?php endforeach; ?>
            </select>
            <small id="docs-version-note"><?= count($releaseVersions) <= 1 ? 'Additional selectable versions appear here when published.' : 'Choose a published documentation version.' ?></small>
          </form>
        </div>
<?php if (empty($releaseVersions)): ?>
        <p class="docs-empty">No version history has been published yet.</p>
<?php else: ?>
        <div class="docs-table-wrap" role="region" aria-label="Version history" tabindex="0">
          <table class="docs-version-table">
            <thead>
              <tr>
                <th scope="col">Version</th>
                <th scope="col">Date</th>
                <th scope="col">Status</th>
                <th scope="col">Type</th>
                <th scope="col">Summary</th>
                <th scope="col">Features</th>
                <th scope="col">Improvements</th>
                <th scope="col">Fixes</th>
                <th scope="col">Security</th>
                <th scope="col">Breaking changes</th>
                <th scope="col">Migrations</th>
                <th scope="col">Compatibility</th>
              </tr>
            </thead>
            <tbody>
<?php foreach ($releaseVersions as $rv): if (!is_array($rv)) continue; $listCell = static function ($items): string { if (!is_array($items)) return oxyDocsE((string)$items); if (empty($items)) return '<span class="docs-muted">—</span>'; $out = '<ul>'; foreach ($items as $it) { $out .= '<li>' . oxyDocsE((string)$it) . '</li>'; } return $out . '</ul>'; }; ?>
              <tr>
                <th scope="row"><strong>v<?= oxyDocsE((string)($rv['version'] ?? '')) ?></strong></th>
                <td><?= oxyDocsE((string)($rv['date'] ?? 'Not dated')) ?></td>
                <td><span class="docs-status<?= strcasecmp((string)($rv['status'] ?? ''), 'current') === 0 ? ' is-current' : '' ?>"><?= oxyDocsE((string)($rv['status'] ?? '')) ?></span></td>
                <td><?= oxyDocsE((string)($rv['type'] ?? '')) ?></td>
                <td><?= oxyDocsE((string)($rv['summary'] ?? '')) ?></td>
                <td><?= $listCell($rv['features'] ?? []) ?></td>
                <td><?= $listCell($rv['improvements'] ?? []) ?></td>
                <td><?= $listCell($rv['fixes'] ?? []) ?></td>
                <td><?= $listCell($rv['security'] ?? []) ?></td>
                <td><?= $listCell($rv['breakingChanges'] ?? []) ?></td>
                <td><?= $listCell($rv['migrations'] ?? []) ?></td>
                <td><?= oxyDocsE((string)($rv['compatibility'] ?? '')) ?></td>
              </tr>
<?php endforeach; ?>
            </tbody>
          </table>
        </div>
<?php endif; ?>
      </section>
      <section class="docs-home-cta">
        <div>
          <h2>Need a hand?</h2>
          <p>Our team replies to sales, billing and technical questions within one business day.</p>
        </div>
        <div class="docs-home-cta-actions">
          <a class="btn btn-primary btn-sm" href="<?= oxyDocsE($contactUrl) ?>">Contact us</a>
          <a class="btn btn-demo btn-sm" href="<?= oxyDocsE($siteUrl) ?>/pricing#faq">Read the pricing FAQ</a>
        </div>
      </section>
<?php elseif ($topic): ?>
      <nav class="docs-breadcrumbs" aria-label="Breadcrumb">
        <a href="<?= oxyDocsE($base) ?>/">Docs</a><span class="material-symbols-outlined">chevron_right</span><span><?= oxyDocsE($topic['categoryTitle'] ?? 'Guide') ?></span><span class="material-symbols-outlined">chevron_right</span><span aria-current="page"><?= oxyDocsE($topic['title']) ?></span>
      </nav>
      <article class="docs-article">
        <header class="docs-article-head">
          <span class="docs-eyebrow"><span class="material-symbols-outlined"><?= oxyDocsE($topic['icon'] ?? 'article') ?></span> <?= oxyDocsE($topic['categoryTitle'] ?? 'Guide') ?></span>
          <h1><?= oxyDocsE($topic['title']) ?></h1>
          <p><?= oxyDocsE($topic['summary'] ?? '') ?></p>
        </header>
        <div class="docs-article-layout<?= $docsToc ? ' has-toc' : '' ?>">
          <div class="docs-prose">
            <?= $articleHtml ?>
          </div>
<?php if ($docsToc): ?>
          <aside class="docs-toc" aria-label="On this page">
            <p class="docs-toc-title">On this page</p>
            <ul role="list">
<?php foreach ($docsToc as $tocItem): ?>
              <li class="docs-toc-level-<?= (int)$tocItem['level'] ?>"><a href="#<?= oxyDocsE($tocItem['id']) ?>"><?= oxyDocsE($tocItem['label']) ?></a></li>
<?php endforeach; ?>
            </ul>
          </aside>
<?php endif; ?>
        </div>
        <nav class="docs-pager" aria-label="Previous and next guides">
<?php if ($prevSlug && isset($topics[$prevSlug])): ?>
          <a class="docs-pager-link" href="<?= oxyDocsE($base) ?>/<?= oxyDocsE($prevSlug) ?>"><small><span class="material-symbols-outlined">arrow_back</span> Previous</small><strong><?= oxyDocsE($topics[$prevSlug]['title']) ?></strong></a>
<?php else: ?><span></span><?php endif; ?>
<?php if ($nextSlug && isset($topics[$nextSlug])): ?>
          <a class="docs-pager-link docs-pager-next" href="<?= oxyDocsE($base) ?>/<?= oxyDocsE($nextSlug) ?>"><small>Next <span class="material-symbols-outlined">arrow_forward</span></small><strong><?= oxyDocsE($topics[$nextSlug]['title']) ?></strong></a>
<?php endif; ?>
        </nav>
      </article>
<?php endif; ?>
    </main>
  </div>

  <footer class="site-footer">
    <div class="container footer-grid">
      <div class="footer-brand">
        <img src="<?= oxyDocsE($logoUrl) ?>" alt="<?= oxyDocsE($appTitle) ?>" class="footer-logo">
        <p>Membership management software for gyms, studios and sports academies.</p>
        <a href="mailto:<?= oxyDocsE($enquiryEmail) ?>" class="footer-contact"><span class="material-symbols-outlined">mail</span><?= oxyDocsE($enquiryEmail) ?></a>
        <a href="tel:<?= oxyDocsE($contactPhoneE164) ?>" class="footer-contact"><span class="material-symbols-outlined">call</span><?= oxyDocsE($contactPhone) ?></a>
      </div>
      <div class="footer-col">
        <h4>Product</h4>
        <ul role="list">
          <li><a href="<?= oxyDocsE($siteUrl) ?>/">Home</a></li>
          <li><a href="<?= oxyDocsE($siteUrl) ?>/product">Product overview</a></li>
          <li><a href="<?= oxyDocsE($siteUrl) ?>/features">Features</a></li>
          <li><a href="<?= oxyDocsE($siteUrl) ?>/services">Services</a></li>
          <li><a href="<?= oxyDocsE($siteUrl) ?>/pricing">Pricing</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Explore</h4>
        <ul role="list">
          <li><a href="<?= oxyDocsE($siteUrl) ?>/about">About</a></li>
          <li><a href="<?= oxyDocsE($siteUrl) ?>/faq">FAQ</a></li>
          <li><a href="<?= oxyDocsE($contactUrl) ?>">Contact</a></li>
          <li><a href="<?= oxyDocsE($siteUrl) ?>/bugs">Bug Tracker</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Resources</h4>
        <ul role="list">
          <li><a href="<?= oxyDocsE($base) ?>/">Documentation</a></li>
          <li><a href="<?= oxyDocsE($base) ?>/#version-history">Version history</a></li>
          <li><a href="<?= oxyDocsE($base) ?>/release-compatibility">Compatibility matrix</a></li>
          <li><a href="<?= oxyDocsE($siteUrl) ?>/branding">Brand kit</a></li>
          <li><a href="<?= oxyDocsE($siteUrl) ?>/pricing#calculator">Branch calculator</a></li>
          <li><a href="<?= oxyDocsE($siteUrl) ?>/pricing#faq">Pricing FAQ</a></li>
          <li><a href="<?= oxyDocsE($domain['demoUrl']) ?>" target="_blank" rel="noopener">Live Demo</a></li>
        </ul>
      </div>
    </div>
    <div class="container footer-bottom">
      <div class="footer-legal">
        <p>© 2026 CONZEX. All rights reserved. Use of this site signifies your acceptance of CONZEX's terms and privacy practices. CONZEX is a brand of CONZEX GLOBAL PRIVATE LIMITED. All other trademarks remain the property of their respective owners.</p>
        <p class="footer-cin">CIN: U62090PN2024PTC233073</p>
      </div>
      <nav class="footer-legal-links" aria-label="Legal">
        <a href="<?= oxyDocsE(rtrim((string)($domain['legalUrl'] ?? 'https://legal.oxyfit.org'), '/')) ?>/terms">Terms</a>
        <a href="<?= oxyDocsE(rtrim((string)($domain['legalUrl'] ?? 'https://legal.oxyfit.org'), '/')) ?>/privacy">Privacy</a>
        <a href="<?= oxyDocsE(rtrim((string)($domain['legalUrl'] ?? 'https://legal.oxyfit.org'), '/')) ?>/cookies">Cookies</a>
      </nav>
    </div>
  </footer>

  <script type="application/json" id="docs-index"><?= json_encode($searchIndex, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
  <script src="<?= oxyDocsE($base) ?>/assets/docs.js" defer></script>
</body>
</html>
