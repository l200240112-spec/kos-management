<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F2F1ED] font-sans text-[#141414] antialiased">
    <main class="mx-auto max-w-5xl px-4 py-10">
        <h1 class="text-xl font-bold">Dashboard</h1>
        <p class="mt-2 text-sm text-[#6B6F72]">Selamat datang, {{ auth()->user()->name }}.</p>

        <form method="POST" action="{{ route('logout') }}" class="mt-6">
            @csrf
            <button type="submit" class="h-11 cursor-pointer rounded-lg border border-[#E8E8E5] bg-white px-4 text-sm font-semibold focus:outline-2 focus:outline-offset-2 focus:outline-[#0B6664]">
                Keluar
            </button>
        </form>
    </main>
</body>
</html>
