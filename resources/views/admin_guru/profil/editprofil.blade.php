<x-layouts.guru title="Edit Profil">

    @if(session('success'))
        <div class="mb-4 rounded-xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-400">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 rounded-xl border border-red-500/20 bg-red-500/10 px-4 py-3">
            <ul class="text-sm text-red-400 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div
        class="
        max-w-4xl
        mx-auto
        rounded-2xl
        border
        border-indigo-500/10
        bg-white
        dark:bg-[#08142c]
        p-5
        lg:p-6
        shadow-sm
    ">

        <div class="mb-6">

            <h1 class="text-xl font-semibold text-slate-800 dark:text-white">
                Edit Profil
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Perbarui data akun Anda.
            </p>

        </div>

        <form
            action="{{ route('guru.profil.update') }}"
            method="POST"
            enctype="multipart/form-data"
            x-data="{ preview: null }">

            @csrf
            @method('PUT')

            <!-- FOTO -->
            <div class="flex flex-col md:flex-row gap-5 items-center md:items-start mb-6">

                <div>

                    <template x-if="preview">
                        <img
                            :src="preview"
                            class="w-20 h-20 rounded-2xl object-cover border border-indigo-500/20">
                    </template>

                    <template x-if="!preview">

                        @if($user->foto)

                            <img
                                src="{{ asset('build/assets/' . $user->foto) }}"
                                class="w-20 h-20 rounded-2xl object-cover border border-indigo-500/20">

                        @else

                            <div
                                class="w-20 h-20 rounded-2xl bg-gradient-to-r from-purple-500 to-cyan-400 flex items-center justify-center text-white text-xl font-bold">

                                {{ strtoupper(substr($user->name, 0, 2)) }}

                            </div>

                        @endif

                    </template>

                </div>

                <div class="flex-1">

                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                        Foto Profil
                    </label>

                    <input
                        type="file"
                        name="foto"
                        accept="image/*"
                        @change="preview = URL.createObjectURL($event.target.files[0])"
                        class="
                        w-full
                        text-sm
                        text-slate-500
                        file:mr-4
                        file:px-4
                        file:py-2
                        file:border-0
                        file:rounded-xl
                        file:bg-cyan-500/10
                        file:text-cyan-400
                        hover:file:bg-cyan-500/20
                    ">

                    <p class="text-xs text-slate-400 mt-2">
                        JPG, PNG maksimal 2MB
                    </p>

                </div>

            </div>

            <!-- FORM -->
            <div class="grid md:grid-cols-2 gap-4">

                <div>

                    <label class="block text-sm text-slate-600 dark:text-slate-300 mb-2">
                        Nama
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        required
                        class="
                        w-full
                        rounded-xl
                        border
                        border-indigo-500/10
                        bg-slate-50
                        dark:bg-slate-900
                        px-4
                        py-2.5
                        text-slate-800
                        dark:text-white
                        focus:ring-2
                        focus:ring-cyan-500/30
                        outline-none
                    ">

                </div>

                <div>

                    <label class="block text-sm text-slate-600 dark:text-slate-300 mb-2">
                        Nomor Induk
                    </label>

                    <input
                        type="text"
                        name="nomor_induk"
                        value="{{ old('nomor_induk', $user->nomor_induk) }}"
                        required
                        class="
                        w-full
                        rounded-xl
                        border
                        border-indigo-500/10
                        bg-slate-50
                        dark:bg-slate-900
                        px-4
                        py-2.5
                        text-slate-800
                        dark:text-white
                        focus:ring-2
                        focus:ring-cyan-500/30
                        outline-none
                    ">

                </div>

                <div>

                    <label class="block text-sm text-slate-600 dark:text-slate-300 mb-2">
                        Password Baru
                    </label>

                    <input
                        type="password"
                        name="password"
                        placeholder="Kosongkan jika tidak diubah"
                        class="
                        w-full
                        rounded-xl
                        border
                        border-indigo-500/10
                        bg-slate-50
                        dark:bg-slate-900
                        px-4
                        py-2.5
                        text-slate-800
                        dark:text-white
                    ">

                </div>

                <div>

                    <label class="block text-sm text-slate-600 dark:text-slate-300 mb-2">
                        Konfirmasi Password
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        placeholder="Ulangi password"
                        class="
                        w-full
                        rounded-xl
                        border
                        border-indigo-500/10
                        bg-slate-50
                        dark:bg-slate-900
                        px-4
                        py-2.5
                        text-slate-800
                        dark:text-white
                    ">

                </div>

            </div>

            <!-- BUTTON -->
            <div class="flex gap-3 mt-6">

                <button
                    type="submit"
                    class="
                    px-5 py-2.5
                    rounded-xl
                    border
                    border-cyan-500/20
                    bg-cyan-500/5
                    text-cyan-400
                    text-sm
                    font-medium
                    hover:bg-cyan-500/10
                    hover:border-cyan-400
                    transition
                ">
                    Simpan Perubahan
                </button>

                <a
                    href="{{ route('guru.profil') }}"
                    class="
                    px-5 py-2.5
                    rounded-xl
                    border
                    border-slate-600
                    text-slate-400
                    text-sm
                    hover:bg-slate-800
                    transition
                ">
                    Batal
                </a>

            </div>

        </form>

    </div>

</x-layouts.guru>