<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="
        fixed lg:sticky lg:top-0
        z-50 lg:translate-x-0
        transition-all duration-300
        w-56 min-h-screen
        border-r border-slate-200 dark:border-indigo-500/20
        bg-white dark:bg-[#071327]
        flex flex-col
    ">
    <!-- LOGO -->
    <div class="h-20 flex items-center px-6 border-b border-slate-200 dark:border-indigo-500/20">
        <h1 class="font-bold text-xl tracking-tight">
            <span class="bg-gradient-to-r from-purple-500 via-indigo-500 to-cyan-500 bg-clip-text text-transparent">
                CodeQuest
            </span>
            <span class="text-slate-400">_RPL</span>
        </h1>
    </div>

    <!-- MENU -->
    <nav class="flex-1 px-4 py-5 space-y-1 overflow-y-auto">

        @php
            $menus = [
                ['route' => 'guru.dashboard', 'label' => 'Dashboard'],
                ['route' => 'guru.materi', 'label' => 'Kelola Materi'],
                ['route' => 'guru.quiz', 'label' => 'Quiz'],
                ['route' => 'guru.data_siswa', 'label' => 'Data Siswa'],
            ];
        @endphp

        @foreach($menus as $menu)
            @if(request()->routeIs($menu['route']))
                {{-- AKTIF --}}
                <a href="{{ route($menu['route']) }}" class="
                                                                                                                    flex items-center gap-3
                                                                                                                    px-4 py-3 rounded-2xl
                                                                                                                    bg-gradient-to-r from-indigo-600 to-purple-600
                                                                                                                    text-white font-medium
                                                                                                                    shadow-lg shadow-indigo-500/20
                                                                                                                ">
                    {{ $menu['label'] }}
                </a>
            @else
                {{-- NON-AKTIF --}}
                <a href="{{ route($menu['route']) }}" class="
                                                                                                                    flex items-center gap-3
                                                                                                                    px-4 py-3 rounded-2xl
                                                                                                                    text-slate-600 dark:text-slate-300
                                                                                                                    hover:bg-slate-100 dark:hover:bg-[#08142c]
                                                                                                                    hover:text-indigo-500 dark:hover:text-indigo-400
                                                                                                                    transition-colors duration-300
                                                                                                                ">
                    {{ $menu['label'] }}
                </a>
            @endif
        @endforeach



    </nav>
</aside>