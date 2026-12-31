<?php

declare(strict_types=1);

return [
    'types' => [
        'imprint' => 'Impressum',
        'privacy' => 'Datenschutzerklärung',
        'terms' => 'AGB',
        'withdrawal' => 'Widerrufsbelehrung',
        'shipping' => 'Versandarten',
    ],
    'consent' => [
        // :terms und :withdrawal werden durch Links auf die Rechtstexte ersetzt.
        'terms' => 'Ich habe die :terms gelesen und akzeptiere sie. Die :withdrawal habe ich zur Kenntnis genommen.',
        'digital_waiver' => 'Ich stimme ausdrücklich zu, dass mit der Ausführung des Vertrags vor Ablauf der Widerrufsfrist begonnen wird. Mir ist bekannt, dass ich durch diese Zustimmung mit Beginn der Ausführung des Vertrags mein Widerrufsrecht verliere.',
    ],
    'updated_at' => 'Stand: :date',
    'empty' => 'Dieser Text wird gerade überarbeitet.',
    'admin' => [
        'title' => 'Rechtstexte',
        'type' => 'Text',
        'name' => 'Titel',
        'content' => 'Inhalt',
        'content_hint' => 'Markdown; HTML ist erlaubt (z. B. aus einem Rechtstext-Generator).',
        'is_published' => 'Veröffentlicht',
        'updated_at' => 'Zuletzt geändert',
        'url' => 'Adresse',
    ],
];
