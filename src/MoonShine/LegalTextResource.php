<?php

declare(strict_types=1);

namespace SchilinskiAlexander\MoonShineLegalDe\MoonShine;

use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\MenuManager\Attributes\Group;
use MoonShine\MenuManager\Attributes\Order;
use MoonShine\Support\Attributes\Icon;
use MoonShine\Support\Enums\Action;
use MoonShine\Support\ListOf;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\Enum;
use MoonShine\UI\Fields\Switcher;
use MoonShine\UI\Fields\Url;
use SchilinskiAlexander\MoonShineLegalDe\Enums\LegalTextType;
use SchilinskiAlexander\MoonShineLegalDe\Models\LegalText;
use SchilinskiAlexander\MoonShineTranslatable\Fields\Translatable;

/**
 * Rechtstexte: feste Liste, nur bearbeiten (Menü: Shop-Einstellungen).
 *
 * @extends ModelResource<LegalText>
 */
#[Icon('scale')]
#[Group('moonshine-shop::admin.menu.settings', 'cog-6-tooth', translatable: true)]
#[Order(91)]
class LegalTextResource extends ModelResource
{
    protected string $model = LegalText::class;

    protected string $column = 'title';

    public function getTitle(): string
    {
        return (string) __('moonshine-legal-de::legal.admin.title');
    }

    protected function activeActions(): ListOf
    {
        return new ListOf(Action::class, [Action::UPDATE]);
    }

    protected function indexFields(): iterable
    {
        $t = static fn (string $key): string => (string) __("moonshine-legal-de::legal.admin.{$key}");

        return [
            Enum::make($t('type'), 'type')->attach(LegalTextType::class),
            Translatable::make($t('name'), 'title'),
            Url::make($t('url'), 'type', static fn (LegalText $text): string => route($text->type->routeName()))->blank(),
            Date::make($t('updated_at'), 'updated_at')->format('d.m.Y H:i'),
            Switcher::make($t('is_published'), 'is_published')->updateOnPreview(),
        ];
    }

    protected function formFields(): iterable
    {
        $t = static fn (string $key): string => (string) __("moonshine-legal-de::legal.admin.{$key}");

        return [
            Translatable::make($t('name'), 'title')->required(),
            Translatable::make($t('content'), 'content')
                ->textarea()
                ->hint($t('content_hint'))
                ->customAttributes(['rows' => 30]),
            Switcher::make($t('is_published'), 'is_published'),
        ];
    }
}
