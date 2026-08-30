<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'TradePilot AI' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-brand-bg text-ink-900 font-sans antialiased">

    <x-header />

    <div class="max-w-[1680px] mx-auto px-6 py-5">
        {{ $slot }}
    </div>

    @livewireScripts
</body>
</html>
