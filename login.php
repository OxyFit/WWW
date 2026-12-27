<?php
require __DIR__ . '/_layout.php';
// Legacy public /login route: send visitors to the hosted OxyFit demo sign-in page.
header('Cache-Control: no-store, max-age=0');
header('Location: ' . OXY_DEMO_URL, true, 302);
exit;
