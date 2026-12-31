# moonshine-legal-de

[English](README.md) | **Deutsch** | [Русский](README.ru.md)

Rechtliches für deutsche Websites und Online-Shops in MoonShine v5 (Laravel 13).
Mit dem MoonShine-Shop (`schilinskialexander/moonshine-shop`) zusätzlich Checkout-Einwilligungen und
Rechtstexte an der Bestellbestätigung.
Ohne Shop bleiben Rechtstexte, Admin und Footer-Links nutzbar, z. B. für eine Unternehmensseite.

![moonshine-legal-de: Bildschirmfoto 1](https://raw.githubusercontent.com/SchilinskiAlexander/moonshine-legal-de/main/docs/images/legal-de.png)

## Funktionen

- **Rechtstexte** Impressum, Datenschutzerklärung, AGB, Widerrufsbelehrung, Versandarten:
  - Pflege im Admin unter **Shop-Einstellungen → Rechtstexte** (ohne Shop: **Einstellungen → Rechtstexte**) (Markdown, HTML erlaubt, mehrsprachig)
  - Seiten unter festen Pfaden (`/impressum`, `/datenschutzerklaerung`, `/agb`,
    `/widerrufsbelehrung`, `/versandarten`), einstellbar in `routes`
  - Ausgabe als HTML oder reiner Text (`LegalText::html()`, `plainText()`), z. B. für Mails und PDF-Anhänge
  - Footer-Links: `@include('moonshine-legal-de::links')`
- **Checkout-Einwilligungen** (nur mit Shop, Umsetzung von `CheckoutConsentProvider`):
  - AGB akzeptieren und Widerrufsbelehrung zur Kenntnis nehmen, mit Links auf die Texte
  - **Verzicht auf das Widerrufsrecht bei digitalen Inhalten** (§ 356 Abs. 5 BGB), nur wenn der Warenkorb
    virtuelle oder herunterladbare Produkte enthält
  - Wortlaut und Zeitpunkt jeder Einwilligung werden an der Bestellung gespeichert (Admin: Bestellansicht)

> Die Formulierungen sind übliche Muster, aber keine Rechtsberatung. Wortlaut und Rechtstexte sollten
> von einem Anwalt oder Rechtstext-Anbieter geprüft werden. Für digitale Inhalte muss der Verzicht außerdem
> auf einem dauerhaften Datenträger bestätigt werden (Bestellbestätigung per Mail).

## Installation

```bash
composer require schilinskialexander/moonshine-legal-de
php artisan migrate
```

Die Migration legt die fünf Rechtstexte mit Titel und leerem Inhalt an. Nicht benötigte Texte
(z. B. Versandarten ohne Shop) im Admin auf „nicht veröffentlicht“ stellen.

Layout der Seiten: `moonshine-legal-de.layout`, sonst das Shop-Layout, sonst ein schlichtes Plugin-Layout.
Sprachen der Oberfläche: de, en, ru.

## Entwicklung

```bash
composer install
composer test      # Pest
composer lint      # Pint
composer analyse   # Larastan
```

## Verwandte Pakete

| Paket | Zweck | Beziehung |
|---|---|---|
| [moonshine-translatable](https://github.com/SchilinskiAlexander/moonshine-translatable/blob/main/README.de.md) | Übersetzbare Felder, Slugs und Sprachpräfixe | erforderlich |
| [moonshine-shop](https://github.com/SchilinskiAlexander/moonshine-shop/blob/main/README.de.md) | Shop: Katalog, Warenkorb, Kasse, Bestellungen, Kundenkonto | optional |

Alle Pakete sind für MoonShine 5: [Übersicht auf Packagist](https://packagist.org/users/SchilinskiAlexander/packages/).

## Unterstützen

Wenn dir dieses Paket Zeit spart, kannst du dich über [GitHub Sponsors](https://github.com/sponsors/SchilinskiAlexander) bedanken. Ich spare auf einen Segelkatamaran. ⛵

## Lizenz

MIT, siehe [LICENSE](LICENSE).
