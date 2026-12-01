<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Aana Creative Therapy — art therapy, mental health, and neurodiversity-affirming support.">
    <title>{{ $title ?? 'Aana Creative Therapy' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('site-assets/css/site.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-site-header />
    <main>{{ $slot }}</main>
    <x-site-footer />
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="{{ asset('site-assets/js/site.js') }}"></script>
</body>
</html>
