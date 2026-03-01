<?php

// AlchemizeDev dynamic routing
// Map DDEV hostnames to 'default' site directory
// Matches: alch-cosmic-rhythm-collective-* (workspaces and ticket branches)
$alch_host = $_SERVER['HTTP_HOST'] ?? '';
if (preg_match('/^alch-cosmic-rhythm-collective-[a-z0-9-]+\.ddev\.site$/', $alch_host)) {
  $sites[$alch_host] = 'default';
}
