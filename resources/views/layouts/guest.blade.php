<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <meta name="theme-color"
          content="#0f172a">

    <title>Sistema Papelería | Acceso</title>

    <link rel="icon"
          type="image/svg+xml"
          href="{{ asset('branding/logo.svg') }}">

    <script src="{{ asset('js/appearance.js') }}"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="{{ asset('css/loading.css') }}">
    <script src="{{ asset('js/loading.js') }}" defer></script>

    @livewireStyles

</head>

<body class="antialiased bg-slate-100 dark:bg-slate-950">

    <div class="fixed right-4 top-4 z-50">

        <x-appearance-switcher />

    </div>

    <div class="font-sans text-slate-900 dark:text-white">

        {{ $slot }}

    </div>

    @include('components.loading-feedback')
    @livewireScripts

</body>

</html>