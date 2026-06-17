<x-layouts.siswa title="Statistik Belajar">

    @php
        $user    = auth()->user();
        $siswaId = $user->id;

        $semuaMateri = \App\Models\Materi::with([
            'guru',
            'progressSiswa' => fn($q) => $q->where('siswa_id', $siswaId)
        ])->latest()->get();

        $totalXp       = 0;
        $modulSelesai  = 0;
        $modulBerjalan = 0;

        $semuaMateri->each(function ($m) use (&$totalXp, &$modulSelesai, &$modulBerjalan) {
            $p   = $m->progressSiswa->first();
            $pct = $p ? (int) $p->progress : 0;
            if ($pct > 0) $totalXp += round(($pct / 100) * $m->total_xp);
            if ($p && $p->status === 'selesai') $modulSelesai++;
            elseif ($pct > 0) $modulBerjalan++;
        });

        $xpPerLevel  = 400;
        $level       = floor($totalXp / $xpPerLevel) + 1;
        $xpDiLevel   = $totalXp % $xpPerLevel;
        $barWidth    = min(100, round(($xpDiLevel / $xpPerLevel) * 100));
        $levelLabel  = match(true) {
            $level === 1 => 'Pemula',
            $level === 2 => 'Beginner Programmer',
            $level === 3 => 'Junior Programmer',
            $level === 4 => 'Mid Programmer',
            $level >= 5  => 'Senior Programmer',
            default      => 'Pemula',
        };

        $aktivitasTerakhir = \App\Models\SiswaMateriProgress::with('materi')
            ->where('siswa_id', $siswaId)
            ->where('progress', '>', 0)
            ->latest('updated_at')
            ->take(5)
            ->get();
    @endphp

    {{-- ── RINGKASAN 4 CARD ── --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

        <div class="group rounded-2xl bg-white dark:bg-[#08142c] border border-indigo-500/20 p-5
                    hover:-translate-y-1 hover:border-cyan-400/40 hover:shadow-[0_0_20px_rgba(34,211,238,.12)]
                    transition-all duration-300">
            <div class="text-2xl mb-2 group-hover:scale-110 transition-all duration-300">⚡</div>
            <h3 class="text-2xl font-bold text-cyan-400">{{ $totalXp }}</h3>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Total XP</p>
        </div>

        <div class="group rounded-2xl bg-white dark:bg-[#08142c] border border-indigo-500/20 p-5
                    hover:-translate-y-1 hover:border-indigo-400/40 hover:shadow-[0_0_20px_rgba(99,102,241,.12)]
                    transition-all duration-300">
            <div class="text-2xl mb-2 group-hover:scale-110 transition-all duration-300">⭐</div>
            <h3 class="text-2xl font-bold text-indigo-400">{{ $level }}</h3>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Level Sekarang</p>
        </div>

        <div class="group rounded-2xl bg-white dark:bg-[#08142c] border border-indigo-500/20 p-5
                    hover:-translate-y-1 hover:border-emerald-400/40 hover:shadow-[0_0_20px_rgba(52,211,153,.12)]
                    transition-all duration-300">
            <div class="text-2xl mb-2 group-hover:scale-110 transition-all duration-300">📚</div>
            <h3 class="text-2xl font-bold text-emerald-400">{{ $modulSelesai }}</h3>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Modul Selesai</p>
        </div>

        <div class="group rounded-2xl bg-white dark:bg-[#08142c] border border-indigo-500/20 p-5
                    hover:-translate-y-1 hover:border-purple-400/40 hover:shadow-[0_0_20px_rgba(168,85,247,.12)]
                    transition-all duration-300">
            <div class="text-2xl mb-2 group-hover:scale-110 transition-all duration-300">🔥</div>
            <h3 class="text-2xl font-bold text-purple-400">{{ $modulBerjalan }}</h3>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Sedang Dipelajari</p>
        </div>

    </div>

    {{-- ── PROGRESS LEVEL ── --}}
    <div class="mt-6 rounded-2xl border border-indigo-500/20 bg-white dark:bg-[#08142c] p-5
                hover:shadow-[0_0_30px_rgba(99,102,241,.1)] hover:border-indigo-400/30 transition-all duration-300">

        <div class="flex items-center justify-between mb-1">
            <div>
                <span class="text-sm font-semibold text-slate-900 dark:text-white">
                    Level {{ $level }} — {{ $levelLabel }}
                </span>
                <span class="ml-2 px-2 py-0.5 rounded-full text-xs bg-indigo-500/10 text-indigo-400">
                    Saat ini
                </span>
            </div>
            <span class="text-sm font-medium text-cyan-400">
                {{ $xpDiLevel }} / {{ $xpPerLevel }} XP
            </span>
        </div>

        <div class="h-3 rounded-full bg-slate-200 dark:bg-slate-800 overflow-hidden mt-3">
            <div class="h-full rounded-full bg-gradient-to-r from-purple-500 via-indigo-500 to-cyan-400 transition-all duration-700"
                 style="width: {{ $barWidth }}%">
            </div>
        </div>

        <div class="flex justify-between mt-2 text-xs text-slate-400">
            <span>Level {{ $level }}</span>
            <span>{{ $xpPerLevel - $xpDiLevel }} XP lagi untuk Level {{ $level + 1 }}</span>
            <span>Level {{ $level + 1 }}</span>
        </div>

    </div>

    {{-- ── GRID BAWAH: Progress Materi + Aktivitas ── --}}
    <div class="grid lg:grid-cols-5 gap-5 mt-6">

        {{-- PROGRESS PER MATERI (col-span-3) --}}
        <div class="lg:col-span-3 rounded-2xl border border-indigo-500/20 bg-white dark:bg-[#08142c] p-5
                    hover:shadow-[0_0_25px_rgba(99,102,241,.08)] transition-all duration-300">

            <h2 class="text-base font-semibold text-slate-900 dark:text-white mb-4">
                📖 Progress Per Materi
            </h2>

            @if($semuaMateri->isEmpty())
                <p class="text-sm text-slate-500 dark:text-slate-400 text-center py-6">
                    Belum ada materi tersedia.
                </p>
            @else
                <div class="space-y-4">
                    @foreach($semuaMateri as $materi)
                        @php
                            $p      = $materi->progressSiswa->first();
                            $pct    = $p ? (int) $p->progress : 0;
                            $status = $p ? $p->status : 'belum';

                            if ($status === 'selesai') {
                                $barClass   = 'from-emerald-400 to-cyan-400';
                                $pctColor   = 'text-emerald-400';
                                $badge      = '✅';
                                $badgeClass = 'bg-emerald-500/10 text-emerald-400';
                                $badgeTxt   = 'Selesai';
                            } elseif ($pct > 0) {
                                $barClass   = 'from-indigo-400 to-cyan-400';
                                $pctColor   = 'text-cyan-400';
                                $badge      = '▶';
                                $badgeClass = 'bg-cyan-500/10 text-cyan-400';
                                $badgeTxt   = 'Berjalan';
                            } else {
                                $barClass   = 'from-slate-300 to-slate-400';
                                $pctColor   = 'text-slate-400';
                                $badge      = '○';
                                $badgeClass = 'bg-slate-500/10 text-slate-400';
                                $badgeTxt   = 'Belum';
                            }
                        @endphp

                        <div class="group">
                            <div class="flex items-center justify-between mb-1.5">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="text-xs px-2 py-0.5 rounded-full {{ $badgeClass }} flex-shrink-0">
                                        {{ $badge }} {{ $badgeTxt }}
                                    </span>
                                    <span class="text-sm font-medium text-slate-800 dark:text-white truncate">
                                        {{ $materi->judul }}
                                    </span>
                                </div>
                                <span class="text-xs font-semibold {{ $pctColor }} flex-shrink-0 ml-2">
                                    {{ $pct }}%
                                </span>
                            </div>
                            <div class="h-2 rounded-full bg-slate-200 dark:bg-slate-800 overflow-hidden">
                                <div class="h-full rounded-full bg-gradient-to-r {{ $barClass }} transition-all duration-700"
                                     style="width: {{ $pct }}%">
                                </div>
                            </div>
                            @if($materi->guru)
                                <p class="mt-1 text-xs text-slate-400">
                                    👤 {{ $materi->guru->name }}
                                    @if($materi->kelas) · 🏫 {{ $materi->kelas }} @endif
                                    · ⚡ {{ $materi->total_xp }} XP
                                </p>
                            @endif
                        </div>

                    @endforeach
                </div>
            @endif

        </div>

        {{-- AKTIVITAS TERAKHIR (col-span-2) --}}
        <div class="lg:col-span-2 rounded-2xl border border-indigo-500/20 bg-white dark:bg-[#08142c] p-5
                    hover:shadow-[0_0_25px_rgba(99,102,241,.08)] transition-all duration-300">

            <h2 class="text-base font-semibold text-slate-900 dark:text-white mb-4">
                🕐 Aktivitas Terakhir
            </h2>

            @if($aktivitasTerakhir->isEmpty())
                <div class="text-center py-8">
                    <div class="text-4xl mb-2">😴</div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Belum ada aktivitas belajar.
                    </p>
                    <a href="{{ route('siswa.materi') }}"
                        class="inline-block mt-3 px-4 py-2 text-xs font-medium rounded-xl
                               bg-gradient-to-r from-indigo-600 to-purple-600 text-white
                               hover:opacity-90 transition">
                        Mulai Belajar →
                    </a>
                </div>
            @else
                <div class="relative">
                    {{-- Garis timeline --}}
                    <div class="absolute left-3.5 top-0 bottom-0 w-px bg-indigo-500/20"></div>

                    <div class="space-y-5">
                        @foreach($aktivitasTerakhir as $akt)
                            @php
                                $pct = (int) $akt->progress;
                                $isDone = $akt->status === 'selesai';
                                $dotClass = $isDone
                                    ? 'bg-emerald-400 border-emerald-400/30'
                                    : 'bg-indigo-400 border-indigo-400/30';
                            @endphp

                            <div class="flex gap-4 relative">
                                {{-- Dot --}}
                                <div class="w-7 h-7 rounded-full border-2 {{ $dotClass }} flex items-center justify-center flex-shrink-0 z-10 text-xs">
                                    {{ $isDone ? '✓' : '▶' }}
                                </div>
                                {{-- Info --}}
                                <div class="flex-1 min-w-0 pb-1">
                                    <p class="text-sm font-medium text-slate-800 dark:text-white leading-snug truncate">
                                        {{ $akt->materi->judul ?? 'Materi dihapus' }}
                                    </p>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="text-xs {{ $isDone ? 'text-emerald-400' : 'text-cyan-400' }}">
                                            {{ $pct }}%
                                        </span>
                                        <span class="text-xs text-slate-400">
                                            · {{ $akt->updated_at->diffForHumans() }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                        @endforeach
                    </div>
                </div>
            @endif

        </div>

    </div>

</x-layouts.siswa>