<nav
    x-data="{ abierto: false }"
    class="border-b border-gray-200 bg-white"
>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 justify-between">
            <div class="flex">
                <div class="flex shrink-0 items-center">
                    <a
                        href="{{ route('dashboard') }}"
                        class="text-lg font-bold text-indigo-700"
                    >
                        Sistema de Papelería
                    </a>
                </div>

                <div class="hidden space-x-8 sm:ml-10 sm:flex">
                    <x-nav-link
                        href="{{ route('dashboard') }}"
                        :active="request()->routeIs('dashboard')"
                    >
                        Inicio
                    </x-nav-link>

                    <x-nav-link
                        href="{{ route('categorias.index') }}"
                        :active="request()->routeIs('categorias.*')"
                    >
                        Categorías
                    </x-nav-link>

                    <x-nav-link
                        href="{{ route('productos.index') }}"
                        :active="request()->routeIs('productos.*')"
                    >
                        Productos
                    </x-nav-link>

                    <x-nav-link
                        href="{{ route('proveedores.index') }}"
                        :active="request()->routeIs('proveedores.*')"
                    >
                        Proveedores
                    </x-nav-link>

                    <x-nav-link
                        href="{{ route('clientes.index') }}"
                        :active="request()->routeIs('clientes.*')"
                    >
                        Clientes
                    </x-nav-link>

                    <x-nav-link
                        href="{{ route('compras.index') }}"
                        :active="request()->routeIs('compras.*')"
                    >
                        Compras
                    </x-nav-link>

                    <x-nav-link
                        href="{{ route('ventas.index') }}"
                        :active="request()->routeIs('ventas.*')"
                    >
                        Ventas
                    </x-nav-link>
                </div>
            </div>

            <div class="hidden sm:ml-6 sm:flex sm:items-center">
                <div class="relative ml-3">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button
                                type="button"
                                class="flex items-center rounded-md bg-white px-3 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 hover:text-gray-900"
                            >
                                {{ Auth::user()->name }}

                                <svg
                                    class="ml-2 h-4 w-4"
                                    xmlns="http://www.w3.org/2000/svg"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke-width="1.5"
                                    stroke="currentColor"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="m19.5 8.25-7.5 7.5-7.5-7.5"
                                    />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link href="{{ route('profile.show') }}">
                                Perfil
                            </x-dropdown-link>

                            <div class="border-t border-gray-200"></div>

                            <form
                                method="POST"
                                action="{{ route('logout') }}"
                            >
                                @csrf

                                <x-dropdown-link
                                    href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); this.closest('form').submit();"
                                >
                                    Cerrar sesión
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            </div>

            <div class="-mr-2 flex items-center sm:hidden">
                <button
                    type="button"
                    @click="abierto = ! abierto"
                    class="inline-flex items-center justify-center rounded-md p-2 text-gray-400 transition hover:bg-gray-100 hover:text-gray-500"
                    aria-label="Abrir menú"
                >
                    <svg
                        class="h-6 w-6"
                        stroke="currentColor"
                        fill="none"
                        viewBox="0 0 24 24"
                    >
                        <path
                            :class="{ 'hidden': abierto, 'inline-flex': ! abierto }"
                            class="inline-flex"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"
                        />

                        <path
                            :class="{ 'hidden': ! abierto, 'inline-flex': abierto }"
                            class="hidden"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"
                        />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div
        x-show="abierto"
        x-transition
        class="sm:hidden"
    >
        <div class="space-y-1 pb-3 pt-2">
            <x-responsive-nav-link
                href="{{ route('dashboard') }}"
                :active="request()->routeIs('dashboard')"
            >
                Inicio
            </x-responsive-nav-link>

            <x-responsive-nav-link
                href="{{ route('categorias.index') }}"
                :active="request()->routeIs('categorias.*')"
            >
                Categorías
            </x-responsive-nav-link>

            <x-responsive-nav-link
                href="{{ route('productos.index') }}"
                :active="request()->routeIs('productos.*')"
            >
                Productos
            </x-responsive-nav-link>

            <x-responsive-nav-link
                href="{{ route('proveedores.index') }}"
                :active="request()->routeIs('proveedores.*')"
            >
                Proveedores
            </x-responsive-nav-link>

            <x-responsive-nav-link
                href="{{ route('clientes.index') }}"
                :active="request()->routeIs('clientes.*')"
            >
                Clientes
            </x-responsive-nav-link>

            <x-responsive-nav-link
                href="{{ route('compras.index') }}"
                :active="request()->routeIs('compras.*')"
            >
                Compras
            </x-responsive-nav-link>

            <x-responsive-nav-link
                href="{{ route('ventas.index') }}"
                :active="request()->routeIs('ventas.*')"
            >
                Ventas
            </x-responsive-nav-link>
        </div>

        <div class="border-t border-gray-200 pb-1 pt-4">
            <div class="px-4">
                <div class="text-base font-medium text-gray-800">
                    {{ Auth::user()->name }}
                </div>

                <div class="text-sm font-medium text-gray-500">
                    {{ Auth::user()->email }}
                </div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link href="{{ route('profile.show') }}">
                    Perfil
                </x-responsive-nav-link>

                <form
                    method="POST"
                    action="{{ route('logout') }}"
                >
                    @csrf

                    <x-responsive-nav-link
                        href="{{ route('logout') }}"
                        onclick="event.preventDefault(); this.closest('form').submit();"
                    >
                        Cerrar sesión
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>