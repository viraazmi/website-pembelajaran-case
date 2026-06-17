<x-layouts.guru title="Kelola Materi">

    @php $user = auth()->user(); @endphp

    <!-- HEADER + ACTIONS -->
    <div x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)" x-show="show" x-transition
        class="rounded-3xl border border-indigo-500/20 bg-white dark:bg-[#08142c] p-5 lg:p-6 shadow-sm">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-xl lg:text-2xl font-bold text-slate-900 dark:text-white">
                    Kelola
                    <span class="bg-gradient-to-r from-purple-500 to-cyan-400 bg-clip-text text-transparent">
                        Materi
                    </span>
                </h1>
                <p class="mt-2 text-slate-500 dark:text-slate-400">
                    Tambah, ubah, dan pantau materi pembelajaran untuk siswa CodeQuest.
                </p>
            </div>

            {{-- BUTTON TRANSPARAN DENGAN HOVER EFFECT --}}
            <button type="button" @click="$dispatch('open-modal-materi')" class="inline-flex items-center justify-center gap-2 rounded-2xl
                       border border-indigo-500/40
                       bg-transparent
                       px-5 py-3 text-sm font-semibold
                       text-indigo-400 dark:text-indigo-300
                       hover:bg-indigo-500/10
                       hover:border-cyan-400/60
                       hover:text-cyan-400
                       hover:shadow-[0_0_20px_rgba(34,211,238,.15)]
                       hover:-translate-y-0.5
                       transition-all duration-300 whitespace-nowrap">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                Tambah Materi
            </button>
        </div>

        <!-- SEARCH -->
        <div class="mt-6">
            <div class="relative max-w-md">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="h-5 w-5 absolute left-4 top-1/2 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8" />
                    <path d="m21 21-4.3-4.3" />
                </svg>
                <input type="text" placeholder="Cari judul materi..."
                    class="w-full rounded-2xl border border-indigo-500/20 bg-slate-50 dark:bg-slate-900 pl-11 pr-4 py-3 text-sm text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/40 focus:border-cyan-400/40 transition" />
            </div>
        </div>
    </div>

    <!-- SUCCESS MESSAGE -->
    @if(session('success'))
        <div class="mt-4 rounded-2xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-400">
            ✅ {{ session('success') }}
        </div>
    @endif

    <!-- LIST MATERI -->
    <div class="mt-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Daftar Materi</h2>
            <span class="text-sm text-slate-500">{{ $materi->count() }} Materi</span>
        </div>

        <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-4">

            @forelse($materi as $item)

                <div
                    class="rounded-2xl border border-indigo-500/10 bg-white dark:bg-[#08142c] p-4 hover:border-cyan-400/30 hover:shadow-lg transition">

                    <div class="flex justify-between items-center">
                        <div class="flex items-center gap-2">
                            <span class="px-3 py-1 rounded-full text-xs bg-emerald-500/10 text-emerald-400">
                                Aktif
                            </span>
                            @if($item->kelas)
                                <span class="px-3 py-1 rounded-full text-xs bg-indigo-500/10 text-indigo-400">
                                    {{ $item->kelas }}
                                </span>
                            @endif
                        </div>
                        <span class="text-cyan-400 text-sm font-semibold">
                            {{ $item->total_xp }} XP
                        </span>
                    </div>

                    <h3 class="mt-4 text-base font-semibold text-slate-800 dark:text-white">
                        {{ $item->judul }}
                    </h3>

                    <p class="mt-1 text-xs text-slate-400">
                        👤 {{ $item->guru->name ?? '-' }}
                    </p>

                    <p class="mt-3 text-sm text-slate-500 dark:text-slate-400 line-clamp-2">
                        {{ $item->deskripsi }}
                    </p>

                    <div class="mt-4 flex gap-2 border-t border-slate-200 dark:border-slate-800 pt-4">

                        <button type="button" @click="$dispatch('open-modal-edit-{{ $item->id }}')"
                            class="flex-1 rounded-xl border border-cyan-500/20 bg-transparent text-cyan-400 text-sm py-2 hover:bg-cyan-500/10 hover:border-cyan-400/40 transition">
                            Edit
                        </button>

                        <form action="{{ route('guru.materi.destroy', $item->id) }}" method="POST" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Hapus materi ini?')"
                                class="w-full rounded-xl border border-red-500/20 bg-transparent text-red-400 text-sm py-2 hover:bg-red-500/10 hover:border-red-400/40 transition">
                                Hapus
                            </button>
                        </form>

                    </div>
                </div>

                <!-- MODAL EDIT per item -->
                <div x-data="{ open: false }" @open-modal-edit-{{ $item->id }}.window="open = true" x-show="open" x-cloak
                    class="fixed inset-0 z-50 flex items-center justify-center p-4">
                    <div x-show="open" x-transition.opacity @click="open = false"
                        class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
                    <div x-show="open" x-transition
                        class="relative w-full max-w-lg rounded-3xl border border-indigo-500/20 bg-white dark:bg-[#08142c] p-6 shadow-xl">
                        <div class="flex items-center justify-between mb-5">
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white">Edit Materi</h3>
                            <button type="button" @click="open = false"
                                class="text-slate-400 hover:text-slate-600 dark:hover:text-white transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M18 6 6 18M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                        <form method="POST" action="{{ route('guru.materi.update', $item->id) }}" class="space-y-4">
                            @csrf
                            @method('PUT')

                            <div>
                                <label class="block text-sm font-medium text-slate-600 dark:text-slate-300 mb-1.5">Nama
                                    Guru</label>
                                <input type="text" value="{{ $item->guru->name ?? '' }}" disabled
                                    class="w-full rounded-xl border border-indigo-500/20 bg-slate-100 dark:bg-slate-800 px-4 py-2.5 text-sm text-slate-500 dark:text-slate-400 cursor-not-allowed" />
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-medium text-slate-600 dark:text-slate-300 mb-1.5">Kelas</label>
                                <input type="text" name="kelas" value="{{ $item->kelas }}" placeholder="Contoh: XI RPL 1"
                                    class="w-full rounded-xl border border-indigo-500/20 bg-slate-50 dark:bg-slate-900 px-4 py-2.5 text-sm text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/40 transition" />
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-600 dark:text-slate-300 mb-1.5">Judul
                                    Materi</label>
                                <input type="text" name="judul" value="{{ $item->judul }}"
                                    placeholder="Contoh: Pengenalan Algoritma"
                                    class="w-full rounded-xl border border-indigo-500/20 bg-slate-50 dark:bg-slate-900 px-4 py-2.5 text-sm text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/40 transition" />
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-medium text-slate-600 dark:text-slate-300 mb-1.5">Deskripsi</label>
                                <textarea name="deskripsi" rows="3"
                                    class="w-full rounded-xl border border-indigo-500/20 bg-slate-50 dark:bg-slate-900 px-4 py-2.5 text-sm text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/40 transition resize-none">{{ $item->deskripsi }}</textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-600 dark:text-slate-300 mb-1.5">Total
                                    XP</label>
                                <input type="number" name="total_xp" value="{{ $item->total_xp }}" min="0" step="10"
                                    class="w-full rounded-xl border border-indigo-500/20 bg-slate-50 dark:bg-slate-900 px-4 py-2.5 text-sm text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/40 transition" />
                            </div>

                            <div class="flex items-center justify-end gap-3 pt-2">
                                <button type="button" @click="open = false"
                                    class="rounded-xl border border-indigo-500/20 px-4 py-2.5 text-sm font-medium text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-900 transition">
                                    Batal
                                </button>
                                <button type="submit"
                                    class="rounded-xl bg-gradient-to-r from-purple-500 to-cyan-400 px-5 py-2.5 text-sm font-semibold text-white hover:shadow-[0_0_20px_rgba(34,211,238,.25)] transition">
                                    Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            @empty
                <div
                    class="col-span-full rounded-2xl border border-indigo-500/10 bg-white dark:bg-[#08142c] p-8 text-center">
                    <p class="text-slate-500">Belum ada materi. Tambah materi pertama Anda!</p>
                </div>
            @endforelse

        </div>
    </div>

    <!-- MODAL TAMBAH MATERI -->
    <div x-data="{ open: false }" @open-modal-materi.window="open = true" x-show="open" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4">

        <div x-show="open" x-transition.opacity @click="open = false"
            class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

        <div x-show="open" x-transition
            class="relative w-full max-w-lg rounded-3xl border border-indigo-500/20 bg-white dark:bg-[#08142c] p-6 shadow-xl">

            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">Tambah Materi</h3>
                <button type="button" @click="open = false"
                    class="text-slate-400 hover:text-slate-600 dark:hover:text-white transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form method="POST" action="{{ route('guru.materi.store') }}" class="space-y-4">
                @csrf

                {{-- Nama Guru (read-only dari session) --}}
                <div>
                    <label class="block text-sm font-medium text-slate-600 dark:text-slate-300 mb-1.5">Nama Guru</label>
                    <input type="text" value="{{ $user->name }}" disabled
                        class="w-full rounded-xl border border-indigo-500/20 bg-slate-100 dark:bg-slate-800 px-4 py-2.5 text-sm text-slate-500 dark:text-slate-400 cursor-not-allowed" />
                </div>

                {{-- Kelas --}}
                <div>
                    <label class="block text-sm font-medium text-slate-600 dark:text-slate-300 mb-1.5">Kelas</label>
                    <input type="text" name="kelas" placeholder="Contoh: XI RPL 1"
                        class="w-full rounded-xl border border-indigo-500/20 bg-slate-50 dark:bg-slate-900 px-4 py-2.5 text-sm text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/40 focus:border-cyan-400/40 transition" />
                </div>

                {{-- Judul --}}
                <div>
                    <label class="block text-sm font-medium text-slate-600 dark:text-slate-300 mb-1.5">Judul
                        Materi</label>
                    <input type="text" name="judul" placeholder="Contoh: Pengenalan Algoritma"
                        class="w-full rounded-xl border border-indigo-500/20 bg-slate-50 dark:bg-slate-900 px-4 py-2.5 text-sm text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/40 focus:border-cyan-400/40 transition" />
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="block text-sm font-medium text-slate-600 dark:text-slate-300 mb-1.5">Deskripsi</label>
                    <textarea name="deskripsi" rows="3" placeholder="Deskripsi singkat materi"
                        class="w-full rounded-xl border border-indigo-500/20 bg-slate-50 dark:bg-slate-900 px-4 py-2.5 text-sm text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/40 focus:border-cyan-400/40 transition resize-none"></textarea>
                </div>

                {{-- Total XP --}}
                <div>
                    <label class="block text-sm font-medium text-slate-600 dark:text-slate-300 mb-1.5">Total XP</label>
                    <input type="number" name="total_xp" min="0" step="10" placeholder="Contoh: 200"
                        class="w-full rounded-xl border border-indigo-500/20 bg-slate-50 dark:bg-slate-900 px-4 py-2.5 text-sm text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/40 focus:border-cyan-400/40 transition" />
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" @click="open = false"
                        class="rounded-xl border border-indigo-500/20 px-4 py-2.5 text-sm font-medium text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-900 transition">
                        Batal
                    </button>
                    <button type="submit"
                        class="rounded-xl bg-gradient-to-r from-purple-500 to-cyan-400 px-5 py-2.5 text-sm font-semibold text-white hover:shadow-[0_0_20px_rgba(34,211,238,.25)] transition">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

</x-layouts.guru>