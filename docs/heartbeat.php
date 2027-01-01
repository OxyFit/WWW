<?php
/**
 * OxyFit product heartbeat (identical copy in WWW, Docs and Legal). Command line only.
 *
 *   php heartbeat.php <www|docs|legal>        run self-checks and report to OxyFit Core
 *
 * Schedule every 5 minutes from cron. Optional OXYFIT_ALERT_SELF_URL (https) is fetched to measure
 * response time. Exit code: 0 reported, 1 reporting failed, 2 not configured.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/_alert_client.php';

$product = strtolower((string)($argv[1] ?? (getenv('OXYFIT_ALERT_PRODUCT') ?: '')));
if (!oxyfitAlertClientConfig($product)) {
    fwrite(STDERR, "Alert reporting is not configured. Set OXYFIT_ALERT_ENDPOINT, OXYFIT_ALERT_PRODUCT, OXYFIT_ALERT_ENVIRONMENT and OXYFIT_ALERT_SECRET (or alert_config.php).\n");
    exit(2);
}

$checks = [];
$status = 'ok';
$entry = is_file(__DIR__ . '/index.php') && is_readable(__DIR__ . '/index.php');
$checks['entry'] = $entry ? 'ok' : 'missing';
if (!$entry) $status = 'down';
foreach (['content', 'assets'] as $dir) {
    if (file_exists(__DIR__ . '/' . $dir)) {
        $ok = is_dir(__DIR__ . '/' . $dir) && is_readable(__DIR__ . '/' . $dir);
        $checks[$dir] = $ok ? 'ok' : 'unreadable';
        if (!$ok) $status = 'down';
    }
}
$free = @disk_free_space(__DIR__);
$total = @disk_total_space(__DIR__);
if ($free !== false && $total) {
    $used = (int)round(100 - ($free / $total * 100));
    $checks['diskUsedPercent'] = $used;
    if ($used >= 95) $status = $status === 'down' ? 'down' : 'degraded';
}
$responseMs = null;
$self = trim((string)(getenv('OXYFIT_ALERT_SELF_URL') ?: ''));
if ($self !== '' && preg_match('#^https://#i', $self) && function_exists('curl_init')) {
    $t = microtime(true);
    $ch = curl_init($self);
    curl_setopt_array($ch, [CURLOPT_NOBODY => false, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10, CURLOPT_FOLLOWLOCATION => true, CURLOPT_MAXREDIRS => 3]);
    curl_exec($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    $responseMs = (int)round((microtime(true) - $t) * 1000);
    $checks['selfHttp'] = $code;
    if ($code === 0 || $code >= 500) $status = 'down';
    elseif ($code >= 400 || $responseMs > 5000) $status = $status === 'down' ? 'down' : 'degraded';
}

$res = oxyfitAlertClientSend(['type' => 'heartbeat', 'status' => $status, 'responseMs' => $responseMs, 'checks' => $checks], $product, 10);
$ok = $res['code'] >= 200 && $res['code'] < 300;
fwrite($ok ? STDOUT : STDERR, sprintf("[%s] heartbeat %s (%s): HTTP %d %s\n", date('c'), $product, $status, $res['code'], $ok ? 'accepted' : (string)($res['body']['error'] ?? 'failed')));
exit($ok ? 0 : 1);
