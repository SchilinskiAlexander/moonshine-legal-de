<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('legal_texts', function (Blueprint $table): void {
            $table->id();
            // imprint, privacy, terms, withdrawal, shipping
            $table->string('type', 30)->unique();
            $table->json('title');
            // Markdown, HTML erlaubt (z. B. aus Rechtstext-Generatoren oder dem WordPress-Import).
            $table->json('content')->nullable();
            $table->boolean('is_published')->default(true);
            $table->unsignedBigInteger('wp_id')->nullable()->unique();
            $table->timestamps();
        });

        $now = now();
        $defaults = [
            'imprint' => 'Impressum',
            'privacy' => 'Datenschutzerklärung',
            'terms' => 'AGB',
            'withdrawal' => 'Widerrufsbelehrung',
            'shipping' => 'Versandarten',
        ];

        foreach ($defaults as $type => $title) {
            DB::table('legal_texts')->insert([
                'type' => $type,
                'title' => json_encode(['de' => $title], JSON_UNESCAPED_UNICODE),
                'content' => null,
                'is_published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('legal_texts');
    }
};
