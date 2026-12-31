<?php

declare(strict_types=1);

return [
    /*
    | Pfade der Rechtstexte. Standard sind deutsche Slugs,
    | damit Links in alten Mails und Suchmaschinen weiter funktionieren.
    */
    'routes' => [
        'imprint' => 'impressum',
        'privacy' => 'datenschutzerklaerung',
        'terms' => 'agb',
        'withdrawal' => 'widerrufsbelehrung',
        'shipping' => 'versandarten',
    ],

    /*
    | Checkout (nur mit moonshine-shop): Pflicht-Häkchen für AGB/Widerrufsbelehrung und Verzicht auf das
    | Widerrufsrecht bei digitalen Inhalten (§ 356 Abs. 5 BGB). Der Verzicht
    | erscheint nur, wenn der Warenkorb virtuelle oder herunterladbare Produkte enthält.
    */
    'checkout' => [
        'terms' => true,
        'digital_waiver' => true,
    ],

    /*
    | Rechtstexte, die als PDF an die Bestellbestätigung angehängt werden
    | (nur mit moonshine-shop, nur veröffentlichte Texte mit Inhalt).
    */
    'mail_attachments' => ['terms', 'withdrawal'],

    /*
    | „Stand: …“ unter den Texten (Seite und PDF): Datum der letzten Änderung im
    | Format `stand_format` (z. B. „November 2026“). Nicht bei den Typen in
    | `stand_hidden` und nicht, wenn der Text selbst schon „Stand:“ enthält.
    */
    'stand_format' => 'F Y',
    'stand_hidden' => ['imprint', 'withdrawal'],

    /*
    | Layout, das die Seiten der Rechtstexte erweitern (`@section('content')`).
    | Standard: dasselbe Layout wie der Shop, ohne Shop ein schlichtes Plugin-Layout.
    */
    'layout' => null,
];
