<?php
declare(strict_types=1);

return [
    'bridge_url' => env('BKASH_BRIDGE_URL'),
    'bridge_token' => env('BKASH_BRIDGE_TOKEN'),
    'timeout_seconds' => (int) env('BKASH_BRIDGE_TIMEOUT', 30),
];
