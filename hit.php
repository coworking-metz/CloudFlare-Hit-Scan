<?php
// Endpoint /hit déprécié (Cloudflare Hit & Scan) : plus aucun service ne doit l'appeler.
include 'lib/main.inc.php';

noCacheHeaders();
cors();

http_response_code(410);
header('Content-Type: text/plain; charset=utf-8');
echo "410 Gone: /hit est déprécié.\n";
