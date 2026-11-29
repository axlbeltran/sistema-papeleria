<!DOCTYPE html>
<html
    lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    class="dark"
    data-navigation="left"
>

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <meta name="theme-color"
          content="#0f172a">

    <title>Sistema Papelería</title>

    <link
        rel="icon"
        type="image/svg+xml"
        href="{{ asset('branding/logo.svg') }}" 
    >

    <script src="{{ asset('js/appearance.js') }}"></script>

    <script src="{{ asset('js/navigation.js') }}"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link
        rel="stylesheet"
        href="{{ asset('css/navigation.css') }}"
    >

    <link
        rel="stylesheet"
        href="{{ asset('css/responsive-tables.css') }}"
    >

    <script
        src="{{ asset('js/responsive-tables.js') }}"
        defer
    ></script>
    

    <link rel="stylesheet" href="{{ asset('css/loading.css') }}">
    <script src="{{ asset('js/loading.js') }}" defer></script>

    <script src="{{ asset('js/sonidos.js') }}" defer></script>
    <script src="{{ asset('js/consulta-producto.js') }}" defer></script>
    @livewireStyles

</head>

<body class="font-sans antialiased text-slate-800 dark:text-slate-100">

    <div class="min-h-screen bg-slate-50 dark:bg-slate-950">

        @livewire('navigation-menu')

        <div class="app-content flex flex-col">

            <x-banner />

            @if (isset($header))

                <header class="border-b border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">

                    <div class="mx-auto max-w-[1600px] px-4 py-6 sm:px-8">

                        <div class="animar-aparicion">

                            {{ $header }}

                        </div>

                    </div>

                </header>

            @endif

            <main class="min-w-0 flex-1 animar-aparicion">

                {{ $slot }}

            </main>

            <footer class="mt-12 border-t border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">

                <div class="mx-auto flex max-w-[1600px] flex-col gap-2 px-5 py-5 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-8">

                    <span>

                        Sistema Gestor de Papelería
                        &copy; {{ date('Y') }}

                    </span>

                    <span>

                        Laravel · MySQL · Redis · Docker

                    </span>

                </div>

            </footer>

        </div>

    </div>

    @include('components.consulta-producto')
    @stack('modals')

    @include('components.loading-feedback')
    @livewireScripts

</body>

</html>