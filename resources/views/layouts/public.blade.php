<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Kirim Bukti Pembayaran') | {{ config('app.name') }}</title>
    @fonts(['jetbrains-mono'])
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-[var(--bg)] p-4 font-app text-[var(--text)] antialiased">
    <main class="w-full max-w-[440px] rounded-xl border border-[var(--border)] bg-[var(--surface)] p-6 shadow-[0_1px_2px_rgba(0,0,0,.04)] sm:p-8">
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
</body>
</html>
