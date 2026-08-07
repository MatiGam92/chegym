<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Panel' }} — CheGym</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-mist font-sans text-ink antialiased">
    <div class="flex min-h-screen">
        <aside class="w-60 border-r border-line bg-white px-4 py-6 flex flex-col">
            <p class="font-display font-bold text-lg text-ink mb-8">Che<span class="text-ember">Gym</span></p>
            <nav class="space-y-1 text-sm">
                <a href="{{ route('panel.dashboard') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 bg-mist text-ink font-medium">Dashboard</a>
                <a href="#" class="flex items-center gap-2 rounded-lg px-3 py-2 text-graphite hover:bg-mist">Socios</a>
                <a href="#" class="flex items-center gap-2 rounded-lg px-3 py-2 text-graphite hover:bg-mist">Membresías</a>
                <a href="#" class="flex items-center gap-2 rounded-lg px-3 py-2 text-graphite hover:bg-mist">Perfil del gimnasio</a>
            </nav>
        </aside>

        <main class="flex-1 px-8 py-8">
            {{ $slot }}
        </main>
    </div>

    @livewireScripts
</body>
</html>