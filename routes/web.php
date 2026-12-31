<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use SchilinskiAlexander\MoonShineLegalDe\Enums\LegalTextType;
use SchilinskiAlexander\MoonShineLegalDe\Http\Controllers\LegalTextController;

Route::middleware('web')->group(static function (): void {
    foreach (LegalTextType::cases() as $type) {
        Route::get($type->path(), LegalTextController::class)
            ->defaults('type', $type->value)
            ->name($type->routeName());
    }
});
