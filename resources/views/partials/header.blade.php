<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'EcoTrack')</title>
<link rel="icon" type="image/svg+xml" href="/favicon.svg?v=2">
@vite(array_filter([$css ?? null, 'resources/js/app.js', $js ?? null]))