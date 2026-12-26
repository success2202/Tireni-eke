<?php

return [

    /*
    | Requests allowed per visitor (IP address). Images, CSS and JS are served
    | by the web server and do not count.
    */
    'rate_limits' => [
        'global_per_minute' => (int) env('RATE_LIMIT_GLOBAL', 60),
        'forms_per_minute' => (int) env('RATE_LIMIT_FORMS', 10),
        'contact_per_hour' => (int) env('RATE_LIMIT_CONTACT_HOURLY', 20),
    ],

    /*
    | Leave empty unless the site is behind a proxy. Set to "cloudflare" when the
    | domain is proxied by Cloudflare, or to a comma-separated list of IPs/ranges.
    | Without it, all visitors behind the proxy would share one rate limit.
    */
    'trusted_proxies' => env('TRUSTED_PROXIES'),

    // https://www.cloudflare.com/ips/
    'cloudflare_ips' => [
        '173.245.48.0/20', '103.21.244.0/22', '103.22.200.0/22', '103.31.4.0/22',
        '141.101.64.0/18', '108.162.192.0/18', '190.93.240.0/20', '188.114.96.0/20',
        '197.234.240.0/22', '198.41.128.0/17', '162.158.0.0/15', '104.16.0.0/13',
        '104.24.0.0/14', '172.64.0.0/13', '131.0.72.0/22',
        '2400:cb00::/32', '2606:4700::/32', '2803:f800::/32', '2405:b500::/32',
        '2405:8100::/32', '2a06:98c0::/29', '2c0f:f248::/32',
    ],

];
