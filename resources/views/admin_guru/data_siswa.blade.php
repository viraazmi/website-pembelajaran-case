<x-layouts.guru title="Data Siswa">

    {{-- Load Chart.js & Tabler Icons langsung di view --}}
    @once
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@2.47.0/tabler-icons.min.css">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.js"></script>
    @endonce

    @php
        $siswa = collect([
            ['id' => 1, 'nama' => 'Aldi Ramadhan', 'nis' => '230012', 'kelas' => 'XI RPL 1', 'status' => 'aktif', 'xp' => 1240, 'progress' => 92, 'avatar' => 'AR', 'color' => 'purple'],
            ['id' => 2, 'nama' => 'Maya Rizky', 'nis' => '230057', 'kelas' => 'XI RPL 2', 'status' => 'aktif', 'xp' => 1100, 'progress' => 85, 'avatar' => 'MR', 'color' => 'pink'],
            ['id' => 3, 'nama' => 'Dewi Sartika', 'nis' => '230028', 'kelas' => 'XI RPL 1', 'status' => 'aktif', 'xp' => 980, 'progress' => 78, 'avatar' => 'DS', 'color' => 'teal'],
            ['id' => 4, 'nama' => 'Fariz Nugroho', 'nis' => '230041', 'kelas' => 'XI RPL 2', 'status' => 'jarang', 'xp' => 760, 'progress' => 61, 'avatar' => 'FN', 'color' => 'amber'],
            ['id' => 5, 'nama' => 'Bagas Hermawan', 'nis' => '230063', 'kelas' => 'XI RPL 1', 'status' => 'nonaktif', 'xp' => 520, 'progress' => 42, 'avatar' => 'BH', 'color' => 'blue'],
            ['id' => 6, 'nama' => 'Siti Nurhaliza', 'nis' => '230074', 'kelas' => 'XI RPL 1', 'status' => 'aktif', 'xp' => 890, 'progress' => 70, 'avatar' => 'SN', 'color' => 'purple'],
            ['id' => 7, 'nama' => 'Rizal Aditya', 'nis' => '230085', 'kelas' => 'XI RPL 2', 'status' => 'aktif', 'xp' => 670, 'progress' => 55, 'avatar' => 'RA', 'color' => 'teal'],
            ['id' => 8, 'nama' => 'Putri Andini', 'nis' => '230091', 'kelas' => 'XI RPL 2', 'status' => 'jarang', 'xp' => 430, 'progress' => 33, 'avatar' => 'PA', 'color' => 'pink'],
        ]);

        $totalSiswa = $siswa->count();
        $aktif = $siswa->where('status', 'aktif')->count();
        $avgProgress = round($siswa->avg('progress'));
        $avgXp = round($siswa->avg('xp'));

        $materiProgress = [
            ['nama' => 'Algoritma', 'pct' => 88, 'color' => '#7F77DD'],
            ['nama' => 'OOP', 'pct' => 72, 'color' => '#378ADD'],
            ['nama' => 'Database', 'pct' => 55, 'color' => '#1D9E75'],
            ['nama' => 'Quiz', 'pct' => 40, 'color' => '#BA7517'],
        ];

        $aktivitas = [
            ['waktu' => 'Barusan', 'ikon' => 'file-check', 'bg' => '#3C3489', 'ic' => '#AFA9EC', 'teks' => '<b>Aldi</b> selesai materi <b>Algoritma</b>'],
            ['waktu' => '5 mnt lalu', 'ikon' => 'pencil', 'bg' => '#085041', 'ic' => '#5DCAA5', 'teks' => '<b>Maya</b> kerjakan <b>Quiz OOP</b>'],
            ['waktu' => '12 mnt lalu', 'ikon' => 'star', 'bg' => '#633806', 'ic' => '#EF9F27', 'teks' => '<b>Dewi</b> dapat badge <b>Rajin Belajar</b>'],
            ['waktu' => '1 jam lalu', 'ikon' => 'login', 'bg' => '#0C447C', 'ic' => '#85B7EB', 'teks' => '<b>Fariz</b> login pertama kali hari ini'],
            ['waktu' => '3 jam lalu', 'ikon' => 'alert-circle', 'bg' => '#791F1F', 'ic' => '#F09595', 'teks' => '<b>Bagas</b> belum aktif 3 hari'],
        ];

        $avatarColors = [
            'purple' => 'background:#3C3489;color:#AFA9EC;',
            'pink' => 'background:#72243E;color:#ED93B1;',
            'teal' => 'background:#085041;color:#5DCAA5;',
            'amber' => 'background:#633806;color:#EF9F27;',
            'blue' => 'background:#0C447C;color:#85B7EB;',
        ];
    @endphp

    {{-- HEADER --}}
    <div class="rounded-3xl border border-indigo-500/20 bg-white dark:bg-[#08142c] p-5 lg:p-6 shadow-sm">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
            <div>
                <h1 class="text-xl lg:text-2xl font-bold text-slate-900 dark:text-white">
                    Data <span
                        class="bg-gradient-to-r from-purple-500 to-cyan-400 bg-clip-text text-transparent">Siswa</span>
                </h1>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Pantau akun, progress belajar, dan aktivitas
                    siswa secara real-time.</p>
            </div>
            <span class="text-xs text-slate-400 dark:text-slate-500">📅 {{ now()->translatedFormat('d F Y') }}</span>
        </div>
    </div>

    {{-- RINGKASAN 4 CARD --}}
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-4 mt-5">
        @php
            $cards = [
                ['label' => 'Total Siswa', 'value' => $totalSiswa, 'icon' => 'ti-users', 'ic_bg' => '#3C3489', 'ic_color' => '#AFA9EC', 'val_color' => 'color:#c4b5fd'],
                ['label' => 'Aktif Belajar', 'value' => $aktif, 'icon' => 'ti-user-check', 'ic_bg' => '#085041', 'ic_color' => '#5DCAA5', 'val_color' => 'color:#34d399'],
                ['label' => 'Rata-rata Progress', 'value' => $avgProgress . '%', 'icon' => 'ti-chart-bar', 'ic_bg' => '#0C447C', 'ic_color' => '#85B7EB', 'val_color' => 'color:#60a5fa'],
                ['label' => 'Rata-rata XP', 'value' => $avgXp . ' XP', 'icon' => 'ti-star', 'ic_bg' => '#3C3489', 'ic_color' => '#AFA9EC', 'val_color' => 'color:#a78bfa'],
            ];
        @endphp

        @foreach($cards as $c)
            <div
                class="group rounded-2xl bg-white dark:bg-[#08142c] border border-indigo-500/20 p-4 lg:p-5 hover:-translate-y-1 hover:border-cyan-400/40 hover:shadow-[0_0_25px_rgba(34,211,238,.12)] transition-all duration-300">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0"
                        style="background:{{ $c['ic_bg'] }};">
                        <i class="{{ $c['icon'] }} text-lg" style="color:{{ $c['ic_color'] }};"></i>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $c['label'] }}</p>
                        <p class="text-xl font-bold leading-none mt-0.5" style="{{ $c['val_color'] }}">{{ $c['value'] }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- TABEL SISWA + CHART --}}
    <div class="grid xl:grid-cols-5 gap-5 mt-5">

        {{-- Tabel siswa (3/5) --}}
        <div class="xl:col-span-3 rounded-2xl border border-indigo-500/20 bg-white dark:bg-[#08142c] p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-semibold text-slate-900 dark:text-white">
                    <i class="ti ti-users text-indigo-400 mr-1"></i> Data Akun Siswa
                </h2>
                <span class="text-xs text-slate-400">{{ $totalSiswa }} siswa</span>
            </div>

            <div class="relative mb-4">
                <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                <input type="text" id="searchSiswa" placeholder="Cari nama siswa..."
                    class="w-full rounded-xl border border-indigo-500/20 bg-slate-50 dark:bg-slate-900 pl-9 pr-4 py-2 text-sm text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/40 transition" />
            </div>

            <div id="siswaList" class="space-y-0.5">
                @foreach($siswa as $s)
                    @php
                        $statusClass = match ($s['status']) {
                            'aktif' => 'background:rgba(16,185,129,.12);color:#34d399;',
                            'jarang' => 'background:rgba(245,158,11,.12);color:#fbbf24;',
                            default => 'background:rgba(100,116,139,.15);color:#94a3b8;',
                        };
                        $statusLabel = match ($s['status']) {
                            'aktif' => 'Aktif',
                            'jarang' => 'Jarang',
                            default => 'Tidak aktif',
                        };
                        $barColor = match ($s['status']) {
                            'aktif' => '#7F77DD',
                            'jarang' => '#BA7517',
                            default => '#64748b',
                        };
                    @endphp
                    <div class="siswa-row flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800/50 transition cursor-pointer"
                        data-nama="{{ strtolower($s['nama']) }}">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-semibold flex-shrink-0"
                            style="{{ $avatarColors[$s['color']] }}">
                            {{ $s['avatar'] }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-slate-900 dark:text-white truncate">{{ $s['nama'] }}</p>
                            <p class="text-xs text-slate-400">NIS: {{ $s['nis'] }} · {{ $s['kelas'] }}</p>
                        </div>
                        <div class="hidden sm:flex items-center gap-2 flex-shrink-0">
                            <div class="w-20 h-1.5 rounded-full bg-slate-200 dark:bg-slate-700 overflow-hidden">
                                <div class="h-1.5 rounded-full"
                                    style="width:{{ $s['progress'] }}%; background:{{ $barColor }};"></div>
                            </div>
                            <span class="text-xs text-slate-400 w-7 text-right">{{ $s['progress'] }}%</span>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs font-medium flex-shrink-0" style="{{ $statusClass }}">
                            {{ $statusLabel }}
                        </span>
                    </div>
                @endforeach
            </div>
            <p id="emptySearch" class="hidden text-center text-sm text-slate-400 py-6">Siswa tidak ditemukan.</p>
        </div>

        {{-- Chart + Progress materi (2/5) --}}
        <div class="xl:col-span-2 flex flex-col gap-5">

            <div class="rounded-2xl border border-indigo-500/20 bg-white dark:bg-[#08142c] p-5">
                <h2 class="text-sm font-semibold text-slate-900 dark:text-white mb-4">
                    <i class="ti ti-chart-bar text-indigo-400 mr-1"></i> Progress per Siswa
                </h2>
                <div style="position:relative; width:100%; height:200px;">
                    <canvas id="progressChart" role="img" aria-label="Bar chart progress belajar siswa">Progress siswa
                        dalam persen.</canvas>
                </div>
            </div>

            <div class="rounded-2xl border border-indigo-500/20 bg-white dark:bg-[#08142c] p-5">
                <h2 class="text-sm font-semibold text-slate-900 dark:text-white mb-4">
                    <i class="ti ti-book text-indigo-400 mr-1"></i> Penyelesaian per Materi
                </h2>
                <div class="space-y-3">
                    @foreach($materiProgress as $m)
                        <div>
                            <div class="flex justify-between text-xs mb-1.5">
                                <span class="text-slate-600 dark:text-slate-300">{{ $m['nama'] }}</span>
                                <span class="font-semibold text-slate-900 dark:text-white">{{ $m['pct'] }}%</span>
                            </div>
                            <div class="h-2 rounded-full bg-slate-200 dark:bg-slate-700 overflow-hidden">
                                <div class="h-2 rounded-full" style="width:{{ $m['pct'] }}%; background:{{ $m['color'] }};">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- LEADERBOARD + AKTIVITAS --}}
    <div class="grid xl:grid-cols-2 gap-5 mt-5">

        <div class="rounded-2xl border border-indigo-500/20 bg-white dark:bg-[#08142c] p-5">
            <h2 class="text-sm font-semibold text-slate-900 dark:text-white mb-4">
                <i class="ti ti-trophy text-amber-400 mr-1"></i> Leaderboard XP
            </h2>
            <div class="space-y-0.5">
                @foreach($siswa->sortByDesc('xp')->values()->take(5) as $idx => $s)
                    @php
                        $rankStyle = match ($idx) {
                            0 => 'color:#fbbf24;font-weight:700;',
                            1 => 'color:#94a3b8;font-weight:600;',
                            2 => 'color:#d97706;font-weight:600;',
                            default => 'color:#64748b;',
                        };
                    @endphp
                    <div
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800/50 transition">
                        <span class="text-sm w-5 text-center" style="{{ $rankStyle }}">{{ $idx + 1 }}</span>
                        <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-semibold flex-shrink-0"
                            style="{{ $avatarColors[$s['color']] }}">
                            {{ $s['avatar'] }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-slate-900 dark:text-white truncate">{{ $s['nama'] }}</p>
                            <p class="text-xs text-slate-400">{{ $s['kelas'] }}</p>
                        </div>
                        <span class="text-sm font-semibold" style="color:#a78bfa;">{{ number_format($s['xp']) }} XP</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-2xl border border-indigo-500/20 bg-white dark:bg-[#08142c] p-5">
            <h2 class="text-sm font-semibold text-slate-900 dark:text-white mb-4">
                <i class="ti ti-activity text-cyan-400 mr-1"></i> Aktivitas Terkini
            </h2>
            <div class="space-y-0.5">
                @foreach($aktivitas as $a)
                    <div
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800/50 transition">
                        <span class="text-xs text-slate-400 w-20 flex-shrink-0">{{ $a['waktu'] }}</span>
                        <div class="w-7 h-7 rounded-xl flex items-center justify-center flex-shrink-0"
                            style="background:{{ $a['bg'] }};">
                            <i class="ti ti-{{ $a['ikon'] }} text-sm" style="color:{{ $a['ic'] }};"></i>
                        </div>
                        <p class="text-sm text-slate-700 dark:text-slate-300 leading-snug">{!! $a['teks'] !!}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- CHART SCRIPT — langsung di bawah konten, tanpa @push --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // Chart bar
            const ctx = document.getElementById('progressChart');
            if (ctx && window.Chart) {
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: ['Aldi', 'Maya', 'Dewi', 'Fariz', 'Bagas', 'Siti', 'Rizal', 'Putri'],
                        datasets: [{
                            label: 'Progress (%)',
                            data: [92, 85, 78, 61, 42, 70, 55, 33],
                            backgroundColor: ['#7F77DD', '#D4537E', '#1D9E75', '#BA7517', '#378ADD', '#7F77DD', '#1D9E75', '#D4537E'],
                            borderRadius: 6,
                            borderSkipped: false,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: { callbacks: { label: ctx => ctx.parsed.y + '%' } }
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: { font: { size: 10 }, color: '#94a3b8' }
                            },
                            y: {
                                min: 0, max: 100,
                                ticks: { callback: v => v + '%', font: { size: 10 }, color: '#94a3b8', stepSize: 25 },
                                grid: { color: 'rgba(148,163,184,0.1)' }
                            }
                        }
                    }
                });
            }

            // Search siswa
            const input = document.getElementById('searchSiswa');
            const empty = document.getElementById('emptySearch');
            if (input) {
                input.addEventListener('input', function () {
                    const q = this.value.toLowerCase();
                    const rows = document.querySelectorAll('.siswa-row');
                    let found = 0;
                    rows.forEach(row => {
                        const match = row.dataset.nama.includes(q);
                        row.style.display = match ? '' : 'none';
                        if (match) found++;
                    });
                    empty.classList.toggle('hidden', found > 0);
                });
            }
        });
    </script>

</x-layouts.guru>