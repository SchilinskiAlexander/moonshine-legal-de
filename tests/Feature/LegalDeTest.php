<?php

declare(strict_types=1);

use Illuminate\Support\Carbon;
use SchilinskiAlexander\MoonShineLegalDe\Enums\LegalTextType;
use SchilinskiAlexander\MoonShineLegalDe\LegalCheckoutConsentProvider;
use SchilinskiAlexander\MoonShineLegalDe\Models\LegalText;
use SchilinskiAlexander\MoonShineShop\Cart\CartManager;
use SchilinskiAlexander\MoonShineShop\Cart\CartPricer;
use SchilinskiAlexander\MoonShineShop\Contracts\CheckoutConsentProvider;
use SchilinskiAlexander\MoonShineShop\Mail\OrderMail;
use SchilinskiAlexander\MoonShineShop\Mail\ShopMailType;
use SchilinskiAlexander\MoonShineShop\Models\Cart;
use SchilinskiAlexander\MoonShineShop\Models\Order;
use SchilinskiAlexander\MoonShineShop\Models\Product;

function checkoutPayload(array $consents): array
{
    return [
        'email' => 'kunde@example.test',
        'billing' => ['first_name' => 'Max', 'last_name' => 'Muster', 'address_1' => 'Weg 1', 'postcode' => '55116', 'city' => 'Mainz', 'country' => 'DE'],
        'payment_method' => 'bacs',
        'consents' => $consents,
        ...guardFields(),
    ];
}

it('legt die fünf Rechtstexte an', function (): void {
    expect(LegalText::query()->pluck('type')->map->value->sort()->values()->all())
        ->toBe(['imprint', 'privacy', 'shipping', 'terms', 'withdrawal']);
});

it('zeigt Rechtstexte unter festen Pfaden', function (string $path, LegalTextType $type): void {
    LegalText::ofType($type)?->update(['content' => ['de' => "## Abschnitt\n\nText mit **Fettdruck** und <span class=\"x\">HTML</span>."]]);

    $this->get($path)
        ->assertOk()
        ->assertSee($type->toString())
        ->assertSee('<h2>Abschnitt</h2>', false)
        ->assertSee('<strong>Fettdruck</strong>', false)
        ->assertSee('<span class="x">HTML</span>', false);
})->with([
    ['/impressum', LegalTextType::Imprint],
    ['/datenschutzerklaerung', LegalTextType::Privacy],
    ['/agb', LegalTextType::Terms],
    ['/widerrufsbelehrung', LegalTextType::Withdrawal],
    ['/versandarten', LegalTextType::Shipping],
]);

it('zeigt einen Hinweis bei leerem Text und 404 bei unveröffentlichtem', function (): void {
    $this->get('/agb')->assertOk()->assertSee('Dieser Text wird gerade überarbeitet.');

    LegalText::ofType(LegalTextType::Terms)?->update(['is_published' => false]);

    $this->get('/agb')->assertNotFound();
});

it('zeigt „Stand: Monat Jahr“, aber nicht bei Impressum/Widerruf oder eigenem Stand im Text', function (): void {
    $this->travelTo(Carbon::parse('2026-11-24 12:00'));

    LegalText::ofType(LegalTextType::Terms)?->update(['content' => ['de' => 'AGB-Text']]);
    LegalText::ofType(LegalTextType::Imprint)?->update(['content' => ['de' => 'Impressum-Text']]);
    LegalText::ofType(LegalTextType::Privacy)?->update(['content' => ['de' => "Datenschutz\n\nStand: Oktober 2026"]]);

    expect(LegalText::ofType(LegalTextType::Terms)?->standLabel())->toBe('Stand: November 2026')
        ->and(LegalText::ofType(LegalTextType::Imprint)?->standLabel())->toBeNull()
        ->and(LegalText::ofType(LegalTextType::Withdrawal)?->standLabel())->toBeNull()
        ->and(LegalText::ofType(LegalTextType::Privacy)?->standLabel())->toBeNull();

    $this->get('/agb')->assertSee('Stand: November 2026');
    $this->get('/impressum')->assertDontSee('Stand:');
});

it('verlinkt im Footer nur veröffentlichte Rechtstexte', function (): void {
    LegalText::ofType(LegalTextType::Shipping)?->update(['is_published' => false]);

    $html = view('moonshine-legal-de::links')->render();

    expect($html)
        ->toContain(route(LegalTextType::Imprint->routeName()))
        ->toContain(route(LegalTextType::Privacy->routeName()))
        ->not->toContain('href="'.route(LegalTextType::Shipping->routeName()).'"');
});

it('liefert den Text auch als reinen Text für Mails', function (): void {
    $text = LegalText::ofType(LegalTextType::Withdrawal);
    $text?->update(['content' => ['de' => "## Widerrufsrecht\n\nSie haben das Recht, …"]]);

    expect($text?->plainText())->toBe("Widerrufsrecht\n\nSie haben das Recht, …");
});

it('ersetzt das einfache AGB-Häkchen des Shops', function (): void {
    expect(app(CheckoutConsentProvider::class))->toBeInstanceOf(LegalCheckoutConsentProvider::class);
});

it('verlangt bei digitalen Produkten den Verzicht auf das Widerrufsrecht', function (): void {
    $cart = Cart::create();
    $cart->items()->create(['product_id' => Product::factory()->create(['is_virtual' => true])->id]);

    $consents = app(CheckoutConsentProvider::class)->consentsFor((new CartPricer)->price($cart));

    expect(array_map(static fn ($c): string => $c->key, $consents))->toBe(['terms', 'digital_waiver'])
        ->and($consents[0]->labelHtml)->toContain('href="'.route('legal.terms').'"')
        ->and($consents[0]->labelHtml)->toContain('href="'.route('legal.withdrawal').'"')
        ->and($consents[0]->text())->toBe('Ich habe die AGB gelesen und akzeptiere sie. Die Widerrufsbelehrung habe ich zur Kenntnis genommen.')
        ->and($consents[1]->text())->toStartWith('Ich stimme ausdrücklich zu, dass mit der Ausführung des Vertrags vor Ablauf der Widerrufsfrist begonnen wird.');
});

it('verlangt den Verzicht nicht bei rein physischen Produkten', function (): void {
    $cart = Cart::create();
    $cart->items()->create(['product_id' => Product::factory()->create(['is_virtual' => false, 'is_downloadable' => false])->id]);

    $keys = array_map(static fn ($c): string => $c->key, app(CheckoutConsentProvider::class)->consentsFor((new CartPricer)->price($cart)));

    expect($keys)->toBe(['terms']);
});

it('lehnt die Bestellung ohne Verzicht ab und speichert beide Einwilligungen', function (): void {
    $product = Product::factory()->create(['is_virtual' => true]);
    $this->post('/warenkorb', ['product_id' => $product->id]);
    $token = (string) Cart::query()->value('token');

    $this->withCookie(CartManager::cookieName(), $token)->get('/kasse')
        ->assertOk()
        ->assertSee('name="consents[digital_waiver]"', false)
        ->assertSee('href="'.route('legal.terms').'"', false);

    $this->withCookie(CartManager::cookieName(), $token)
        ->post('/kasse', checkoutPayload(['terms' => '1']))
        ->assertSessionHasErrors('consents.digital_waiver');

    expect(Order::query()->count())->toBe(0);

    $this->withCookie(CartManager::cookieName(), $token)
        ->post('/kasse', checkoutPayload(['terms' => '1', 'digital_waiver' => '1']))
        ->assertSessionHasNoErrors();

    $consents = Order::query()->sole()->consents;

    expect(array_column($consents ?? [], 'key'))->toBe(['terms', 'digital_waiver'])
        ->and($consents[1]['text'])->toContain('mein Widerrufsrecht verliere');
});

it('hängt AGB und Widerrufsbelehrung mit Inhalt als PDF an die Bestellbestätigung', function (): void {
    LegalText::ofType(LegalTextType::Terms)?->update(['content' => ['de' => '## § 1 Geltungsbereich']]);
    LegalText::ofType(LegalTextType::Withdrawal)?->update(['content' => ['de' => '## Widerrufsrecht']]);
    $order = Order::factory()->create();

    $attachments = (new OrderMail($order, ShopMailType::Confirmation))->attachments();

    expect(array_map(static fn ($a): string => (string) $a->as, $attachments))->toBe(['AGB.pdf', 'Widerrufsbelehrung.pdf']);

    $data = null;
    $attachments[0]->attachWith(static fn () => null, static function (Closure $content) use (&$data): void {
        $data = $content();
    });
    expect((string) $data)->toStartWith('%PDF');

    expect((new OrderMail($order, ShopMailType::Completed))->attachments())->toBe([]);
});

it('hängt leere Rechtstexte nicht an', function (): void {
    $order = Order::factory()->create();

    expect((new OrderMail($order, ShopMailType::Confirmation))->attachments())->toBe([]);
});
