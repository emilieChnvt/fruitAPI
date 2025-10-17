<?php

namespace App\Service;

use Stripe\Checkout\Session;
use Stripe\Stripe;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class StripeService
{
    private string $stripeSecretKey;
    private UrlGeneratorInterface $urlGenerator;

    public function __construct(string $stripeSecretKey, UrlGeneratorInterface $urlGenerator)
    {
        $this->stripeSecretKey = $stripeSecretKey;
        $this->urlGenerator = $urlGenerator;
    }

    public function createCheckoutSession(array $items, string $successRoute, string $cancelRoute): Session
    {
        Stripe::setApiKey($this->stripeSecretKey);

        return Session::create([
            'payment_method_types' => ['card'],
            'line_items' => $items,
            'mode' => 'payment',
            'success_url' => $this->urlGenerator->generate($successRoute, [], UrlGeneratorInterface::ABSOLUTE_URL),
            'cancel_url' => $this->urlGenerator->generate($cancelRoute, [], UrlGeneratorInterface::ABSOLUTE_URL),
        ]);
    }
}
