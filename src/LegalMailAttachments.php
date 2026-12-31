<?php

declare(strict_types=1);

namespace SchilinskiAlexander\MoonShineLegalDe;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Mail\Attachment;
use SchilinskiAlexander\MoonShineLegalDe\Enums\LegalTextType;
use SchilinskiAlexander\MoonShineLegalDe\Models\LegalText;
use SchilinskiAlexander\MoonShineShop\Contracts\MailAttachmentProvider;
use SchilinskiAlexander\MoonShineShop\Mail\ShopMailType;
use SchilinskiAlexander\MoonShineShop\Models\Order;

/**
 * Hängt AGB und Widerrufsbelehrung als PDF an die Bestellbestätigung
 * (Bereitstellung auf einem dauerhaften Datenträger).
 */
final class LegalMailAttachments implements MailAttachmentProvider
{
    public function attachmentsFor(Order $order, ShopMailType $type): array
    {
        if ($type !== ShopMailType::Confirmation) {
            return [];
        }

        /** @var list<string> $types */
        $types = (array) config('moonshine-legal-de.mail_attachments', ['terms', 'withdrawal']);
        $attachments = [];

        foreach ($types as $value) {
            $legalType = LegalTextType::tryFrom($value);
            $text = $legalType !== null ? LegalText::ofType($legalType) : null;

            if ($text === null || ! $text->is_published || trim((string) $text->content) === '') {
                continue;
            }

            $attachments[] = Attachment::fromData(
                static fn (): string => Pdf::loadView('moonshine-legal-de::pdf', ['text' => $text])
                    ->setPaper('a4')
                    // Nur verwendete Zeichen der Schrift einbetten (sonst ca. 900 KB je PDF).
                    ->setOption('isFontSubsettingEnabled', true)
                    ->output(),
                preg_replace('/[^A-Za-z0-9ÄÖÜäöüß_-]+/u', '-', $text->title).'.pdf',
            )->withMime('application/pdf');
        }

        return $attachments;
    }
}
