# moonshine-legal-de

**English** | [Deutsch](README.de.md) | [Русский](README.ru.md)

Legal features for German websites and online shops in MoonShine v5 (Laravel 13).
With the MoonShine shop (`schilinskialexander/moonshine-shop`) it additionally provides checkout consents and
legal texts on the order confirmation.
Without the shop, legal texts, admin and footer links remain usable, e.g. for a company website.

![moonshine-legal-de: Screenshot 1](https://raw.githubusercontent.com/SchilinskiAlexander/moonshine-legal-de/main/docs/images/legal-de.png)

## Features

- **Legal texts** legal notice, privacy policy, terms and conditions, withdrawal policy, shipping methods:
  - Maintained in the admin under **Shop settings → Legal texts** (without the shop: **Settings → Legal texts**) (Markdown, HTML allowed, multilingual)
  - Pages at fixed paths (`/impressum`, `/datenschutzerklaerung`, `/agb`,
    `/widerrufsbelehrung`, `/versandarten`), configurable in `routes`
  - Output as HTML or plain text (`LegalText::html()`, `plainText()`), e.g. for emails and PDF attachments
  - Footer links: `@include('moonshine-legal-de::links')`
- **Checkout consents** (only with the shop, implementation of `CheckoutConsentProvider`):
  - Accept the terms and conditions and acknowledge the withdrawal policy, with links to the texts
  - **Waiver of the right of withdrawal for digital content** (§ 356 (5) BGB), only if the cart
    contains virtual or downloadable products
  - Wording and time of every consent are stored on the order (admin: order view)

> The wordings are common templates, but not legal advice. Wording and legal texts should be
> checked by a lawyer or a legal text provider. For digital content, the waiver must also be
> confirmed on a durable medium (order confirmation by email).

## Installation

```bash
composer require schilinskialexander/moonshine-legal-de
php artisan migrate
```

The migration creates the five legal texts with a title and empty content. Set texts you do not need
(e.g. shipping methods without a shop) to “not published” in the admin.

Layout of the pages: `moonshine-legal-de.layout`, otherwise the shop layout, otherwise a simple plugin layout.
Interface languages: de, en, ru.

## Development

```bash
composer install
composer test      # Pest
composer lint      # Pint
composer analyse   # Larastan
```

## Related packages

| Package | Purpose | Relation |
|---|---|---|
| [moonshine-translatable](https://github.com/SchilinskiAlexander/moonshine-translatable) | Translatable fields, slugs and locale prefixes for MoonShine | required |
| [moonshine-shop](https://github.com/SchilinskiAlexander/moonshine-shop) | Shop for MoonShine: catalogue, cart, checkout, orders, promotions and customer accounts | optional |

All packages target MoonShine 5: [overview on Packagist](https://packagist.org/users/SchilinskiAlexander/packages/).

## Support

If this package saves you time, you can say thank you via [GitHub Sponsors](https://github.com/sponsors/SchilinskiAlexander). I am saving up for a sailing catamaran. ⛵

## License

MIT, see [LICENSE](LICENSE).
