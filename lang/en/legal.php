<?php

declare(strict_types=1);

return [
    'types' => [
        'imprint' => 'Legal notice',
        'privacy' => 'Privacy policy',
        'terms' => 'Terms and conditions',
        'withdrawal' => 'Cancellation policy',
        'shipping' => 'Delivery',
    ],
    'consent' => [
        'terms' => 'I have read and accept the :terms. I have taken note of the :withdrawal.',
        'digital_waiver' => 'I expressly agree that performance of the contract begins before the end of the withdrawal period. I am aware that by giving this consent I lose my right of withdrawal once performance of the contract has begun.',
    ],
    'updated_at' => 'Last updated: :date',
    'empty' => 'This text is currently being revised.',
    'admin' => [
        'title' => 'Legal texts',
        'type' => 'Text',
        'name' => 'Title',
        'content' => 'Content',
        'content_hint' => 'Markdown; HTML is allowed (e.g. from a legal text generator).',
        'is_published' => 'Published',
        'updated_at' => 'Last changed',
        'url' => 'Address',
    ],
];
