@props(['title' => 'Dashboard Guru'])

@php $user = auth()->user(); @endphp

<header class="
    sticky top-0 z-30 h-20 px-4 lg:px-8
    border-b border-slate-200 dark:border-indigo-500/20
    bg-white/80 dark:bg-[#071327]/80
    backdrop-blur-xl
    flex items-center justify-between
">
    <!-- LEFT -->
    <div class="flex items-center gap-3">
        <!-- MOBILE TOGGLE -->
        <button
            @click="sidebarOpen = true"
            class="lg:hidden w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-white"
        >
            ☰
        </button>
        <div>
            <h2 class="text-lg lg:text-xl font-bold text-slate-800 dark:text-white">
                {{ $title }}
            </h2>
        </div>
    </div>

    <!-- RIGHT -->
    <div class="flex items-center gap-3">

        <!-- DARK MODE -->
        <button
            @click="toggleTheme()"
            class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center hover:scale-105 transition"
        >
            <span x-show="!darkMode">🌙</span>
            <span x-show="darkMode">☀️</span>
        </button>

        <!-- PROFILE DROPDOWN -->
        <div x-data="{ open: false }" class="relative">

            <button
                @click="open = !open"
                class="flex items-center gap-3 hover:bg-slate-100 dark:hover:bg-slate-800 px-2 py-2 rounded-xl transition"
            >
                <!-- AVATAR -->
                @if($user->foto)
                    <img
                        src="{{ asset('build/assets/' . $user->foto) }}"
                        alt="{{ $user->name }}"
                        class="w-10 h-10 rounded-full border-2 border-indigo-500/40 object-cover"
                    >
                @else
                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-indigo-500 to-purple-500 text-white flex items-center justify-center font-semibold text-sm">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                @endif

                <!-- USER INFO -->
                <div class="hidden md:block text-left">
                    <div class="font-semibold text-sm text-slate-800 dark:text-white">
                        {{ $user->name }}
                    </div>
                    <div class="text-xs text-slate-500">
                        {{ $user->role == 1 ? 'Guru' : 'Siswa' }}
                    </div>
                </div>
            </button>

            <!-- DROPDOWN -->
            <div
                x-show="open"
                @click.outside="open = false"
                x-transition
                x-cloak
                class="absolute right-0 mt-3 w-56 rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-[#08142c] shadow-2xl overflow-hidden z-50"
            >
               <a href="{{ route('guru.profil') }}"
                 class="block px-4 py-3 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                    Lihat Profil
                </a>

                <a href="{{ route('guru.profil.edit') }}"
                    class="block px-4 py-3 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                    Edit Profil
                </a>
                <div class="border-t border-slate-100 dark:border-slate-700"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="flex items-center gap-3 w-full px-4 py-3 text-sm text-red-500 hover:bg-red-50 dark:hover:bg-red-900/10 transition">
                        Logout
                    </button>
                </form>
            </div>

        </div>
    </div>
</header>