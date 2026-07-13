@props([
    'title',
    'description',
    'keywords' => 'SenaPrep, NDA preparation, National Defence Academy, mock tests, PYQ practice',
    'robots' => 'index, follow',
    'canonical' => null,
    'ogType' => 'website',
    'schemas' => []
])

@php
    $currentUrl = $canonical ?? request()->url();
    $ogImageUrl = route('og-image', [
        'title' => $title,
        'description' => $description
    ]);
@endphp

<!-- Primary Meta Tags -->
<title>{{ $title }}</title>
<meta name="title" content="{{ $title }}">
<meta name="description" content="{{ $description }}">
<meta name="keywords" content="{{ $keywords }}">
<meta name="robots" content="{{ $robots }}">
<link rel="canonical" href="{{ $currentUrl }}">

<!-- Open Graph / Facebook -->
<meta property="og:type" content="{{ $ogType }}">
<meta property="og:url" content="{{ $currentUrl }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:image" content="{{ $ogImageUrl }}">

<!-- Twitter -->
<meta property="twitter:card" content="summary_large_image">
<meta property="twitter:url" content="{{ $currentUrl }}">
<meta property="twitter:title" content="{{ $title }}">
<meta property="twitter:description" content="{{ $description }}">
<meta property="twitter:image" content="{{ $ogImageUrl }}">

<!-- JSON-LD Schemas -->
@if(!empty($schemas))
    @foreach($schemas as $schema)
        <script type="application/ld+json">
{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
        </script>
    @endforeach
@endif
