<x-layouts.siswa title="Lihat Profil">

    @if(session('success'))
        <div class="mb-5 rounded-xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-400">
            {{ session('success') }}
        </div>
    @endif

    <div class="max-w-4xl mx-auto">

        <div class="
            rounded-2xl
            border border-indigo-500/10
            bg-white dark:bg-[#08142c]
            p-5 lg:p-6
            shadow-sm
        ">

            {{-- HEADER --}}
            <div class="flex flex-col md:flex-row gap-5 items-center md:items-start">

                {{-- FOTO --}}
                <div class="flex-shrink-0">

                    @if($user->foto)

                        <img src="{{ asset('build/assets/' . $user->foto) }}" alt="{{ $user->name }}" class="
                                            w-20 h-20
                                            rounded-2xl
                                            object-cover
                                            border border-indigo-500/20
                                        ">

                    @else

                        <div class="
                                        w-20 h-20
                                        rounded-2xl
                                        bg-gradient-to-r
                                        from-purple-500
                                        to-cyan-400
                                        flex items-center justify-center
                                        text-white text-xl font-bold
                                    ">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>

                    @endif

                </div>

                {{-- DATA --}}
                <div class="flex-1 w-full">

                    <div class="text-center md:text-left">

                        <h1 class="text-xl lg:text-2xl font-semibold text-slate-800 dark:text-white">
                            {{ $user->name }}
                        </h1>

                        <span class="
                            inline-flex items-center
                            mt-2 px-3 py-1
                            rounded-full
                            text-xs font-medium
                            border border-cyan-500/20
                            bg-cyan-500/10
                            text-cyan-400
                        ">
                            {{ $user->role == 1 ? 'Guru' : 'Siswa' }}
                        </span>

                    </div>

                    {{-- INFO --}}
                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-5">

                        {{-- NOMOR INDUK --}}
                        <div class="
                            rounded-xl
                            border border-indigo-500/10
                            bg-slate-50 dark:bg-slate-900
                            p-4
                            hover:border-cyan-400/20
                            transition
                        ">
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Nomor Induk
                            </p>

                            <p class="mt-1 text-sm font-semibold text-slate-800 dark:text-white">
                                {{ $user->nomor_induk }}
                            </p>
                        </div>

                        {{-- ROLE --}}
                        <div class="
                            rounded-xl
                            border border-indigo-500/10
                            bg-slate-50 dark:bg-slate-900
                            p-4
                            hover:border-cyan-400/20
                            transition
                        ">
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Role
                            </p>

                            <p class="mt-1 text-sm font-semibold text-slate-800 dark:text-white">
                                {{ $user->role == 1 ? 'Guru' : 'Siswa' }}
                            </p>
                        </div>

                        {{-- TOTAL XP KHUSUS SISWA --}}
                        @if($user->role == 0)

                            <div class="
                                            rounded-xl
                                            border border-cyan-500/10
                                            bg-slate-50 dark:bg-slate-900
                                            p-4
                                            hover:border-cyan-400/20
                                            transition
                                        ">
                                <p class="text-xs text-slate-500 dark:text-slate-400">
                                    Total XP
                                </p>

                                <p class="mt-1 text-sm font-semibold text-cyan-400">
                                    {{ $user->total_xp ?? 250 }} XP
                                </p>
                            </div>

                        @endif

                    </div>

                </div>

            </div>

            {{-- ACTION --}}
            <div class="
                mt-6 pt-5
                border-t border-indigo-500/10
                flex flex-wrap gap-3
            ">

                <a href="{{ auth()->user()->role == 1 ? route('guru.profil.edit') : route('siswa.profil.edit') }}"
                    class="
                        px-5 py-2.5
                        rounded-xl
                        border border-cyan-500/20
                        bg-cyan-500/5
                        text-cyan-400
                        text-sm font-medium
                        hover:bg-cyan-500/10
                        hover:border-cyan-400
                        hover:-translate-y-0.5
                        transition-all
                    ">
                    ✏️ Edit Profil
                </a>

                <button type="button" onclick="document.getElementById('modalHapusAkun').classList.remove('hidden')"
                    class="
                        px-5 py-2.5
                        rounded-xl
                        border border-red-500/20
                        bg-red-500/5
                        text-red-400
                        text-sm font-medium
                        hover:bg-red-500/10
                        hover:border-red-400
                        hover:-translate-y-0.5
                        transition-all
                    ">
                    🗑️ Hapus Akun
                </button>

            </div>

        </div>

    </div>

    {{-- MODAL --}}
    <div id="modalHapusAkun" class="hidden fixed inset-0 z-50">

        <div class="
            w-full h-full
            bg-black/70
            backdrop-blur-sm
            flex items-center justify-center
            px-4
        ">

            <div class="
                w-full max-w-md
                rounded-2xl
                border border-indigo-500/20
                bg-[#08142c]
                p-6
                shadow-[0_0_40px_rgba(99,102,241,.15)]
            ">

                <h3 class="text-lg font-semibold text-white">
                    Hapus Akun
                </h3>

                <p class="mt-2 text-sm text-slate-400">
                    Tindakan ini tidak dapat dibatalkan.
                    Masukkan password untuk melanjutkan.
                </p>

                <form
                    action="{{ auth()->user()->role == 1 ? route('guru.profil.destroy') : route('siswa.profil.destroy') }}"
                    method="POST" class="mt-5">

                    @csrf
                    @method('DELETE')

                    <input type="password" name="password" required placeholder="Masukkan password" class="
                            w-full
                            rounded-xl
                            border border-indigo-500/20
                            bg-slate-900
                            px-4 py-3
                            text-white
                            placeholder:text-slate-500
                            focus:outline-none
                            focus:ring-2
                            focus:ring-red-500/20
                        ">

                    @error('password')
                        <p class="mt-2 text-xs text-red-400">
                            {{ $message }}
                        </p>
                    @enderror

                    <div class="grid grid-cols-2 gap-3 mt-5">

                        <button type="button"
                            onclick="document.getElementById('modalHapusAkun').classList.add('hidden')" class="
                                rounded-xl
                                border border-slate-600
                                text-slate-300
                                py-3
                                text-sm
                                hover:bg-slate-800
                                transition
                            ">
                            Batal
                        </button>

                        <button type="submit" class="
                                rounded-xl
                                border border-red-500/20
                                bg-red-500/10
                                text-red-400
                                py-3
                                text-sm
                                hover:bg-red-500/20
                                transition
                            ">
                            Hapus
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-layouts.siswa>