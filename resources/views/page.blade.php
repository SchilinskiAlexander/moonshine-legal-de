@extends($layout)

{{-- @var \SchilinskiAlexander\MoonShineLegalDe\Models\LegalText $text --}}

@section('title', $text->title)

@section('content')
    <article class="prose max-w-3xl">
        <h1>{{ $text->title }}</h1>

        @if (trim((string) $text->content) === '')
            <p>{{ __('moonshine-legal-de::legal.empty') }}</p>
        @else
            {{-- Inhalt wird nur von Admins gepflegt; Markdown mit erlaubtem HTML. --}}
            {!! $text->html() !!}
        @endif

        @if ($stand = $text->standLabel())
            <p class="text-sm text-gray-600">{{ $stand }}</p>
        @endif
    </article>
@endsection
