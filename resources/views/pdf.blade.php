{{-- @var \SchilinskiAlexander\MoonShineLegalDe\Models\LegalText $text --}}
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <title>{{ $text->title }}</title>
    <style>
        @page { margin: 20mm; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 9.5pt; color: #222; line-height: 1.4; }
        h1 { font-size: 15pt; }
        h2 { font-size: 12pt; margin-top: 6mm; }
        h3 { font-size: 10.5pt; }
        .meta { font-size: 8pt; color: #666; }
    </style>
</head>
<body>
    <h1>{{ $text->title }}</h1>
    {!! $text->html() !!}
    <p class="meta">{{ config('app.name') }}@if ($stand = $text->standLabel()) · {{ $stand }}@endif</p>
</body>
</html>
