<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'EcoTrack')</title>
<link rel="icon" type="image/png" sizes="64x64" href="/favicon.png?v=1">
@vite(array_filter([$css ?? null, 'resources/js/app.js', $js ?? null]))