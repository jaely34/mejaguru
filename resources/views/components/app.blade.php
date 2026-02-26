<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        [x-cloak] { display: none !important; }
    </style>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <title>Meja Guru</title>
</head>
<body class="antialiased bg-slate-50">
    <x-layouts.navbar />
    <x-layouts.hero />

    <main class="max-w-7xl mx-auto py-10 px-4">
        {{ $slot }}
    </main>

    <x-layouts.footer />
</body>
</html>