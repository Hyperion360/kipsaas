<?php // src/StripeClient.php
declare(strict_types=1);

namespace KipSaaS;

/** The only place that speaks Stripe's HTTP API. tenantId travels as client_reference_id AND subscription metadata so every later webhook can find its tenant. */
final class StripeClient
{
    public function __construct(private StripeHttp $http, private array $config) {}

    public function checkoutSession(array $tenant, string $priceId): string
    {
        $base = rtrim((string) $this->config['control_base_url'], '/');
        $params = [
            'mode' => 'subscription',
            'success_url' => $base . '/billing/return',
            'cancel_url' => $base . '/start',
            'customer_email' => (string) $tenant['owner_email'],
            'client_reference_id' => (string) $tenant['id'],
            'line_items[0][price]' => $priceId,
            'line_items[0][quantity]' => 1,
            'subscription_data[metadata][tenant_id]' => (string) $tenant['id'],
        ];
        // Opt-in: Stripe shows its promotion-code box on checkout, so the
        // operator can hand out dashboard coupons (e.g. a single-use code at
        // a matched or discounted rate) without a second price catalog.
        // Strict boolean: a truthy string like 'false' must not enable it.
        if (($this->config['stripe_allow_promotion_codes'] ?? null) === true) {
            $params['allow_promotion_codes'] = 'true';
        }
        $session = $this->http->post('/v1/checkout/sessions', $params);
        return (string) $session['url'];
    }

    public function portalSession(string $customerId): string
    {
        $base = rtrim((string) $this->config['control_base_url'], '/');
        $session = $this->http->post('/v1/billing_portal/sessions', [
            'customer' => $customerId,
            'return_url' => $base . '/start',
        ]);
        return (string) $session['url'];
    }
}
