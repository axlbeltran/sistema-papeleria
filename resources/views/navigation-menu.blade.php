<nav
    x-data="{
        menuMovil: false,
        perfilAbierto: false,
        posicion: window.PapeleriaNavigation.get(),

        cambiarPosicion() {
            window.PapeleriaNavigation.toggle();
            this.posicion = window.PapeleriaNavigation.get();
            this.menuMovil = false;
        }
    }"
    @navigation-changed.window="posicion = $event.detail.posicion"
    @keydown.escape.window="menuMovil = false; perfilAbierto = false"
    class="app-navigation"
>

    @php
        $enlaces = [
            ['ruta' => 'dashboard', 'activo' => 'dashboard', 'texto' => 'Inicio', 'icono' => 'home'],
            ['ruta' => 'categorias.index', 'activo' => 'categorias.*', 'texto' => 'Categorías', 'icono' => 'category'],
            ['ruta' => 'productos.index', 'activo' => 'productos.*', 'texto' => 'Productos', 'icono' => 'package'],
            ['ruta' => 'proveedores.index', 'activo' => 'proveedores.*', 'texto' => 'Proveedores', 'icono' => 'truck'],
            ['ruta' => 'clientes.index', 'activo' => 'clientes.*', 'texto' => 'Clientes', 'icono' => 'users'],
            ['ruta' => 'compras.index', 'activo' => 'compras.*', 'texto' => 'Compras', 'icono' => 'cart'],
            ['ruta' => 'caja.index', 'activo' => 'caja.*', 'texto' => 'Caja', 'icono' => 'card'],
            ['ruta' => 'ventas.index', 'activo' => 'ventas.*', 'texto' => 'Ventas', 'icono' => 'card'],
        ];
    @endphp

    <aside class="app-sidebar fixed inset-y-0 left-0 z-50 w-64 flex-col border-r border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">

        <div class="flex h-20 shrink-0 items-center border-b border-slate-200 px-5 dark:border-slate-800">

            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">

                <img
                    src="{{ asset('branding/logo.svg') }}"
                    alt="Papelería"
                    class="h-11 w-11 rounded-xl"
                >

                <div>
                    <p class="font-bold text-slate-900 dark:text-white">
                        Papelería
                    </p>

                    <p class="text-xs text-slate-500">
                        Sistema gestor
                    </p>
                </div>

            </a>

        </div>

        <div class="flex-1 overflow-y-auto p-4">

            <p class="mb-4 px-3 text-[10px] font-bold uppercase tracking-widest text-slate-500">
                Navegación
            </p>

            <div class="space-y-1">

                @foreach ($enlaces as $enlace)

                    <a
                        href="{{ route($enlace['ruta']) }}"
                        @if(request()->routeIs($enlace['activo']))
                            aria-current="page"
                        @endif
                        class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
                        {{ request()->routeIs($enlace['activo'])
                            ? 'bg-blue-600 text-white shadow-sm'
                            : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800'
                        }}"
                    >

                        <x-icon :name="$enlace['icono']" />

                        {{ $enlace['texto'] }}

                    </a>

                @endforeach

            </div>

            <div class="mt-8 rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-700 dark:bg-slate-800">

                <div class="flex items-center gap-3">

                    <x-icon name="bolt" class="h-6 w-6 text-emerald-500" />

                    <div>

                        <p class="text-sm font-bold">
                            Punto de venta
                        </p>

                        <p class="text-xs text-slate-500">
                            Acceso rápido
                        </p>

                    </div>

                </div>

                <a
                    href="{{ route('ventas.create') }}"
                    class="mt-4 flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-3 py-3 text-xs font-semibold text-white hover:bg-emerald-700"
                >

                    <x-icon name="plus" class="h-4 w-4" />

                    Registrar venta

                </a>

            </div>

        </div>

        <div class="border-t border-slate-200 p-4 dark:border-slate-800">

            <a
                href="{{ route('profile.show') }}"
                class="flex items-center gap-3 rounded-xl p-2 hover:bg-slate-100 dark:hover:bg-slate-800"
            >

                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-600 font-bold text-white">

                    {{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}

                </div>

                <div class="min-w-0 flex-1">

                    <p class="truncate text-sm font-semibold">
                        {{ Auth::user()->name }}
                    </p>

                    <p class="truncate text-xs text-slate-500">
                        {{ Auth::user()->email }}
                    </p>

                </div>

                <x-icon name="settings" class="text-slate-500" />

            </a>

        </div>

    </aside>

    <header class="app-topbar fixed top-0 right-0 left-0 z-40 border-b border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">

        <div class="flex h-20 items-center justify-between gap-2 px-3 sm:px-6">

            <div class="flex min-w-0 items-center gap-3">

                <button
                    type="button"
                    @click="menuMovil = !menuMovil"
                    :aria-expanded="menuMovil"
                    aria-label="Abrir menú"
                    class="rounded-xl bg-slate-100 p-2.5 text-slate-600 dark:bg-slate-800 dark:text-slate-300 lg:hidden"
                >

                    <x-icon name="menu" />

                </button>

                <a href="{{ route('dashboard') }}" class="app-top-brand items-center gap-3">

                    <img
                        src="{{ asset('branding/logo.svg') }}"
                        alt="Papelería"
                        class="h-10 w-10 rounded-xl"
                    >

                    <span class="hidden font-bold sm:block">
                        Papelería
                    </span>

                </a>

                <div class="hidden xl:block">

                    <p class="text-sm font-semibold">
                        Sistema Gestor
                    </p>

                    <p class="text-xs text-slate-500">
                        Panel administrativo
                    </p>

                </div>

            </div>

            <div class="flex shrink-0 items-center gap-2">

                <a
                    href="{{ route('compras.create') }}"
                    title="Registrar compra"
                    aria-label="Registrar compra"
                    class="hidden items-center gap-2 rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-medium hover:bg-slate-100 dark:border-slate-700 dark:hover:bg-slate-800 md:flex"
                >

                    <x-icon name="cart" />

                    <span class="hidden 2xl:inline">
                        Compra
                    </span>

                </a>

                <a
                    href="{{ route('ventas.create') }}"
                    title="Nueva venta"
                    aria-label="Nueva venta"
                    class="hidden items-center gap-2 rounded-xl bg-emerald-600 px-3 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700 sm:flex"
                >

                    <x-icon name="plus" />

                    <span class="hidden xl:inline">
                        Nueva venta
                    </span>

                </a>

                <button
                    type="button"
                    @click="cambiarPosicion()"
                    :title="posicion === 'left' ? 'Cambiar a menú superior' : 'Cambiar a menú lateral'"
                    :aria-label="posicion === 'left' ? 'Cambiar a menú superior' : 'Cambiar a menú lateral'"
                    class="rounded-xl border border-slate-200 p-2.5 text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800"
                >

                    <span x-show="posicion === 'left'">
                        <x-icon name="panel-top" />
                    </span>

                    <span x-show="posicion === 'top'" x-cloak>
                        <x-icon name="panel-left" />
                    </span>

                </button>

                <button type="button" data-consulta-abrir title="Consultar producto" aria-label="Consultar producto" class="rounded-xl border border-slate-200 p-2.5 dark:border-slate-700">
                    <x-icon name="barcode" />
                </button>
                <button type="button" data-sonido-toggle aria-label="Activar o desactivar sonidos" aria-pressed="true" title="Sonidos" class="rounded-xl border border-slate-200 p-2.5 dark:border-slate-700">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 5 6 9H3v6h3l5 4z"/><g data-sonido-on><path d="M15 9a4 4 0 0 1 0 6M18 6a8 8 0 0 1 0 12"/></g><g data-sonido-off style="display:none"><path d="m16 9 6 6m0-6-6 6"/></g></svg>
                </button>
                <x-appearance-switcher />

                <div
                    class="relative"
                    @click.outside="perfilAbierto = false"
                >

                    <button
                        type="button"
                        @click="perfilAbierto = !perfilAbierto"
                        :aria-expanded="perfilAbierto"
                        aria-label="Menú de usuario"
                        class="flex items-center gap-2 rounded-xl border border-slate-200 p-1.5 dark:border-slate-700"
                    >

                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-600 text-sm font-bold text-white">

                            {{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}

                        </div>

                        <span class="hidden xl:block text-sm font-medium">

                            {{ Auth::user()->name }}

                        </span>

                        <x-icon name="chevron-down" class="hidden h-4 w-4 xl:block" />

                    </button>

                    <div
                        x-show="perfilAbierto"
                        x-transition
                        x-cloak
                        class="absolute right-0 mt-3 w-64 rounded-2xl border border-slate-200 bg-white shadow-xl dark:border-slate-700 dark:bg-slate-900"
                    >

                        <div class="border-b border-slate-200 p-4 dark:border-slate-700">

                            <p class="truncate text-sm font-bold">

                                {{ Auth::user()->name }}

                            </p>

                            <p class="truncate text-xs text-slate-500">

                                {{ Auth::user()->email }}

                            </p>

                        </div>

                        <div class="space-y-1 p-2">

                            <a
                                href="{{ route('profile.show') }}"
                                class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm hover:bg-slate-100 dark:hover:bg-slate-800"
                            >

                                <x-icon name="user" />

                                Perfil y seguridad

                            </a>

                            <button
                                type="button"
                                @click="cambiarPosicion()"
                                class="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-left text-sm hover:bg-slate-100 dark:hover:bg-slate-800"
                            >

                                <x-icon name="panel-top" />

                                Cambiar navegación

                            </button>

                            <form method="POST" action="{{ route('logout') }}">

                                @csrf

                                <button
                                    type="submit"
                                    class="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-left text-sm font-medium text-red-600 hover:bg-red-50"
                                >

                                    <x-icon name="logout" />

                                    Cerrar sesión

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="app-horizontal-menu overflow-x-auto border-t border-slate-200 px-3 dark:border-slate-800">

            <div class="flex h-16 w-max min-w-full items-center gap-2 lg:justify-center">

                @foreach ($enlaces as $enlace)

                    <a
                        href="{{ route($enlace['ruta']) }}"
                        @if(request()->routeIs($enlace['activo']))
                            aria-current="page"
                        @endif
                        class="flex shrink-0 items-center gap-2 whitespace-nowrap rounded-xl px-4 py-3 text-sm font-medium transition
                        {{ request()->routeIs($enlace['activo'])
                            ? 'bg-blue-600 text-white'
                            : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800'
                        }}"
                    >

                        <x-icon :name="$enlace['icono']" />

                        {{ $enlace['texto'] }}

                    </a>

                @endforeach

            </div>

        </div>

    </header>

    <div
        x-show="menuMovil"
        x-transition.opacity
        x-cloak
        @click="menuMovil = false"
        class="fixed inset-0 z-[60] bg-slate-950/60 backdrop-blur-sm lg:hidden"
    ></div>

    <aside
        x-show="menuMovil"
        x-transition
        x-cloak
        class="fixed inset-y-0 left-0 z-[70] w-72 max-w-[85vw] overflow-y-auto border-r border-slate-200 bg-white p-4 shadow-2xl dark:border-slate-700 dark:bg-slate-900 lg:hidden"
    >

        <div class="flex items-center justify-between gap-3">

            <div class="flex items-center gap-3">

                <img
                    src="{{ asset('branding/logo.svg') }}"
                    alt="Papelería"
                    class="h-11 w-11 rounded-xl"
                >

                <div>

                    <p class="font-bold">
                        Papelería
                    </p>

                    <p class="text-xs text-slate-500">
                        Sistema gestor
                    </p>

                </div>

            </div>

            <button
                type="button"
                @click="menuMovil = false"
                aria-label="Cerrar menú"
                class="rounded-xl bg-slate-100 p-2 dark:bg-slate-800"
            >

                <x-icon name="close" />

            </button>

        </div>

        <div class="mt-8 space-y-1">

            @foreach ($enlaces as $enlace)

                <a
                    href="{{ route($enlace['ruta']) }}"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium
                    {{ request()->routeIs($enlace['activo'])
                        ? 'bg-blue-600 text-white'
                        : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800'
                    }}"
                >

                    <x-icon :name="$enlace['icono']" />

                    {{ $enlace['texto'] }}

                </a>

            @endforeach

        </div>

        <div class="mt-6 space-y-3 border-t border-slate-200 pt-6 dark:border-slate-700">

            <a
                href="{{ route('ventas.create') }}"
                class="flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white"
            >

                <x-icon name="plus" />

                Nueva venta

            </a>

            <a
                href="{{ route('compras.create') }}"
                class="flex items-center justify-center gap-2 rounded-xl border border-slate-200 px-4 py-3 text-sm font-medium dark:border-slate-700"
            >

                <x-icon name="cart" />

                Nueva compra

            </a>

        </div>

    </aside>

</nav>