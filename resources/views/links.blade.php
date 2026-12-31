{{-- Links auf alle veröffentlichten Rechtstexte, z. B. für den Footer: @include('moonshine-legal-de::links') --}}
@php
    // Eine Abfrage für alle Typen; deaktivierte Texte (404) nicht verlinken.
    $publishedTypes = \SchilinskiAlexander\MoonShineLegalDe\Models\LegalText::query()
        ->where('is_published', true)
        ->pluck('type')
        ->map(static fn ($type) => $type instanceof \BackedEnum ? $type->value : (string) $type)
        ->all();
@endphp
<nav aria-label="{{ __('moonshine-legal-de::legal.admin.title') }}">
    <ul class="flex flex-wrap gap-x-4 gap-y-1">
        @foreach (\SchilinskiAlexander\MoonShineLegalDe\Enums\LegalTextType::cases() as $type)
            @if (in_array($type->value, $publishedTypes, true))
                <li><a href="{{ route($type->routeName()) }}">{{ $type->toString() }}</a></li>
            @endif
        @endforeach
    </ul>
</nav>
