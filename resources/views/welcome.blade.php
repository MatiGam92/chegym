```blade
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>CheGym | Gestión inteligente para gimnasios</title>

    <meta
        name="description"
        content="CheGym es la plataforma para gestionar gimnasios, socios, membresías y pagos desde un solo lugar."
    >

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-950 text-white antialiased">

    {{-- =========================================================
        NAVBAR
    ========================================================== --}}
    <header class="fixed inset-x-0 top-0 z-50 border-b border-white/10 bg-gray-950/90 backdrop-blur-md">
        <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-6 lg:px-8">

            {{-- Logo --}}
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-500">
                    <svg
                        class="h-6 w-6 text-white"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M6.5 6.5v11M17.5 6.5v11M3 9.5v5M21 9.5v5M6.5 12h11"
                        />
                    </svg>
                </div>

                <span class="text-xl font-extrabold tracking-tight">
                    Che<span class="text-orange-500">Gym</span>
                </span>
            </a>

            {{-- Navegación --}}
            <nav class="hidden items-center gap-8 md:flex">
                <a
                    href="#funcionalidades"
                    class="text-sm font-medium text-gray-300 transition hover:text-white"
                >
                    Funcionalidades
                </a>

                <a
                    href="#como-funciona"
                    class="text-sm font-medium text-gray-300 transition hover:text-white"
                >
                    Cómo funciona
                </a>

                <a
                    href="#beneficios"
                    class="text-sm font-medium text-gray-300 transition hover:text-white"
                >
                    Beneficios
                </a>
            </nav>

            {{-- Auth --}}
            <div class="flex items-center gap-3">
                @if (Route::has('login'))
                    <a
                        href="{{ route('login') }}"
                        class="hidden text-sm font-semibold text-gray-300 transition hover:text-white sm:block"
                    >
                        Iniciar sesión
                    </a>
                @endif

                @if (Route::has('register'))
                    <a
                        href="{{ route('register') }}"
                        class="rounded-lg bg-orange-500 px-4 py-2.5 text-sm font-bold text-white shadow-lg shadow-orange-500/20 transition hover:bg-orange-400"
                    >
                        Comenzar
                    </a>
                @endif
            </div>

        </div>
    </header>


    {{-- =========================================================
        HERO
    ========================================================== --}}
    <main>

        <section class="relative isolate overflow-hidden pt-20">

            {{-- Background --}}
            <div class="absolute inset-0 -z-10">
                <div class="absolute left-1/2 top-0 h-[600px] w-[800px] -translate-x-1/2 rounded-full bg-orange-500/10 blur-3xl"></div>
                <div class="absolute right-0 top-1/3 h-96 w-96 rounded-full bg-orange-600/5 blur-3xl"></div>
            </div>

            <div class="mx-auto grid min-h-[calc(100vh-5rem)] max-w-7xl items-center gap-16 px-6 py-20 lg:grid-cols-2 lg:px-8">

                {{-- Hero content --}}
                <div class="max-w-2xl">

                    <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-orange-500/20 bg-orange-500/10 px-4 py-2">
                        <span class="h-2 w-2 rounded-full bg-orange-500"></span>

                        <span class="text-sm font-semibold text-orange-400">
                            Gestión inteligente para gimnasios
                        </span>
                    </div>

                    <h1 class="text-5xl font-black tracking-tight text-white sm:text-6xl lg:text-7xl">
                        Tu gimnasio.
                        <span class="text-orange-500">
                            Más simple.
                        </span>
                    </h1>

                    <p class="mt-6 max-w-xl text-lg leading-8 text-gray-400 sm:text-xl">
                        Gestioná socios, membresías, pagos y toda la operación
                        de tu gimnasio desde una sola plataforma.
                    </p>

                    <div class="mt-10 flex flex-col gap-4 sm:flex-row">

                        @if (Route::has('register'))
                            <a
                                href="{{ route('register') }}"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-orange-500 px-6 py-3.5 text-base font-bold text-white shadow-xl shadow-orange-500/20 transition hover:bg-orange-400"
                            >
                                Empezar ahora

                                <svg
                                    class="h-5 w-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M13 7l5 5m0 0l-5 5m5-5H6"
                                    />
                                </svg>
                            </a>
                        @endif

                        <a
                            href="#como-funciona"
                            class="inline-flex items-center justify-center rounded-xl border border-white/10 bg-white/5 px-6 py-3.5 text-base font-bold text-white transition hover:bg-white/10"
                        >
                            Conocé CheGym
                        </a>

                    </div>

                    <div class="mt-10 flex flex-wrap gap-x-8 gap-y-3 text-sm text-gray-500">
                        <div class="flex items-center gap-2">
                            <span class="text-orange-500">✓</span>
                            Gestión centralizada
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="text-orange-500">✓</span>
                            Pagos digitales
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="text-orange-500">✓</span>
                            Acceso para socios
                        </div>
                    </div>

                </div>


                {{-- Dashboard preview --}}
                <div class="relative">

                    <div class="absolute -inset-8 -z-10 rounded-full bg-orange-500/10 blur-3xl"></div>

                    <div class="overflow-hidden rounded-2xl border border-white/10 bg-gray-900 shadow-2xl shadow-black/50">

                        {{-- Browser header --}}
                        <div class="flex items-center justify-between border-b border-white/10 bg-gray-800/70 px-4 py-3">

                            <div class="flex gap-1.5">
                                <span class="h-3 w-3 rounded-full bg-gray-600"></span>
                                <span class="h-3 w-3 rounded-full bg-gray-600"></span>
                                <span class="h-3 w-3 rounded-full bg-gray-600"></span>
                            </div>

                            <div class="rounded-md bg-gray-900 px-12 py-1 text-xs text-gray-500">
                                app.chegym.test
                            </div>

                            <div class="w-10"></div>

                        </div>

                        {{-- Fake dashboard --}}
                        <div class="p-5 sm:p-7">

                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-gray-500">Resumen general</p>
                                    <h3 class="mt-1 text-xl font-bold text-white">
                                        Panel del gimnasio
                                    </h3>
                                </div>

                                <div class="rounded-lg bg-orange-500/10 p-3">
                                    <svg
                                        class="h-6 w-6 text-orange-500"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M13 10V3L4 14h7v7l9-11h-7z"
                                        />
                                    </svg>
                                </div>
                            </div>

                            <div class="mt-6 grid grid-cols-2 gap-4">

                                <div class="rounded-xl border border-white/5 bg-gray-800/70 p-4">
                                    <p class="text-xs text-gray-500">
                                        Socios activos
                                    </p>

                                    <p class="mt-2 text-2xl font-bold">
                                        248
                                    </p>

                                    <p class="mt-1 text-xs text-orange-500">
                                        +12 este mes
                                    </p>
                                </div>

                                <div class="rounded-xl border border-white/5 bg-gray-800/70 p-4">
                                    <p class="text-xs text-gray-500">
                                        Ingresos del mes
                                    </p>

                                    <p class="mt-2 text-2xl font-bold">
                                        $1.84M
                                    </p>

                                    <p class="mt-1 text-xs text-orange-500">
                                        +8.4%
                                    </p>
                                </div>

                            </div>

                            <div class="mt-4 rounded-xl border border-white/5 bg-gray-800/70 p-4">

                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-semibold">
                                        Actividad reciente
                                    </p>

                                    <span class="text-xs text-gray-500">
                                        Hoy
                                    </span>
                                </div>

                                <div class="mt-4 space-y-3">

                                    <div class="flex items-center gap-3">
                                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-orange-500/10 text-xs font-bold text-orange-500">
                                            MG
                                        </div>

                                        <div class="flex-1">
                                            <p class="text-sm font-medium">
                                                Nueva membresía
                                            </p>
                                            <p class="text-xs text-gray-500">
                                                María González
                                            </p>
                                        </div>

                                        <span class="text-xs font-semibold text-orange-500">
                                            +$18.500
                                        </span>
                                    </div>

                                    <div class="flex items-center gap-3">
                                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-gray-700 text-xs font-bold text-gray-300">
                                            JP
                                        </div>

                                        <div class="flex-1">
                                            <p class="text-sm font-medium">
                                                Pago recibido
                                            </p>
                                            <p class="text-xs text-gray-500">
                                                Juan Pérez
                                            </p>
                                        </div>

                                        <span class="text-xs font-semibold text-orange-500">
                                            +$49.900
                                        </span>
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>
        </section>


        {{-- =========================================================
            BENEFICIOS
        ========================================================== --}}
        <section id="beneficios" class="border-y border-white/5 bg-gray-900/50 py-24">

            <div class="mx-auto max-w-7xl px-6 lg:px-8">

                <div class="mx-auto max-w-2xl text-center">

                    <span class="text-sm font-bold uppercase tracking-widest text-orange-500">
                        Una plataforma, todo bajo control
                    </span>

                    <h2 class="mt-4 text-3xl font-black tracking-tight sm:text-4xl">
                        Menos administración.
                        <span class="text-gray-500">
                            Más gimnasio.
                        </span>
                    </h2>

                    <p class="mt-5 text-gray-400">
                        CheGym centraliza las tareas que necesitás para administrar
                        tu gimnasio de forma simple y eficiente.
                    </p>

                </div>


                <div class="mt-16 grid gap-6 md:grid-cols-3">

                    {{-- Card --}}
                    <div class="rounded-2xl border border-white/5 bg-gray-900 p-7 transition hover:-translate-y-1 hover:border-orange-500/30">

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-500/10">
                            <svg class="h-6 w-6 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m4-4a4 4 0 100-8 4 4 0 000 8z" />
                            </svg>
                        </div>

                        <h3 class="mt-6 text-xl font-bold">
                            Gestión de socios
                        </h3>

                        <p class="mt-3 leading-7 text-gray-400">
                            Tené toda la información de tus socios organizada,
                            actualizada y disponible cuando la necesites.
                        </p>

                    </div>


                    {{-- Card --}}
                    <div class="rounded-2xl border border-white/5 bg-gray-900 p-7 transition hover:-translate-y-1 hover:border-orange-500/30">

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-500/10">
                            <svg class="h-6 w-6 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-2.21 0-4 1.343-4 3s1.79 3 4 3 4 1.343 4 3-1.79 3-4 3m0-14v14m8-7a8 8 0 11-16 0 8 8 0 0116 0z" />
                            </svg>
                        </div>

                        <h3 class="mt-6 text-xl font-bold">
                            Membresías y pagos
                        </h3>

                        <p class="mt-3 leading-7 text-gray-400">
                            Administrá membresías, vencimientos y pagos desde
                            un mismo lugar.
                        </p>

                    </div>


                    {{-- Card --}}
                    <div class="rounded-2xl border border-white/5 bg-gray-900 p-7 transition hover:-translate-y-1 hover:border-orange-500/30">

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-500/10">
                            <svg class="h-6 w-6 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                        </div>

                        <h3 class="mt-6 text-xl font-bold">
                            Comunicación
                        </h3>

                        <p class="mt-3 leading-7 text-gray-400">
                            Mantené informados a tus socios sobre vencimientos,
                            pagos y novedades importantes.
                        </p>

                    </div>

                </div>

            </div>

        </section>


        {{-- =========================================================
            COMO FUNCIONA
        ========================================================== --}}
        <section id="como-funciona" class="py-24">

            <div class="mx-auto max-w-7xl px-6 lg:px-8">

                <div class="grid gap-16 lg:grid-cols-2 lg:items-center">

                    <div>

                        <span class="text-sm font-bold uppercase tracking-widest text-orange-500">
                            Cómo funciona
                        </span>

                        <h2 class="mt-4 text-3xl font-black tracking-tight sm:text-4xl">
                            Empezá a gestionar
                            <span class="text-orange-500">
                                sin complicaciones.
                            </span>
                        </h2>

                        <p class="mt-5 max-w-xl leading-7 text-gray-400">
                            CheGym está pensado para que tanto el gimnasio como
                            sus socios tengan una experiencia sencilla y clara.
                        </p>

                    </div>


                    <div class="space-y-8">

                        {{-- Step --}}
                        <div class="flex gap-5">

                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-orange-500 font-bold">
                                1
                            </div>

                            <div>
                                <h3 class="text-lg font-bold">
                                    Registrá tu gimnasio
                                </h3>

                                <p class="mt-2 text-gray-400">
                                    Creá la cuenta de tu gimnasio y configurá
                                    la información necesaria para comenzar.
                                </p>
                            </div>

                        </div>


                        {{-- Step --}}
                        <div class="flex gap-5">

                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-orange-500 font-bold">
                                2
                            </div>

                            <div>
                                <h3 class="text-lg font-bold">
                                    Administrá tus socios
                                </h3>

                                <p class="mt-2 text-gray-400">
                                    Registrá socios, creá membresías y mantené
                                    organizada toda la información.
                                </p>
                            </div>

                        </div>


                        {{-- Step --}}
                        <div class="flex gap-5">

                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-orange-500 font-bold">
                                3
                            </div>

                            <div>
                                <h3 class="text-lg font-bold">
                                    Dejá que CheGym haga el resto
                                </h3>

                                <p class="mt-2 text-gray-400">
                                    Controlá vencimientos, pagos y actividad
                                    desde tu panel de administración.
                                </p>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>


        {{-- =========================================================
            FUNCIONALIDADES
        ========================================================== --}}
        <section id="funcionalidades" class="bg-gray-900/50 py-24">

            <div class="mx-auto max-w-7xl px-6 lg:px-8">

                <div class="mx-auto max-w-2xl text-center">

                    <span class="text-sm font-bold uppercase tracking-widest text-orange-500">
                        Funcionalidades
                    </span>

                    <h2 class="mt-4 text-3xl font-black sm:text-4xl">
                        Todo lo que necesitás
                        <span class="text-gray-500">
                            en un solo lugar.
                        </span>
                    </h2>

                </div>


                <div class="mt-16 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">

                    @foreach ([
                        ['title' => 'Socios', 'description' => 'Administración de socios y sus datos.'],
                        ['title' => 'Membresías', 'description' => 'Planes, duración, precios y estado.'],
                        ['title' => 'Pagos', 'description' => 'Seguimiento de pagos y referencias.'],
                        ['title' => 'Notificaciones', 'description' => 'Avisos sobre vencimientos y novedades.'],
                        ['title' => 'Panel del gimnasio', 'description' => 'Información centralizada para administrar.'],
                        ['title' => 'Panel del socio', 'description' => 'Cada socio puede consultar su membresía.'],
                        ['title' => 'Pagos online', 'description' => 'Posibilidad de renovar una membresía.'],
                        ['title' => 'Información en tiempo real', 'description' => 'Consultá el estado de tus membresías.'],
                    ] as $feature)

                        <div class="rounded-xl border border-white/5 bg-gray-950 p-6 transition hover:border-orange-500/30">

                            <div class="mb-4 h-2 w-8 rounded-full bg-orange-500"></div>

                            <h3 class="font-bold">
                                {{ $feature['title'] }}
                            </h3>

                            <p class="mt-2 text-sm leading-6 text-gray-500">
                                {{ $feature['description'] }}
                            </p>

                        </div>

                    @endforeach

                </div>

            </div>

        </section>


        {{-- =========================================================
            CTA
        ========================================================== --}}
        <section class="relative overflow-hidden py-24">

            <div class="absolute inset-0 -z-10 bg-orange-500"></div>

            <div class="absolute -right-40 -top-40 h-96 w-96 rounded-full bg-white/10 blur-3xl"></div>

            <div class="mx-auto max-w-4xl px-6 text-center lg:px-8">

                <h2 class="text-4xl font-black tracking-tight text-white sm:text-5xl">
                    Tu gimnasio merece una gestión más simple.
                </h2>

                <p class="mx-auto mt-5 max-w-2xl text-lg leading-8 text-orange-100">
                    Centralizá la administración de tu gimnasio y ofrecé a tus
                    socios una experiencia moderna.
                </p>

                @if (Route::has('register'))
                    <div class="mt-10">
                        <a
                            href="{{ route('register') }}"
                            class="inline-flex items-center justify-center rounded-xl bg-gray-950 px-7 py-4 text-base font-bold text-white shadow-xl transition hover:bg-gray-900"
                        >
                            Crear mi cuenta
                        </a>
                    </div>
                @endif

            </div>

        </section>

    </main>


    {{-- =========================================================
        FOOTER
    ========================================================== --}}
    <footer class="border-t border-white/5 bg-gray-950">

        <div class="mx-auto max-w-7xl px-6 py-12 lg:px-8">

            <div class="flex flex-col gap-8 md:flex-row md:items-center md:justify-between">

                <div>

                    <a href="{{ url('/') }}" class="flex items-center gap-3">

                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-orange-500">
                            <svg
                                class="h-5 w-5 text-white"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M6.5 6.5v11M17.5 6.5v11M3 9.5v5M21 9.5v5M6.5 12h11"
                                />
                            </svg>
                        </div>

                        <span class="text-lg font-extrabold">
                            Che<span class="text-orange-500">Gym</span>
                        </span>

                    </a>

                    <p class="mt-3 max-w-md text-sm text-gray-500">
                        Gestión inteligente para gimnasios y una mejor experiencia
                        para sus socios.
                    </p>

                </div>


                <div class="text-sm text-gray-600">
                    © {{ date('Y') }} CheGym. Todos los derechos reservados.
                </div>

            </div>

        </div>

    </footer>

</body>
</html>
```
