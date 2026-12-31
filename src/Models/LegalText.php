<?php

declare(strict_types=1);

namespace SchilinskiAlexander\MoonShineLegalDe\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use SchilinskiAlexander\MoonShineLegalDe\Enums\LegalTextType;
use Spatie\Translatable\HasTranslations;

/**
 * Rechtstext (Impressum, Datenschutz, AGB, Widerrufsbelehrung, Versandarten).
 *
 * @property int $id
 * @property LegalTextType $type
 * @property string $title
 * @property string|null $content
 * @property bool $is_published
 * @property int|null $wp_id
 * @property Carbon $updated_at
 */
class LegalText extends Model
{
    use HasTranslations;

    protected $table = 'legal_texts';

    protected $guarded = ['id'];

    /** @var list<string> */
    public array $translatable = ['title', 'content'];

    protected function casts(): array
    {
        return [
            'type' => LegalTextType::class,
            'is_published' => 'boolean',
        ];
    }

    public static function ofType(LegalTextType $type): ?self
    {
        return self::query()->where('type', $type)->first();
    }

    /**
     * Inhalt als HTML. Markdown wird umgewandelt; HTML ist erlaubt, da nur
     * Admins die Texte pflegen.
     */
    public function html(): string
    {
        $content = (string) $this->content;

        return $content === ''
            ? ''
            : Str::markdown($content, ['html_input' => 'allow', 'allow_unsafe_links' => false]);
    }

    /**
     * „Stand: November 2026“ für Seite und PDF, oder null (ausgeblendeter Typ,
     * oder der Text nennt selbst schon einen Stand).
     */
    public function standLabel(): ?string
    {
        if (in_array($this->type->value, (array) config('moonshine-legal-de.stand_hidden', []), true)
            || str_contains(strip_tags((string) $this->content), 'Stand:')) {
            return null;
        }

        $date = $this->updated_at->copy()->locale(app()->getLocale())
            ->translatedFormat((string) config('moonshine-legal-de.stand_format', 'F Y'));

        return (string) __('moonshine-legal-de::legal.updated_at', ['date' => $date]);
    }

    /**
     * Inhalt als reiner Text (z. B. für Mails oder PDF-Anhänge).
     */
    public function plainText(): string
    {
        $text = html_entity_decode(strip_tags((string) preg_replace('/<(br|\/p|\/h[1-6]|\/li)>/i', "\n", $this->html())), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim((string) preg_replace("/\n{3,}/", "\n\n", $text));
    }
}
