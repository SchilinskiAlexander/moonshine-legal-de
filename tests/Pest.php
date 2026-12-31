<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use SchilinskiAlexander\MoonShineLegalDe\Tests\TestCase;
use SchilinskiAlexander\MoonShineShop\Support\RegistrationGuard;

pest()->extend(TestCase::class)->use(RefreshDatabase::class)->in('Feature', 'Unit');

/**
 * Felder des Bot-Schutzes der Kasse, wie sie ein Browser nach zehn Sekunden Bedienung abschickt.
 *
 * @return array<string, string>
 */
function guardFields(): array
{
    $timestamp = Crypt::encryptString((string) (now()->getTimestamp() - 10));

    return [
        RegistrationGuard::TIMESTAMP_FIELD => $timestamp,
        RegistrationGuard::JS_FIELD => RegistrationGuard::jsToken($timestamp),
    ];
}
