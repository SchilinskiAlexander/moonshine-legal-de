<?php

declare(strict_types=1);

namespace SchilinskiAlexander\MoonShineLegalDe\Enums;

/**
 * Feste Rechtstexte eines deutschen Online-Shops.
 */
enum LegalTextType: string
{
    case Imprint = 'imprint';
    case Privacy = 'privacy';
    case Terms = 'terms';
    case Withdrawal = 'withdrawal';
    case Shipping = 'shipping';

    public function toString(): string
    {
        return (string) __('moonshine-legal-de::legal.types.'.$this->value);
    }

    /**
     * Pfad aus der Konfiguration (Standard: deutsche Slugs).
     */
    public function path(): string
    {
        return trim((string) config('moonshine-legal-de.routes.'.$this->value, $this->value), '/');
    }

    public function routeName(): string
    {
        return 'legal.'.$this->value;
    }
}
