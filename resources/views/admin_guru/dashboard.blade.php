<x-layouts.guru title="Dashboard Guru">

    @php $user = auth()->user(); @endphp

    <!-- WELCOME -->
    <div x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)" x-show="show" x-transition
        class="rounded-3xl border border-indigo-500/20 bg-white dark:bg-[#08142c] p-5 lg:p-6 shadow-sm hover:shadow-[0_0_40px_rgba(99,102,241,.15)] hover:border-cyan-400/30 transition-all duration-500">
        <div class="flex flex-col xl:flex-row justify-between gap-5">
            <div>
                <h1 class="text-xl lg:text-2xl font-semibold text-slate-800 dark:text-white">
                    Selamat Datang,
                    <span class="bg-gradient-to-r from-purple-500 to-cyan-400 bg-clip-text text-transparent">
                        {{ $user->name }}!
                    </span> 👋
                </h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                    Kelola pembelajaran dan pantau perkembangan siswa.
                </p>
            </div>
            <div
                class="flex-shrink-0 rounded-2xl border border-indigo-500/20 bg-slate-50 dark:bg-slate-900 px-6 py-4 text-sm text-slate-600 dark:text-slate-300 hover:border-cyan-400/30 transition">
                📅 {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>
    </div>

    <!-- STATISTIK -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-6">
      @php
    $stats = [
        ['Total Materi', $totalMateri, '📖', 'from-blue-500 to-cyan-500'],
        ['Total Quiz',   $totalQuiz,   '📝', 'from-teal-500 to-emerald-500'],
        ['Total Siswa',  $totalSiswa,  '🎓', 'from-orange-400 to-yellow-500'],
    ];
@endphp

        @foreach($stats as $item)
            <div
                class="group rounded-2xl bg-white dark:bg-[#08142c] border border-indigo-500/20 p-5 hover:-translate-y-1 hover:border-cyan-400/40 hover:shadow-[0_0_25px_rgba(34,211,238,.15)] transition-all duration-300">
                <div class="flex items-center gap-4">
                    <div
                        class="w-12 h-12 rounded-2xl bg-gradient-to-r {{ $item[3] }} flex items-center justify-center text-xl text-white shadow-lg group-hover:scale-110 transition-all duration-300">
                        {{ $item[2] }}
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $item[0] }}</p>
                        <h2 class="text-2xl font-bold text-slate-900 dark:text-white leading-none mt-1">
                            {{ $item[1] }}
                        </h2>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- MENU UTAMA -->
    <h2 class="text-lg font-semibold text-slate-900 dark:text-white mt-8 mb-4">
        Menu Utama
    </h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
        @php
            $menus = [
                [
                    'label' => 'Kelola Materi',
                    'desc' => 'Buat dan kelola materi pembelajaran.',
                    'icon' => '📖',
                    'url' => url('admin_guru/materi'),
                ],
                [
                    'label' => 'Kelola Quiz',
                    'desc' => 'Buat dan kelola quiz untuk siswa.',
                    'icon' => '📝',
                    'url' => url('admin_guru/quiz'),
                ],
                [
                    'label' => 'Data Siswa',
                    'desc' => 'Lihat dan kelola data siswa.',
                    'icon' => '🎓',
                    'url' => url('admin_guru/data_siswa'),
                ],
            ];
        @endphp

        @foreach($menus as $menu)
            <a href="{{ $menu['url'] }}"
                class="group rounded-3xl border border-indigo-500/20 bg-white dark:bg-[#08142c] p-5 hover:-translate-y-2 hover:scale-[1.01] hover:border-cyan-400/40 hover:shadow-[0_0_35px_rgba(34,211,238,.12)] transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div
                            class="w-11 h-11 rounded-2xl bg-indigo-500/10 dark:bg-indigo-500/20 flex items-center justify-center text-2xl">
                            {{ $menu['icon'] }}
                        </div>
                        <div>
                            <h3 class="font-semibold text-slate-900 dark:text-white group-hover:text-cyan-400 transition">
                                {{ $menu['label'] }}
                            </h3>
                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">
                                {{ $menu['desc'] }}
                            </p>
                        </div>
                    </div>
                    <span
                        class="text-slate-400 group-hover:text-cyan-400 group-hover:translate-x-2 transition-all duration-300 text-lg flex-shrink-0">
                        →
                    </span>
                </div>
            </a>
        @endforeach
    </div>

    <!-- TIPS -->
    <div
        class="mt-8 rounded-3xl p-6 border border-purple-500/30 bg-gradient-to-r from-purple-500/10 to-indigo-500/10 hover:border-purple-400/50 transition-all duration-300">
        <div class="flex gap-4">
            <div class="w-10 h-10 flex-shrink-0 rounded-2xl bg-purple-600/20 flex items-center justify-center text-xl">
                💡
            </div>
            <div>
                <h3 class="font-semibold text-purple-400 dark:text-purple-400">Tips untuk Guru</h3>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Pastikan materi, video, studi kasus, dan quiz selalu diperbarui agar siswa mendapatkan pengalaman
                    belajar terbaik.
                </p>
            </div>
        </div>
    </div>

</x-layouts.guru>