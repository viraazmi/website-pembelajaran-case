<!DOCTYPE html>
<html lang="id" x-data="dashboardApp()" x-init="init()" :class="{ 'dark': darkMode }">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard Guru' }} - CodeQuest RPL</title>
    @vite('resources/css/app.css')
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
    </style>
</head>

<body class="bg-slate-100 dark:bg-[#020817] transition-colors duration-300 overflow-x-hidden">

    <!-- GRID BACKGROUND -->
    <div class="fixed inset-0 bg-grid opacity-30 dark:block hidden pointer-events-none"></div>

    <!-- GLOW EFFECTS -->
    <div class="fixed -top-20 -left-20 w-80 h-80 bg-purple-600/10 blur-3xl rounded-full pointer-events-none"></div>
    <div class="fixed bottom-0 right-0 w-96 h-96 bg-cyan-500/10 blur-3xl rounded-full pointer-events-none"></div>

    <!-- MOBILE OVERLAY -->
    <div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false"
        class="fixed inset-0 bg-black/50 z-40 lg:hidden"></div>

    <div class="min-h-screen flex">

        <!-- SIDEBAR GURU -->
        <x-guru.sidebar />

        <!-- KONTEN -->
        <div class="flex-1 min-w-0">

            <!-- TOPBAR GURU -->
            <x-guru.topbar :title="$title ?? 'Dashboard Guru'" :subtitle="$subtitle ?? 'Kelola pembelajaran 🎓'" />

            <!-- ISI HALAMAN -->
            <main class="p-4 lg:p-6">
                {{ $slot }}
            </main>

        </div>
    </div>

    <script>
        function dashboardApp() {
            return {
                darkMode: true,
                sidebarOpen: false,
                init() {
                    this.darkMode = localStorage.getItem('theme') !== 'light';
                    this.applyTheme();
                },
                toggleTheme() {
                    this.darkMode = !this.darkMode;
                    localStorage.setItem('theme', this.darkMode ? 'dark' : 'light');
                    this.applyTheme();
                },
                applyTheme() {
                    document.documentElement.classList.toggle('dark', this.darkMode);
                }
            }
        }
    </script>

</body>

</html>