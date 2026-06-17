<x-layouts.siswa title="Dashboard Siswa" subtitle="Selamat belajar 🚀">

    @php $user = auth()->user(); @endphp

    <!-- HERO -->
    <div
        x-data="{ show: false }"
        x-init="setTimeout(() => show = true, 100)"
        x-show="show"
        x-transition
        class="rounded-3xl border border-indigo-500/20 bg-white dark:bg-[#08142c] p-5 lg:p-6 shadow-sm
               hover:shadow-[0_0_40px_rgba(99,102,241,.15)] hover:border-cyan-400/30 transition-all duration-500"
    >
        <div class="grid lg:grid-cols-3 gap-5">

            <!-- LEFT -->
            <div class="lg:col-span-2">
                <h1 class="text-xl lg:text-2xl font-bold text-slate-900 dark:text-white">
                    Halo, <span class="bg-gradient-to-r from-purple-500 to-cyan-400 bg-clip-text text-transparent">
                        {{ explode(' ', $user->name)[0] }}
                    </span> 👋
                </h1>
                <p class="mt-2 text-slate-500 dark:text-slate-400 text-sm">
                    Selamat datang kembali di CodeQuest. Terus tingkatkan kemampuan pemrogramanmu.
                </p>

                <!-- LEVEL BAR -->
                <div class="mt-5">
                    <div class="flex justify-between mb-2 text-sm">
                        <span class="font-semibold text-slate-900 dark:text-white">
                            Level {{ $level }} — {{ $levelLabel }}
                        </span>
                        <span class="text-cyan-400 font-medium">
                            {{ $xpDiLevel }} / {{ $xpUntukNaik }} XP
                        </span>
                    </div>
                    <div class="h-3 rounded-full bg-slate-200 dark:bg-slate-800 overflow-hidden">
                        @php $barWidth = min(100, round(($xpDiLevel / $xpUntukNaik) * 100)); @endphp
                        <div class="h-full rounded-full bg-gradient-to-r from-purple-500 via-indigo-500 to-cyan-400 transition-all duration-700"
                             style="width: {{ $barWidth }}%">
                        </div>
                    </div>
                    <p class="mt-1.5 text-xs text-slate-400">
                        {{ $xpUntukNaik - $xpDiLevel }} XP lagi untuk naik ke Level {{ $level + 1 }}
                    </p>
                </div>
            </div>

            <!-- XP CARD -->
            <div class="rounded-2xl bg-slate-50 dark:bg-slate-900 p-5 border border-transparent
                        hover:border-cyan-400/20 transition-all flex flex-col justify-center">
                <div class="text-slate-500 dark:text-slate-400 text-sm">Total XP Terkumpul</div>
                <div class="text-4xl font-bold text-cyan-400 mt-2">{{ $totalXp }}</div>
                <div class="mt-2 text-xs text-slate-500 dark:text-slate-400">Terus semangat belajar 🚀</div>
                <div class="mt-3 px-3 py-1.5 rounded-xl bg-indigo-500/10 inline-flex items-center gap-2 w-fit">
                    <span class="text-indigo-400 text-xs font-semibold">⭐ Level {{ $level }}</span>
                    <span class="text-slate-500 dark:text-slate-400 text-xs">{{ $levelLabel }}</span>
                </div>
            </div>

        </div>
    </div>

    <!-- STATISTIK CARDS — 4 card -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-6">

        <!-- Modul Selesai -->
        <div class="group rounded-2xl bg-white dark:bg-[#08142c] border border-indigo-500/20 p-5
                    hover:-translate-y-2 hover:border-cyan-400/40 hover:shadow-[0_0_25px_rgba(34,211,238,.15)]
                    transition-all duration-300">
            <div class="text-3xl mb-3 group-hover:scale-110 transition-all duration-300">📚</div>
            <h3 class="text-2xl font-bold text-slate-900 dark:text-white">{{ $modulSelesai }}</h3>
            <p class="text-slate-500 dark:text-slate-400 text-sm mt-0.5">Modul Selesai</p>
        </div>

        <!-- Total XP -->
        <div class="group rounded-2xl bg-white dark:bg-[#08142c] border border-indigo-500/20 p-5
                    hover:-translate-y-2 hover:border-cyan-400/40 hover:shadow-[0_0_25px_rgba(34,211,238,.15)]
                    transition-all duration-300">
            <div class="text-3xl mb-3 group-hover:scale-110 transition-all duration-300">⚡</div>
            <h3 class="text-2xl font-bold text-cyan-400">{{ $totalXp }}</h3>
            <p class="text-slate-500 dark:text-slate-400 text-sm mt-0.5">Total XP</p>
        </div>

        <!-- Quiz Dikerjakan -->
        <div class="group rounded-2xl bg-white dark:bg-[#08142c] border border-indigo-500/20 p-5
                    hover:-translate-y-2 hover:border-cyan-400/40 hover:shadow-[0_0_25px_rgba(34,211,238,.15)]
                    transition-all duration-300">
            <div class="text-3xl mb-3 group-hover:scale-110 transition-all duration-300">📝</div>
            <h3 class="text-2xl font-bold text-slate-900 dark:text-white">{{ $quizDikerjakan }}</h3>
            <p class="text-slate-500 dark:text-slate-400 text-sm mt-0.5">Quiz Dikerjakan</p>
        </div>

        <!-- Modul Tersedia — card baru -->
        <div class="group rounded-2xl bg-white dark:bg-[#08142c] border border-indigo-500/20 p-5
                    hover:-translate-y-2 hover:border-purple-400/40 hover:shadow-[0_0_25px_rgba(168,85,247,.15)]
                    transition-all duration-300">
            <div class="text-3xl mb-3 group-hover:scale-110 transition-all duration-300">🗂️</div>
            <h3 class="text-2xl font-bold text-purple-400">{{ $modulTersedia }}</h3>
            <p class="text-slate-500 dark:text-slate-400 text-sm mt-0.5">Modul Tersedia</p>
        </div>

    </div>

    <!-- MODUL AKTIF -->
    <div class="mt-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Modul Aktif</h2>
            <a href="{{ route('siswa.materi') }}" class="text-purple-400 hover:text-purple-300 transition text-sm">
                Lihat Semua →
            </a>
        </div>

        @if($modulAktif->isEmpty())
            <div class="rounded-2xl border border-indigo-500/10 bg-white dark:bg-[#08142c] p-8 text-center">
                <div class="text-4xl mb-2">🎉</div>
                <p class="text-slate-500 dark:text-slate-400">Semua modul sudah selesai! Nantikan materi baru.</p>
            </div>
        @else
            <div class="grid lg:grid-cols-2 gap-5">
                @foreach($modulAktif as $m)
                    @php
                        $isAktif     = $m->progress_status === 'aktif';
                        $pct         = $m->progress_pct;
                        $badgeClass  = $isAktif ? 'bg-emerald-500/10 text-emerald-400' : 'bg-purple-500/10 text-purple-400';
                        $badgeLabel  = $isAktif ? 'Sedang Aktif' : 'Siap Dipelajari';
                        $xpColor     = $isAktif ? 'text-cyan-400' : 'text-purple-400';
                        $cardBorder  = $isAktif ? 'border-emerald-500/20 hover:border-cyan-400/40' : 'border-purple-500/20 hover:border-purple-400/40';
                        $barGradient = $isAktif ? 'from-emerald-400 to-cyan-400' : 'from-purple-400 to-indigo-400';
                        $pctColor    = $isAktif ? 'text-emerald-400' : 'text-purple-400';
                        $titleHover  = $isAktif ? 'group-hover:text-cyan-400' : 'group-hover:text-purple-400';
                        $cardShadow  = $isAktif ? 'hover:shadow-[0_0_35px_rgba(34,211,238,.12)]' : 'hover:shadow-[0_0_35px_rgba(168,85,247,.12)]';
                    @endphp

                    <div class="group rounded-3xl border {{ $cardBorder }} {{ $cardShadow }}
                                bg-white dark:bg-[#08142c] p-5 cursor-pointer
                                hover:-translate-y-2 hover:scale-[1.01] transition-all duration-300">

                        <div class="flex items-center justify-between">
                            <span class="px-3 py-1 rounded-full text-xs {{ $badgeClass }}">{{ $badgeLabel }}</span>
                            <span class="{{ $xpColor }} text-sm font-medium">{{ $m->total_xp }} XP</span>
                        </div>

                        <h3 class="mt-4 text-base font-bold text-slate-900 dark:text-white {{ $titleHover }} transition">
                            {{ $m->judul }}
                        </h3>

                        @if($m->guru)
                            <p class="mt-1 text-xs text-slate-400">
                                👤 {{ $m->guru->name }}
                                @if($m->kelas) · 🏫 {{ $m->kelas }} @endif
                            </p>
                        @endif

                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400 line-clamp-2">
                            {{ $m->deskripsi ?? 'Tidak ada deskripsi.' }}
                        </p>

                        <div class="mt-5">
                            <div class="flex justify-between text-xs mb-2">
                                <span class="text-slate-500 dark:text-slate-400">Progress</span>
                                <span class="{{ $pctColor }}">{{ $pct }}%</span>
                            </div>
                            <div class="h-2 rounded-full bg-slate-200 dark:bg-slate-800 overflow-hidden">
                                <div class="h-full rounded-full bg-gradient-to-r {{ $barGradient }} group-hover:animate-pulse transition-all duration-700"
                                     style="width: {{ $pct }}%">
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-800">
                            <a href="{{ url('siswa/materi/' . $m->id) }}"
                               class="inline-flex items-center gap-1.5 text-sm font-medium {{ $xpColor }} hover:underline transition">
                                {{ $pct > 0 ? 'Lanjutkan →' : 'Mulai Belajar →' }}
                            </a>
                        </div>

                    </div>
                @endforeach
            </div>
        @endif
    </div>

</x-layouts.siswa>