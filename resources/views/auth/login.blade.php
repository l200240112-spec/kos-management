<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin | {{ config('app.name') }}</title>
    @fonts(['jetbrains-mono'])
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F2F1ED] font-app text-[#141414] antialiased">
    <main class="flex min-h-screen items-center justify-center px-4 py-10">
        <div class="w-full max-w-[400px] rounded-xl border border-[#E8E8E5] bg-white p-6 shadow-[0_1px_2px_rgba(0,0,0,.04)] sm:p-8">
            <div class="mb-8">
                <div class="flex items-center gap-2">
                    <img src="{{ asset('images/logo-the-kost.png') }}" alt="" class="h-8 w-8 shrink-0 object-contain" aria-hidden="true">
                    <p class="text-sm font-semibold tracking-wide text-[#0B6664]">The Kost</p>
                </div>
                <h1 class="mt-2 text-xl font-bold">Masuk Admin</h1>
                <p class="mt-1 text-sm text-[#6B6F72]">Gunakan akun pengelola untuk melihat data kos.</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-semibold">Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        autocomplete="username"
                        required
                        autofocus
                        aria-describedby="@error('email') email-error @enderror"
                        class="h-11 w-full rounded-lg border border-[#E8E8E5] bg-white px-3 text-sm focus:border-[#0B6664] focus:outline-2 focus:outline-offset-2 focus:outline-[#0B6664] @error('email') border-[#B42318] @enderror"
                    >
                    @error('email')
                        <p id="email-error" class="mt-1.5 text-sm text-[#B42318]" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-semibold">Kata Sandi</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        required
                        aria-describedby="@error('password') password-error @enderror"
                        class="h-11 w-full rounded-lg border border-[#E8E8E5] bg-white px-3 text-sm focus:border-[#0B6664] focus:outline-2 focus:outline-offset-2 focus:outline-[#0B6664] @error('password') border-[#B42318] @enderror"
                    >
                    @error('password')
                        <p id="password-error" class="mt-1.5 text-sm text-[#B42318]" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="h-11 w-full cursor-pointer rounded-lg bg-[#FFCB45] text-sm font-semibold text-[#141414] transition-colors hover:bg-[#F5BE2E] focus:outline-2 focus:outline-offset-2 focus:outline-[#0B6664] active:bg-[#E8B226]"
                >
                    Masuk
                </button>
            </form>
        </div>
    </main>
</body>
</html>
