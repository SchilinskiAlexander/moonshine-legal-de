<?php

declare(strict_types=1);

namespace SchilinskiAlexander\MoonShineLegalDe;

use SchilinskiAlexander\MoonShineLegalDe\Enums\LegalTextType;
use SchilinskiAlexander\MoonShineShop\Cart\CartLine;
use SchilinskiAlexander\MoonShineShop\Cart\CartSummary;
use SchilinskiAlexander\MoonShineShop\Checkout\Consent;
use SchilinskiAlexander\MoonShineShop\Contracts\CheckoutConsentProvider;

/**
 * Einwilligungen im Checkout für deutsche Shops:
 *
 * - AGB akzeptieren, Widerrufsbelehrung zur Kenntnis nehmen (mit Links)
 * - Verzicht auf das Widerrufsrecht bei digitalen Inhalten (§ 356 Abs. 5 BGB),
 *   nur wenn der Warenkorb digitale Produkte enthält
 */
final class LegalCheckoutConsentProvider implements CheckoutConsentProvider
{
    public function consentsFor(CartSummary $summary): array
    {
        $consents = [];

        if (config('moonshine-legal-de.checkout.terms', true)) {
            $consents[] = new Consent('terms', str_replace(
                [':terms', ':withdrawal'],
                [$this->link(LegalTextType::Terms), $this->link(LegalTextType::Withdrawal)],
                e((string) __('moonshine-legal-de::legal.consent.terms')),
            ));
        }

        if (config('moonshine-legal-de.checkout.digital_waiver', true) && $this->hasDigitalProducts($summary)) {
            $consents[] = new Consent('digital_waiver', e((string) __('moonshine-legal-de::legal.consent.digital_waiver')));
        }

        return $consents;
    }

    private function hasDigitalProducts(CartSummary $summary): bool
    {
        foreach ($summary->lines as $line) {
            if ($this->isDigital($line)) {
                return true;
            }
        }

        return false;
    }

    private function isDigital(CartLine $line): bool
    {
        if ($line->product->is_virtual || $line->product->is_downloadable) {
            return true;
        }

        foreach ($line->children as $child) {
            if ($this->isDigital($child)) {
                return true;
            }
        }

        return false;
    }

    private function link(LegalTextType $type): string
    {
        return '<a href="'.e(route($type->routeName())).'" target="_blank" rel="noopener">'.e($type->toString()).'</a>';
    }
}
