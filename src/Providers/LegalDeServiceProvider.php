<?php

declare(strict_types=1);

namespace SchilinskiAlexander\MoonShineLegalDe\Providers;

use Illuminate\Support\ServiceProvider;
use MoonShine\Contracts\Core\DependencyInjection\CoreContract;
use MoonShine\Laravel\DependencyInjection\MoonShineConfigurator;
use SchilinskiAlexander\MoonShineLegalDe\LegalCheckoutConsentProvider;
use SchilinskiAlexander\MoonShineLegalDe\LegalMailAttachments;
use SchilinskiAlexander\MoonShineLegalDe\MoonShine\LegalTextResource;
use SchilinskiAlexander\MoonShineShop\Contracts\CheckoutConsentProvider;
use SchilinskiAlexander\MoonShineShop\Contracts\MailAttachmentProvider;

final class LegalDeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../../config/moonshine-legal-de.php', 'moonshine-legal-de');

        // Anbindung an den Shop nur, wenn er installiert ist. Ohne Shop bleiben die Rechtstexte
        // (Seiten, Admin, Footer-Links) nutzbar, z. B. für eine reine Unternehmensseite.
        if (self::shopInstalled()) {
            // Ersetzt das einfache AGB-Häkchen des Shops.
            $this->app->bind(CheckoutConsentProvider::class, LegalCheckoutConsentProvider::class);

            // AGB und Widerrufsbelehrung als PDF an die Bestellbestätigung.
            $this->app->tag([LegalMailAttachments::class], MailAttachmentProvider::TAG);
        }
    }

    /**
     * @param  CoreContract<MoonShineConfigurator>  $core
     */
    public function boot(CoreContract $core): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../../database/migrations');
        $this->loadTranslationsFrom(__DIR__.'/../../lang', 'moonshine-legal-de');
        $this->loadViewsFrom(__DIR__.'/../../resources/views', 'moonshine-legal-de');
        $this->loadRoutesFrom(__DIR__.'/../../routes/web.php');

        // Die Rechtstexte stehen im Admin in der Gruppe „Shop-Einstellungen“ des Shops. Ohne Shop fehlt
        // dessen Übersetzung, dann heißt die Gruppe schlicht „Einstellungen“.
        if (! self::shopInstalled()) {
            $translator = $this->app->make('translator');

            foreach (['de' => 'Einstellungen', 'en' => 'Settings', 'ru' => 'Настройки'] as $locale => $label) {
                $translator->addLines(['admin.menu.settings' => $label], $locale, 'moonshine-shop');
            }
        }

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../../config/moonshine-legal-de.php' => config_path('moonshine-legal-de.php'),
            ], 'moonshine-legal-de-config');

            $this->publishes([
                __DIR__.'/../../lang' => $this->app->langPath('vendor/moonshine-legal-de'),
            ], 'moonshine-legal-de-lang');

            $this->publishes([
                __DIR__.'/../../resources/views' => resource_path('views/vendor/moonshine-legal-de'),
            ], 'moonshine-legal-de-views');
        }

        $core->resources([
            LegalTextResource::class,
        ]);
    }

    public static function shopInstalled(): bool
    {
        return interface_exists(CheckoutConsentProvider::class);
    }
}
