<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Kirim Bukti Pembayaran' }} | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[var(--bg)] font-sans text-[var(--text)] antialiased flex items-center justify-center p-4">
    <main class="w-full max-w-[440px] rounded-xl border border-[var(--border)] bg-[var(--surface)] p-6 shadow-[0_1px_2px_rgba(0,0,0,.04)] sm:p-8">
        {{ $slot }}
    </main>
</body>
</html>
