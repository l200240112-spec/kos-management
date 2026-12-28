<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') | {{ config('app.name') }}</title>
    @fonts(['jetbrains-mono'])
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[var(--bg)] font-app text-[var(--text)] antialiased">
    @php
        $menus = [
            [
                'label' => 'Dashboard',
                'route' => 'dashboard',
                'icon' => '<rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/>',
            ],
            [
                'label' => 'Kamar',
                'route' => 'kamar.index',
                'icon' => '<path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/><path d="M9 9v.01"/><path d="M9 13v.01"/><path d="M9 17v.01"/>',
            ],
            [
                'label' => 'Penghuni',
                'route' => 'penghuni.index',
                'icon' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
            ],
            [
                'label' => 'Pembayaran',
                'route' => 'pembayaran.index',
                'icon' => '<rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/>',
            ],
        ];
    @endphp

    <div class="flex min-h-screen flex-col md:flex-row">
        <!-- Sidebar -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-[220px] -translate-x-full transform flex-col border-r border-[var(--border)] bg-[var(--surface)] transition-transform duration-200 ease-in-out md:w-[72px] md:translate-x-0 xl:w-[220px]">
            <div class="flex h-16 items-center gap-2 border-b border-[var(--border)] px-6 md:justify-center md:px-0 xl:justify-start xl:px-6">
                <img src="{{ asset('images/logo-the-kost.png') }}" alt="The Kost" class="h-8 w-8 shrink-0 object-contain">
                <span class="text-sm font-bold tracking-wide text-[var(--primary)] md:hidden xl:inline" aria-hidden="true">The Kost</span>
            </div>

            <nav class="flex-1 space-y-1.5 px-4 py-6 md:px-2 xl:px-4" aria-label="Menu utama">
                @foreach ($menus as $menu)
                    @if (Route::has($menu['route']))
                        <a
                            href="{{ route($menu['route']) }}"
                            title="{{ $menu['label'] }}"
                            aria-label="{{ $menu['label'] }}"
                            class="flex min-h-11 items-center gap-3 rounded-[var(--radius-control)] px-3 py-2.5 text-sm font-semibold transition-colors md:justify-center md:px-0 xl:justify-start xl:px-3 {{ request()->routeIs($menu['route']) ? 'bg-[var(--accent)] font-bold text-[var(--text)]' : 'text-[var(--text)] hover:bg-[var(--bg)]' }}"
                            @if (request()->routeIs($menu['route'])) aria-current="page" @endif
                        >
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $menu['icon'] !!}</svg>
                            <span class="md:hidden xl:inline">{{ $menu['label'] }}</span>
                        </a>
                    @else
                        <span class="flex min-h-11 items-center gap-3 rounded-[var(--radius-control)] px-3 py-2.5 text-sm font-semibold text-[var(--muted)] md:justify-center md:px-0 xl:justify-start xl:px-3" title="{{ $menu['label'] }}" aria-disabled="true">
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $menu['icon'] !!}</svg>
                            <span class="md:hidden xl:inline">{{ $menu['label'] }}</span>
                            <span class="ml-auto rounded-[var(--radius-label)] bg-[var(--bg)] px-1.5 py-0.5 text-[10px] font-semibold text-[var(--muted)] md:hidden xl:inline">Segera</span>
                        </span>
                    @endif
                @endforeach
            </nav>

            <div class="border-t border-[var(--border)] p-4 md:px-2 xl:p-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Logout" aria-label="Logout" class="flex min-h-11 w-full items-center gap-3 rounded-[var(--radius-control)] px-3 py-2.5 text-sm font-semibold text-[var(--danger)] transition-colors hover:bg-[#FDE2E1]/50 md:justify-center md:px-0 xl:justify-start xl:px-3">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                        <span class="md:hidden xl:inline">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Backdrop mobile -->
        <div id="sidebar-backdrop" class="fixed inset-0 z-30 hidden bg-black/50 md:hidden" onclick="toggleSidebar()" aria-hidden="true"></div>

        <!-- Main Content Area -->
        <div class="flex min-h-screen flex-1 flex-col md:ml-[72px] xl:ml-[220px]">
            <!-- Topbar -->
            <header class="sticky top-0 z-20 flex h-16 items-center justify-between gap-4 border-b border-[var(--border)] bg-[var(--surface)] px-4 sm:px-6">
                <div class="flex min-w-0 items-center gap-2">
                    <button type="button" class="flex h-11 w-11 items-center justify-center rounded-[var(--radius-control)] text-[var(--muted)] hover:bg-[var(--bg)] md:hidden" onclick="toggleSidebar()" aria-label="Buka menu">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
                    </button>
                    @yield('back')
                    <h1 class="truncate text-base font-bold text-[var(--text)] md:text-xl">@yield('header', 'Dashboard')</h1>
                </div>
                <div class="shrink-0 text-xs font-medium text-[var(--muted)] sm:text-sm">
                    {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-4 sm:p-6">
                @if (session('status'))
                    <div class="mb-4 rounded-[var(--radius-control)] border border-[#B7E4C7] bg-[#D5F5E3] px-4 py-3 text-sm font-medium text-[#0A6B3D]" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 rounded-[var(--radius-control)] border border-[#F5C2BE] bg-[#FDE2E1] px-4 py-3 text-sm font-medium text-[#B42318]" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }
    </script>
</body>
</html>
