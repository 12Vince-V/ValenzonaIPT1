<nav x-data="{ open: false }" class="bg-white border-b border-gray-200">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="text-lg font-semibold text-gray-900">
                        Library
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-6 sm:-my-px sm:ml-12 sm:flex">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center px-1 pt-1 text-sm {{ request()->routeIs('dashboard') ? 'text-gray-900 border-b-2 border-gray-900' : 'text-gray-600 hover:text-gray-900 border-b-2 border-transparent' }} transition">
                        Dashboard
                    </a>
                    <a href="{{ route('books.index') }}" class="inline-flex items-center px-1 pt-1 text-sm {{ request()->routeIs('books.*') ? 'text-gray-900 border-b-2 border-gray-900' : 'text-gray-600 hover:text-gray-900 border-b-2 border-transparent' }} transition">
                        Books
                    </a>
                    <a href="{{ route('members.index') }}" class="inline-flex items-center px-1 pt-1 text-sm {{ request()->routeIs('members.*') ? 'text-gray-900 border-b-2 border-gray-900' : 'text-gray-600 hover:text-gray-900 border-b-2 border-transparent' }} transition">
                        Members
                    </a>
                    <a href="{{ route('loans.index') }}" class="inline-flex items-center px-1 pt-1 text-sm {{ request()->routeIs('loans.*') ? 'text-gray-900 border-b-2 border-gray-900' : 'text-gray-600 hover:text-gray-900 border-b-2 border-transparent' }} transition">
                        Loans
                    </a>
                    <a href="{{ route('reports.index') }}" class="inline-flex items-center px-1 pt-1 text-sm {{ request()->routeIs('reports.*') ? 'text-gray-900 border-b-2 border-gray-900' : 'text-gray-600 hover:text-gray-900 border-b-2 border-transparent' }} transition">
                        Reports
                    </a>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center text-sm text-gray-700 hover:text-gray-900 transition">
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="ml-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="flex items-center sm:hidden">
                <button @click="open = ! open" class="text-gray-600 hover:text-gray-900 transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-gray-200">
        <div class="space-y-1 p-4">
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 text-sm {{ request()->routeIs('dashboard') ? 'text-gray-900 font-medium' : 'text-gray-600' }} hover:text-gray-900 transition">
                Dashboard
            </a>
            <a href="{{ route('books.index') }}" class="block px-3 py-2 text-sm {{ request()->routeIs('books.*') ? 'text-gray-900 font-medium' : 'text-gray-600' }} hover:text-gray-900 transition">
                Books
            </a>
            <a href="{{ route('members.index') }}" class="block px-3 py-2 text-sm {{ request()->routeIs('members.*') ? 'text-gray-900 font-medium' : 'text-gray-600' }} hover:text-gray-900 transition">
                Members
            </a>
            <a href="{{ route('loans.index') }}" class="block px-3 py-2 text-sm {{ request()->routeIs('loans.*') ? 'text-gray-900 font-medium' : 'text-gray-600' }} hover:text-gray-900 transition">
                Loans
            </a>
            <a href="{{ route('reports.index') }}" class="block px-3 py-2 text-sm {{ request()->routeIs('reports.*') ? 'text-gray-900 font-medium' : 'text-gray-600' }} hover:text-gray-900 transition">
                Reports
            </a>
        </div>

        <!-- Responsive Settings Options -->
        <div class="px-4 py-3 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
