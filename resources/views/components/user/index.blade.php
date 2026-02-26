<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard - Meja Guru' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#FCFDFD] antialiased" x-data="{ sidebarOpen: false }">

    <x-user.sidebar />
    <x-user.navbar />

    <div class="lg:ml-64 transition-all duration-300">
        <main class="pt-24 pb-10 px-4 lg:px-8">
            {{ $slot }}
        </main>
    </div>

</body>
</html>