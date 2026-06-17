<x-layouts.siswa title="Kelola Materi" subtitle="Jelajahi semua materi pembelajaran 📚">

    @php $user = auth()->user(); @endphp

    {{-- HEADER + SEARCH --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">

        <div>
            <h1 class="text-xl font-bold text-slate-900 dark:text-white">Semua Materi</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">
                {{ $materis->total() }} materi tersedia untuk kamu
            </p>
        </div>

        {{-- SEARCH --}}
        <form method="GET" action="{{ route('siswa.materi') }}" class="flex items-center gap-2 w-full sm:w-auto">
            <div class="relative flex-1 sm:w-64">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">🔍</span>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari materi..."
                    class="w-full pl-9 pr-4 py-2.5 text-sm rounded-xl
                           bg-white dark:bg-[#08142c]
                           border border-slate-200 dark:border-indigo-500/20
                           text-slate-800 dark:text-white
                           placeholder-slate-400
                           focus:outline-none focus:border-indigo-400 dark:focus:border-cyan-400/50
                           focus:ring-2 focus:ring-indigo-400/20 dark:focus:ring-cyan-400/10
                           transition"
                >
            </div>
            <button type="submit"
                class="px-4 py-2.5 text-sm font-medium rounded-xl
                       bg-gradient-to-r from-indigo-600 to-purple-600
                       text-white hover:opacity-90 hover:scale-105
                       transition-all duration-200 shadow-md shadow-indigo-500/20 whitespace-nowrap">
                Cari
            </button>
            @if(request('search'))
                <a href="{{ route('siswa.materi') }}"
                    class="px-3 py-2.5 text-sm rounded-xl border border-slate-200 dark:border-slate-700
                           text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800
                           transition whitespace-nowrap">
                    ✕ Reset
                </a>
            @endif
        </form>

    </div>

    {{-- FILTER BADGE --}}
    @if(request('search'))
        <div class="mb-4 flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400">
            <span>Hasil pencarian untuk:</span>
            <span class="px-3 py-1 rounded-full bg-indigo-500/10 text-indigo-400 font-medium">
                "{{ request('search') }}"
            </span>
        </div>
    @endif

    {{-- GRID MATERI --}}
    @if($materis->isEmpty())
        <div class="rounded-2xl border border-indigo-500/10 bg-white dark:bg-[#08142c] p-12 text-center">
            <div class="text-5xl mb-3">📭</div>
            <h3 class="font-semibold text-slate-700 dark:text-white">Materi tidak ditemukan</h3>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                Coba kata kunci lain atau tunggu materi baru dari guru.
            </p>
            @if(request('search'))
                <a href="{{ route('siswa.materi') }}"
                    class="inline-block mt-4 px-4 py-2 text-sm font-medium rounded-xl
                           bg-gradient-to-r from-indigo-600 to-purple-600 text-white
                           hover:opacity-90 transition">
                    Lihat Semua Materi
                </a>
            @endif
        </div>

    @else

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">

            @foreach($materis as $materi)
                @php
                    $progress = $materi->progressSiswa->first();
                    $pct      = $progress ? (int) $progress->progress : 0;
                    $status   = $progress ? $progress->status : 'belum';

                    $isSelesai = $status === 'selesai';
                    $isAktif   = !$isSelesai && $pct > 0;

                    if ($isSelesai) {
                        $badgeClass  = 'bg-emerald-500/10 text-emerald-400';
                        $badgeLabel  = '✅ Selesai';
                        $barClass    = 'from-emerald-400 to-cyan-400';
                        $pctColor    = 'text-emerald-400';
                        $borderClass = 'border-emerald-500/20 hover:border-emerald-400/40';
                        $shadowClass = 'hover:shadow-[0_0_25px_rgba(52,211,153,.12)]';
                        $titleHover  = 'group-hover:text-emerald-400';
                        $xpColor     = 'text-emerald-400';
                        $btnClass    = 'text-emerald-400 border-emerald-400/30 hover:bg-emerald-400/10';
                        $btnLabel    = 'Ulangi Materi';
                    } elseif ($isAktif) {
                        $badgeClass  = 'bg-cyan-500/10 text-cyan-400';
                        $badgeLabel  = '▶ Sedang Dipelajari';
                        $barClass    = 'from-indigo-400 to-cyan-400';
                        $pctColor    = 'text-cyan-400';
                        $borderClass = 'border-indigo-500/20 hover:border-cyan-400/40';
                        $shadowClass = 'hover:shadow-[0_0_25px_rgba(34,211,238,.12)]';
                        $titleHover  = 'group-hover:text-cyan-400';
                        $xpColor     = 'text-cyan-400';
                        $btnClass    = 'text-cyan-400 border-cyan-400/30 hover:bg-cyan-400/10';
                        $btnLabel    = 'Lanjutkan →';
                    } else {
                        $badgeClass  = 'bg-purple-500/10 text-purple-400';
                        $badgeLabel  = '📖 Belum Dimulai';
                        $barClass    = 'from-purple-400 to-indigo-400';
                        $pctColor    = 'text-purple-400';
                        $borderClass = 'border-purple-500/20 hover:border-purple-400/40';
                        $shadowClass = 'hover:shadow-[0_0_25px_rgba(168,85,247,.12)]';
                        $titleHover  = 'group-hover:text-purple-400';
                        $xpColor     = 'text-purple-400';
                        $btnClass    = 'text-purple-400 border-purple-400/30 hover:bg-purple-400/10';
                        $btnLabel    = 'Mulai Belajar →';
                    }
                @endphp

                <div class="group relative rounded-2xl border {{ $borderClass }} {{ $shadowClass }}
                            bg-white dark:bg-[#08142c] p-5
                            hover:-translate-y-1 hover:scale-[1.01]
                            transition-all duration-300 flex flex-col">

                    {{-- TOP ROW --}}
                    <div class="flex items-start justify-between gap-2 mb-3">
                        <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $badgeClass }}">
                            {{ $badgeLabel }}
                        </span>
                        <span class="text-xs font-semibold {{ $xpColor }} whitespace-nowrap">
                            ⚡ {{ $materi->total_xp }} XP
                        </span>
                    </div>

                    {{-- JUDUL --}}
                    <h3 class="font-bold text-sm text-slate-900 dark:text-white {{ $titleHover }} transition leading-snug">
                        {{ $materi->judul }}
                    </h3>

                    {{-- GURU & KELAS --}}
                    <div class="flex items-center gap-3 mt-2 text-xs text-slate-500 dark:text-slate-400">
                        @if($materi->guru)
                            <span class="flex items-center gap-1">
                                👤 {{ $materi->guru->name }}
                            </span>
                        @endif
                        @if($materi->kelas)
                            <span class="flex items-center gap-1">
                                🏫 {{ $materi->kelas }}
                            </span>
                        @endif
                    </div>

                    {{-- DESKRIPSI --}}
                    <p class="mt-2 text-xs text-slate-500 dark:text-slate-400 line-clamp-2 flex-1">
                        {{ $materi->deskripsi ?? 'Tidak ada deskripsi.' }}
                    </p>

                    {{-- PROGRESS BAR --}}
                    <div class="mt-4">
                        <div class="flex justify-between text-xs mb-1.5">
                            <span class="text-slate-500 dark:text-slate-400">Progress</span>
                            <span class="{{ $pctColor }} font-medium">{{ $pct }}%</span>
                        </div>
                        <div class="h-1.5 rounded-full bg-slate-200 dark:bg-slate-800 overflow-hidden">
                            <div class="h-full rounded-full bg-gradient-to-r {{ $barClass }}
                                        transition-all duration-700"
                                 style="width: {{ $pct }}%">
                            </div>
                        </div>
                    </div>

                    {{-- TOMBOL --}}
                    <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-800">
                        <a href="{{ url('siswa/materi/' . $materi->id) }}"
                            class="inline-flex items-center gap-1.5 text-xs font-semibold
                                   px-3 py-2 rounded-lg border {{ $btnClass }}
                                   transition-all duration-200">
                            {{ $btnLabel }}
                        </a>
                    </div>

                </div>

            @endforeach

        </div>

        {{-- PAGINATION --}}
        @if($materis->hasPages())
            <div class="mt-6 flex justify-center">
                <div class="flex items-center gap-1">
                    {{-- Previous --}}
                    @if($materis->onFirstPage())
                        <span class="px-3 py-2 text-sm rounded-lg text-slate-400 cursor-not-allowed">← Prev</span>
                    @else
                        <a href="{{ $materis->previousPageUrl() }}"
                            class="px-3 py-2 text-sm rounded-lg text-slate-600 dark:text-slate-300
                                   hover:bg-indigo-500/10 hover:text-indigo-400 transition">
                            ← Prev
                        </a>
                    @endif

                    {{-- Page Numbers --}}
                    @foreach($materis->getUrlRange(1, $materis->lastPage()) as $page => $url)
                        @if($page == $materis->currentPage())
                            <span class="px-3 py-2 text-sm rounded-lg font-semibold
                                         bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                                class="px-3 py-2 text-sm rounded-lg text-slate-600 dark:text-slate-300
                                       hover:bg-indigo-500/10 hover:text-indigo-400 transition">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach

                    {{-- Next --}}
                    @if($materis->hasMorePages())
                        <a href="{{ $materis->nextPageUrl() }}"
                            class="px-3 py-2 text-sm rounded-lg text-slate-600 dark:text-slate-300
                                   hover:bg-indigo-500/10 hover:text-indigo-400 transition">
                            Next →
                        </a>
                    @else
                        <span class="px-3 py-2 text-sm rounded-lg text-slate-400 cursor-not-allowed">Next →</span>
                    @endif
                </div>
            </div>
        @endif

    @endif

</x-layouts.siswa>