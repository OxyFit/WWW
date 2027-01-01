<?php
/**
 * OxyFit product alert reporter (identical copy in WWW, Docs and Legal).
 *
 * Sends signed heartbeats and error reports to OxyFit Core (POST /api/alerts/ingest). Configure with
 * environment variables, or an untracked alert_config.php next to this file returning the same keys:
 *   OXYFIT_ALERT_ENDPOINT     https://oxyfit.app/api/alerts/ingest
 *   OXYFIT_ALERT_PRODUCT      www | docs | legal
 *   OXYFIT_ALERT_ENVIRONMENT  production | staging | qa | demo | development
 *   OXYFIT_ALERT_SECRET       signing secret issued in ROOT > Notifications & Alerts > Products
 * When not configured the reporter does nothing. It never throws and never blocks a page for long.
 */

if (!function_exists('oxyfitAlertClientConfig')) {
    function oxyfitAlertClientConfig(?string $product = null): ?array
    {
        static $file = null;
        if ($file === null) {
            $path = __DIR__ . '/alert_config.php';
            $file = is_file($path) ? (array)(include $path) : [];
        }
        $get = static function (string $key) use ($file): string {
            $v = getenv($key);
            if ($v !== false && trim((string)$v) !== '') return trim((string)$v);
            return trim((string)($file[$key] ?? ''));
        };
        $cfg = [
            'endpoint' => $get('OXYFIT_ALERT_ENDPOINT'),
            'product' => strtolower($get('OXYFIT_ALERT_PRODUCT') ?: (string)$product),
            'environment' => strtolower($get('OXYFIT_ALERT_ENVIRONMENT') ?: 'production'),
            'secret' => $get('OXYFIT_ALERT_SECRET'),
        ];
        if (!preg_match('#^https?://#i', $cfg['endpoint']) || !preg_match('/^[a-z0-9_-]{2,40}$/', $cfg['product']) || strlen($cfg['secret']) < 32) return null;
        if (!in_array($cfg['environment'], ['production', 'staging', 'qa', 'demo', 'development'], true)) return null;
        if (stripos($cfg['endpoint'], 'http://') === 0 && !preg_match('#^http://(127\.0\.0\.1|localhost)(:\d+)?/#i', $cfg['endpoint'])) return null;
        return $cfg;
    }

    /** Local flood guard: at most $max reports per minute per product from this host. */
    function oxyfitAlertClientAllow(string $product, int $max = 30): bool
    {
        $file = sys_get_temp_dir() . '/oxyfit_alert_client_' . preg_replace('/[^a-z0-9_-]/', '', $product) . '.rate';
        $fh = @fopen($file, 'c+');
        if (!$fh) return true;
        $ok = true;
        if (flock($fh, LOCK_EX)) {
            $raw = stream_get_contents($fh);
            [$win, $count] = array_map('intval', explode(':', $raw ?: '0:0') + [0, 0]);
            $now = (int)floor(time() / 60);
            if ($win !== $now) { $win = $now; $count = 0; }
            $ok = $count < $max;
            if ($ok) $count++;
            ftruncate($fh, 0);
            rewind($fh);
            fwrite($fh, $win . ':' . $count);
            flock($fh, LOCK_UN);
        }
        fclose($fh);
        return $ok;
    }

    /** Sign and send one payload. Returns ['code' => int, 'body' => array|null]; never throws. */
    function oxyfitAlertClientSend(array $payload, ?string $product = null, int $timeout = 4): array
    {
        try {
            $cfg = oxyfitAlertClientConfig($product);
            if (!$cfg) return ['code' => 0, 'body' => ['error' => 'Alert reporting is not configured.']];
            if (($payload['type'] ?? '') !== 'heartbeat' && !oxyfitAlertClientAllow($cfg['product'])) return ['code' => 0, 'body' => ['error' => 'Local rate limit reached.']];
            $body = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
            if ($body === false || strlen($body) > 60000) return ['code' => 0, 'body' => ['error' => 'Payload too large.']];
            $ts = (string)time();
            $nonce = bin2hex(random_bytes(16));
            $sig = hash_hmac('sha256', $ts . "\n" . $nonce . "\n" . $cfg['product'] . "\n" . $cfg['environment'] . "\n" . hash('sha256', $body), $cfg['secret']);
            $headers = ['Content-Type: application/json', 'X-OxyFit-Product: ' . $cfg['product'], 'X-OxyFit-Environment: ' . $cfg['environment'], 'X-OxyFit-Timestamp: ' . $ts, 'X-OxyFit-Nonce: ' . $nonce, 'X-OxyFit-Signature: ' . $sig];
            if (function_exists('curl_init')) {
                $ch = curl_init($cfg['endpoint']);
                curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => $body, CURLOPT_HTTPHEADER => $headers, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => $timeout, CURLOPT_CONNECTTIMEOUT => min(3, $timeout), CURLOPT_FOLLOWLOCATION => false]);
                $raw = curl_exec($ch);
                $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
            } else {
                $ctx = stream_context_create(['http' => ['method' => 'POST', 'header' => implode("\r\n", $headers), 'content' => $body, 'timeout' => $timeout, 'ignore_errors' => true, 'follow_location' => 0]]);
                $raw = @file_get_contents($cfg['endpoint'], false, $ctx);
                $code = preg_match('#^HTTP/\S+\s+(\d{3})#', (string)($http_response_header[0] ?? ''), $m) ? (int)$m[1] : 0;
            }
            return ['code' => $code, 'body' => is_string($raw) ? json_decode($raw, true) : null];
        } catch (Throwable $e) {
            return ['code' => 0, 'body' => ['error' => 'Send failed.']];
        }
    }

    function oxyfitAlertClientRoute(): string
    {
        $path = (string)(parse_url((string)($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/');
        $path = preg_replace('#/(\d+|[0-9a-f-]{16,})(?=/|$)#i', '/:id', $path) ?? $path;
        return substr($path, 0, 160);
    }

    /** Report fatal errors, uncaught exceptions and 5xx responses for the current request. */
    function oxyfitAlertClientInstall(string $product): void
    {
        if (!empty($GLOBALS['OXYFIT_ALERT_CLIENT_INSTALLED']) || !oxyfitAlertClientConfig($product)) return;
        $GLOBALS['OXYFIT_ALERT_CLIENT_INSTALLED'] = true;
        $previous = set_exception_handler(null);
        set_exception_handler(static function (Throwable $e) use ($product, $previous) {
            $GLOBALS['OXYFIT_ALERT_CLIENT_SENT'] = true;
            $where = basename($e->getFile()) . ':' . $e->getLine();
            oxyfitAlertClientSend(['type' => 'event', 'severity' => 'high', 'category' => 'application', 'module' => 'php', 'component' => oxyfitAlertClientRoute(),
                'title' => 'Unhandled ' . get_class($e) . ' on ' . oxyfitAlertClientRoute(), 'description' => substr($e->getMessage(), 0, 400), 'errorRef' => get_class($e) . '@' . $where, 'fingerprintKey' => 'exception:' . $where], $product, 3);
            if ($previous) { $previous($e); return; }
            if (!headers_sent()) http_response_code(500);
            error_log('[OxyFit ' . $product . '] ' . get_class($e) . ' at ' . $where);
        });
        register_shutdown_function(static function () use ($product) {
            if (!empty($GLOBALS['OXYFIT_ALERT_CLIENT_SENT'])) return;
            $err = error_get_last();
            $code = (int)http_response_code();
            $fatal = $err && in_array($err['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR], true);
            if (!$fatal && ($code < 500 || $code === 503)) return;
            if (function_exists('fastcgi_finish_request')) @fastcgi_finish_request();
            if ($fatal) {
                $where = basename((string)$err['file']) . ':' . $err['line'];
                oxyfitAlertClientSend(['type' => 'event', 'severity' => 'critical', 'category' => 'application', 'module' => 'php', 'component' => oxyfitAlertClientRoute(),
                    'title' => 'Fatal PHP error on ' . oxyfitAlertClientRoute(), 'description' => substr((string)$err['message'], 0, 400), 'errorRef' => $where, 'fingerprintKey' => 'fatal:' . $where], $product, 3);
                return;
            }
            oxyfitAlertClientSend(['type' => 'event', 'severity' => 'medium', 'category' => 'application', 'module' => 'http', 'component' => oxyfitAlertClientRoute(),
                'title' => "HTTP {$code} on " . oxyfitAlertClientRoute(), 'fingerprintKey' => "http{$code}:" . oxyfitAlertClientRoute()], $product, 3);
        });
    }
}
