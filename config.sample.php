<?php // config.sample.php  ->  copy to config.php (gitignored) and fill in
return [
    'env' => getenv('KIP_ENV') ?: 'prod',
    'registry_dsn' => getenv('SAAS_REGISTRY_DSN') ?: 'sqlite:' . __DIR__ . '/data/registry.sqlite',
    'tenants_root' => getenv('SAAS_TENANTS_ROOT') ?: __DIR__ . '/tenants',
    'code_source' => getenv('SAAS_CODE_SOURCE') ?: '/srv/saas/app', // a FULL app checkout (vendored); in dev set SAAS_CODE_SOURCE to your app checkout
    'base_domain' => getenv('SAAS_BASE_DOMAIN') ?: 'saas.example.test', // tenant host = {slug}.{base_domain}
    'control_base_url' => getenv('SAAS_CONTROL_URL') ?: 'https://control.saas.example.test',
    'token_secret' => getenv('SAAS_TOKEN_SECRET') ?: '', // REQUIRED in prod; the front controller refuses to boot without it
    'lang' => 'en', // lang_dir/<code>.php carries every control-page string; drop in your own pack
    'lang_dir' => __DIR__ . '/lang', // your lang pack directory (package mode: the lifted copy at <app>/lang; template mode: the same directory)
    'view_dir' => __DIR__ . '/views', // the control pages' templates; EVERY template resolves override-first here (layout or any single page) and falls back to the package's own views, so one overridden page needs no lifted copy
    'brand_name' => 'KipSaaS', // shown in the control pages' header and title
    'brand_url' => '/start', // where the brand links
    'mail' => ['transport' => 'log', 'log_path' => __DIR__ . '/data/mail.log', 'from' => 'noreply@saas.example.test'],
    'tenant_smtp' => null, // copied into every tenant config: ['host' => '', 'port' => 587, 'username' => '', 'password' => '', 'from' => '']
    'tenant_trusted_proxy' => false, // true only when a TLS-terminating front (CDN, load balancer) sits in front of the web server AND origin access is restricted to it; stamped into every tenant config
    'tenant_app' => null, // REQUIRED before provisioning: your KipSaaS\TenantAppInterface implementation; the bundled demo ships one, e.g. new \KipSaaS\Demo\DemoApp()
    'plans' => [
        'standard' => ['price_id' => 'price_REPLACE_ME', 'label' => 'Standard', 'amount_month' => 900, 'storage_gb' => 2, 'powered_by' => true, 'note_cap' => 10, 'custom_domains' => false],
        'pro' => ['price_id' => 'price_REPLACE_ME', 'label' => 'Pro', 'amount_month' => 1900, 'storage_gb' => 10, 'powered_by' => false, 'note_cap' => 100, 'custom_domains' => true],
    ],
    'grace_days' => 7,     // past_due keeps serving this long
    'retention_days' => 30, // cancelled tenants are purged this long after suspension
    'nginx' => ['map_file' => '/etc/nginx/saas-tenants.map', 'empty_root' => '/srv/saas/empty/public',
                'control_public_root' => '/srv/saas/control/public', 'control_host' => 'control.saas.example.test',
                'reload' => false],
    'stripe_secret' => getenv('SAAS_STRIPE_SECRET') ?: '',
    'stripe_webhook_secret' => getenv('SAAS_STRIPE_WEBHOOK_SECRET') ?: '',
    // true adds allow_promotion_codes to checkout sessions: Stripe shows its
    // promotion-code box so a customer can redeem a coupon created in the
    // Stripe dashboard (e.g. a single-use code at a matched or discounted
    // rate). A coupon with duration=forever keeps the discount on renewal.
    // Strict boolean (true only). While it is on, ANY active promotion code
    // in the Stripe account that is not customer-restricted or product-
    // scoped (coupon applies_to) is redeemable at this checkout, not just
    // the codes you meant to hand out: make every code single-use,
    // customer-bound, or limited with applies_to.
    'stripe_allow_promotion_codes' => false,
    // Automated custom domains (Cloudflare for SaaS). Present = domain:add
    // registers a custom hostname and domain:verify waits for Cloudflare's
    // active certificate (the customer adds one CNAME at their own DNS);
    // null = manual mode, the operator confirms DNS by hand. api_token:
    // zone-scoped, Custom Hostnames Edit only, chmod 600 with the rest.
    'cloudflare' => null, // ['api_token' => '', 'zone_id' => '']
    'status_file' => __DIR__ . '/data/status.json', // the public aggregate bin/status-probe rewrites (cron it every 5 minutes); the operator's per-host log lands beside it as <status_file>.jsonl, and status_probe_url overrides the probed URL template (default https://{host}/healthz, for local testing only)
];
