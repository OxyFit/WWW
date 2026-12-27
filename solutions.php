<?php
// Services is the canonical business-types page; keep the historical Solutions URL working.
$base = rtrim(str_replace('\\', '/', dirname((string)($_SERVER['SCRIPT_NAME'] ?? '/'))), '/');
$query = (string)($_SERVER['QUERY_STRING'] ?? '');
$target = ($base === '' ? '' : $base) . '/services';
if ($query !== '') $target .= '?' . $query;
header('Location: ' . $target, true, 301);
exit;
