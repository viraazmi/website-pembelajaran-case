<!DOCTYPE html>
<html lang="en" x-data="pageTransition()">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - CodeQuest</title>

    @vite('resources/css/app.css')

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.15.12/dist/cdn.min.js"></script>

    <style>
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

<body class="min-h-screen bg-[#020817] overflow-hidden">

    <!-- Grid -->
    <div class="absolute inset-0 bg-grid opacity-30"></div>

    <!-- Glow -->
    <div class="absolute -top-20 -left-20 w-72 h-72 bg-purple-600/20 blur-3xl rounded-full">
    </div>

    <div class="absolute -bottom-20 -right-20 w-72 h-72 bg-cyan-500/20 blur-3xl rounded-full">
    </div>

    <div class="relative min-h-screen flex items-center justify-center px-4">

        <div
            class="w-full max-w-md rounded-3xl border border-indigo-500/20 bg-[#08142c]/80 glass shadow-[0_0_50px_rgba(99,102,241,.15)] p-8">

            <!-- Logo -->
            <div class="text-center mb-8">

                <h1 class="text-4xl font-bold">

                    <span
                        class="bg-gradient-to-r from-purple-400 via-indigo-400 to-cyan-400 bg-clip-text text-transparent">

                        CodeQuest

                    </span>

                    <span class="text-slate-500">
                        _RPL
                    </span>

                </h1>

                <p class="text-slate-400 text-sm mt-3">
                    Platform Pembelajaran Berbasis Studi Kasus
                </p>

            </div>

            <!-- Heading -->
            <div class="mb-8">

                <h2 class="text-2xl font-bold text-white">

                    Selamat Datang 👋

                </h2>

                <p class="text-slate-400 mt-2 text-sm">

                    Login menggunakan NIS / NIP dan password.

                </p>

            </div>

            @if(session('error'))
                <div class="mb-5 rounded-xl border border-red-500/20 bg-red-500/10 p-3 text-red-300 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('login.proses') }}" method="POST" x-data="{ showPassword:false }">

                @csrf

                <!-- NIS NIP -->
                <div class="mb-5">

                    <label class="block text-sm text-slate-300 mb-2">

                        NIS / NIP

                    </label>

                    <input type="text" name="nomor_induk" required placeholder="Masukkan NIS atau NIP"
                        class="w-full rounded-xl bg-slate-900/70 border border-slate-700 px-4 py-3 text-white placeholder:text-slate-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition">

                </div>

                <!-- Password -->
                <div class="mb-6">

                    <label class="block text-sm text-slate-300 mb-2">

                        Password

                    </label>

                    <div class="relative">

                        <input :type="showPassword ? 'text' : 'password'" name="password" required
                            placeholder="Masukkan password"
                            class="w-full rounded-xl bg-slate-900/70 border border-slate-700 px-4 py-3 pr-20 text-white placeholder:text-slate-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition">

                        <button type="button" @click="showPassword = !showPassword"
                            class="absolute right-4 top-3 text-sm text-cyan-400 hover:text-cyan-300">

                            <span x-show="!showPassword">
                                Lihat
                            </span>

                            <span x-show="showPassword">
                                Tutup
                            </span>

                        </button>

                    </div>

                </div>

                <!-- Login Button -->
                <button type="submit"
                    class="w-full py-3 rounded-xl font-semibold text-white bg-gradient-to-r from-indigo-600 to-purple-600 hover:scale-[1.01] transition duration-300">

                    Login

                </button>

            </form>

            <!-- Register -->
            <div class="mt-6 text-center">

                <p class="text-slate-400 text-sm">

                    Belum punya akun?

                    <a href="{{ route('register') }}" @click.prevent="goRegister()"
                        class="text-cyan-400 hover:text-cyan-300 font-semibold">

                        Daftar

                    </a>

                </p>

            </div>

        </div>

    </div>

    <!-- Page Transition -->
    <div x-show="loading" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        class="fixed inset-0 z-[9999] bg-[#020817] flex items-center justify-center">

        <div class="w-14 h-14 rounded-full border-4 border-indigo-500 border-t-cyan-400 animate-spin">
        </div>

    </div>

    <script>
        function pageTransition() {
            return {

                loading: false,

                goRegister() {

                    this.loading = true;

                    setTimeout(() => {

                        window.location.href =
                            "{{ route('register') }}";

                    }, 500);

                }
            }
        }
    </script>

</body>

</html>