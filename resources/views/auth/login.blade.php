<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kafe Kita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-display { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-stone-900 min-h-screen flex items-center justify-center">

<div class="w-full max-w-md px-4">

    {{-- LOGO --}}
    <div class="text-center mb-8">
        <h1 class="font-display text-5xl text-amber-400">☕ Kafe Kita</h1>
        <p class="text-stone-400 mt-2 text-sm">Sistem Manajemen Coffee Shop</p>
    </div>

    {{-- CARD --}}
    <div class="bg-white rounded-2xl shadow-2xl p-8">
        <h2 class="font-semibold text-stone-800 text-xl mb-6 text-center">Masuk ke Akun Anda</h2>

        {{-- ERROR --}}
        @if($errors->any())
        <div class="bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
            Email atau password salah.
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- EMAIL --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-stone-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full border border-stone-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent"
                       placeholder="admin@kafekita.com">
            </div>

            {{-- PASSWORD --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-stone-700 mb-1">Password</label>
                <input type="password" name="password" required
                       class="w-full border border-stone-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent"
                       placeholder="••••••••">
            </div>

            {{-- REMEMBER --}}
            <div class="flex items-center mb-6">
                <input type="checkbox" name="remember" id="remember" class="rounded border-stone-300 text-amber-500">
                <label for="remember" class="ml-2 text-sm text-stone-600">Ingat saya</label>
            </div>

            {{-- BUTTON --}}
            <button type="submit"
                    class="w-full bg-amber-500 hover:bg-amber-600 text-stone-900 font-bold py-3 rounded-xl transition text-sm">
                Masuk →
            </button>
        </form>
    </div>

    <p class="text-center text-stone-500 text-xs mt-6">
        © {{ date('Y') }} Kafe Kita. All rights reserved.
    </p>
</div>

</body>
</html>