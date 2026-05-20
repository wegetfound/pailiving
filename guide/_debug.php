<?php
// Temporary diagnostics — delete after use
$keys = ['REQUEST_URI','REDIRECT_URL','PHP_SELF','SCRIPT_NAME','SCRIPT_FILENAME',
         'SITE_LANG','REDIRECT_SITE_LANG','HTTP_HOST'];
header('Content-Type: text/plain');
foreach ($keys as $k) {
    echo $k . ' = ' . ($_SERVER[$k] ?? '(not set)') . "\n";
}
