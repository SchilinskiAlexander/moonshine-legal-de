<?php

declare(strict_types=1);

namespace SchilinskiAlexander\MoonShineLegalDe\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use SchilinskiAlexander\MoonShineLegalDe\Enums\LegalTextType;
use SchilinskiAlexander\MoonShineLegalDe\Models\LegalText;

final class LegalTextController
{
    public function __invoke(Request $request): View
    {
        $type = LegalTextType::from((string) $request->route('type'));
        $text = LegalText::ofType($type);

        abort_if($text === null || ! $text->is_published, 404);

        return view('moonshine-legal-de::page', [
            'text' => $text,
            'layout' => config('moonshine-legal-de.layout') ?? config('moonshine-shop.layout') ?? 'moonshine-legal-de::layout',
        ]);
    }
}
