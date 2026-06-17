<!DOCTYPE html>
<html lang="en" x-data="pageTransition()">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite('resources/css/app.css')

    <title>Register - CodeQuest</title>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.15.12/dist/cdn.min.js"></script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        .bg-grid {
            background-image:
                linear-gradient(rgba(255, 255, 255, .03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, .03) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        .glass {
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }
    </style>
</head>

<body class="min-h-screen bg-[#020817] overflow-x-hidden overflow-y-auto">

    <!-- Background Grid -->
    <div class="fixed inset-0 bg-grid opacity-30"></div>

    <!-- Glow -->
    <div class="fixed -top-20 -left-20 w-80 h-80 bg-purple-600/20 blur-3xl rounded-full">
    </div>

    <div class="fixed -bottom-20 -right-20 w-80 h-80 bg-cyan-500/20 blur-3xl rounded-full">
    </div>

    <main class="relative z-10 min-h-screen px-4 py-8">

        <div class="w-full max-w-md mx-auto">

            <div
                class="rounded-3xl border border-indigo-500/20 bg-[#08142c]/90 glass shadow-[0_0_40px_rgba(99,102,241,.12)] p-5 sm:p-6">

                <!-- Logo -->
                <div class="text-center mb-6">

                    <h1 class="text-2xl sm:text-3xl font-bold">

                        <span
                            class="bg-gradient-to-r from-purple-400 via-indigo-400 to-cyan-400 bg-clip-text text-transparent">

                            CodeQuest

                        </span>

                        <span class="text-slate-500">
                            _RPL
                        </span>

                    </h1>

                    <p class="text-slate-400 text-xs mt-2">
                        Platform Pembelajaran Berbasis Studi Kasus
                    </p>

                </div>

                <!-- Heading -->
                <div class="mb-6">

                    <h2 class="text-lg sm:text-xl font-bold text-white">
                        Buat Akun Baru 🚀
                    </h2>

                    <p class="text-slate-400 mt-1 text-sm">
                        Lengkapi data untuk membuat akun.
                    </p>

                </div>

                @if ($errors->any())
                    <div class="mb-4 rounded-xl border border-red-500/20 bg-red-500/10 p-3 text-red-300 text-sm">

                        <ul class="space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>

                    </div>
                @endif

                <form action="{{ route('register.proses') }}" method="POST" x-data="{
            showPassword:false,
            showConfirm:false
        }">

                    @csrf

                    <!-- Nama -->
                    <div class="mb-3">

                        <label class="block text-sm text-slate-300 mb-2">

                            Nama Lengkap

                        </label>

                        <input type="text" name="name" value="{{ old('name') }}" required
                            placeholder="Masukkan nama lengkap"
                            class="w-full rounded-xl bg-slate-900/70 border border-slate-700 px-4 py-2.5 text-white placeholder:text-slate-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition">

                    </div>

                    <!-- NIS / NIP -->
                    <div class="mb-3">

                        <label class="block text-sm text-slate-300 mb-2">

                            NIS / NIP

                        </label>

                        <input type="text" name="nomor_induk" value="{{ old('nomor_induk') }}" required
                            placeholder="Masukkan NIS atau NIP"
                            class="w-full rounded-xl bg-slate-900/70 border border-slate-700 px-4 py-2.5 text-white placeholder:text-slate-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition">

                    </div>

                    <!-- Password -->
                    <div class="mb-3">

                        <label class="block text-sm text-slate-300 mb-2">

                            Password

                        </label>

                        <div class="relative">

                            <input :type="showPassword ? 'text' : 'password'" name="password" required
                                placeholder="Masukkan password"
                                class="w-full rounded-xl bg-slate-900/70 border border-slate-700 px-4 py-2.5 pr-20 text-white placeholder:text-slate-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition">

                            <button type="button" @click="showPassword=!showPassword"
                                class="absolute right-4 top-2.5 text-sm text-cyan-400 hover:text-cyan-300">

                                <span x-show="!showPassword">
                                    Lihat
                                </span>

                                <span x-show="showPassword">
                                    Tutup
                                </span>

                            </button>

                        </div>

                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="mb-5">

                        <label class="block text-sm text-slate-300 mb-2">

                            Konfirmasi Password

                        </label>

                        <div class="relative">

                            <input :type="showConfirm ? 'text' : 'password'" name="password_confirmation" required
                                placeholder="Ulangi password"
                                class="w-full rounded-xl bg-slate-900/70 border border-slate-700 px-4 py-2.5 pr-20 text-white placeholder:text-slate-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition">

                            <button type="button" @click="showConfirm=!showConfirm"
                                class="absolute right-4 top-2.5 text-sm text-cyan-400 hover:text-cyan-300">

                                <span x-show="!showConfirm">
                                    Lihat
                                </span>

                                <span x-show="showConfirm">
                                    Tutup
                                </span>

                            </button>

                        </div>

                    </div>

                    <!-- Button -->
                    <button type="submit"
                        class="w-full py-3 rounded-xl font-semibold text-white bg-gradient-to-r from-indigo-600 to-purple-600 hover:scale-[1.01] transition duration-300 shadow-lg shadow-indigo-500/20">

                        Daftar Sekarang

                    </button>

                </form>

                <div class="mt-5 text-center">

                    <p class="text-slate-400 text-sm">

                        Sudah punya akun?

                        <a href="{{ route('login') }}" @click.prevent="goLogin()"
                            class="text-cyan-400 hover:text-cyan-300 font-semibold">

                            Login

                        </a>

                    </p>

                </div>

            </div>

        </div>
    </main>

    <!-- Page Transition -->
    <div x-cloak x-show="loading" x-transition:enter="transition ease-out duration-500"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        class="fixed inset-0 z-[9999] bg-[#020817] flex items-center justify-center">

        <div class="w-14 h-14 rounded-full border-4 border-indigo-500 border-t-cyan-400 animate-spin">
        </div>

    </div>

    <script>
        function pageTransition() {
            return {

                loading: false,

                goLogin() {

                    this.loading = true;

                    setTimeout(() => {

                        window.location.href =
                            "{{ route('login') }}";

                    }, 500);

                }
            }
        }
    </script>

</body>

</html>