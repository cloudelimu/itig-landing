<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Connexion Administration — ITIG Don Bosco Goma</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600&family=Montserrat:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f8fafc] text-[#111827] antialiased min-h-[100dvh] flex items-center justify-center p-5">
    <div class="w-full max-w-md border border-[#e3e8f0] bg-white p-8 sm:p-10 space-y-8">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo.png') }}" alt="Logo ITIG" class="h-10 w-10 object-contain">
            <div>
                <h1 class="font-display font-bold text-lg text-[#134e6f]">ITIG Don Bosco Goma</h1>
                <p class="text-xs text-[#475569]">Accès réservé à l'administration</p>
            </div>
        </div>

        @if($errors->any())
            <div class="border border-red-300 bg-red-50 p-3.5 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.attempt') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium text-[#111827] mb-1.5">Adresse e-mail</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                       class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm focus:border-[#134e6f] focus:bg-white focus:outline-none">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-[#111827] mb-1.5">Mot de passe</label>
                <input type="password" name="password" id="password" required
                       class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm focus:border-[#134e6f] focus:bg-white focus:outline-none">
            </div>

            <label class="flex items-center gap-2 text-xs text-[#475569]">
                <input type="checkbox" name="remember" class="border-[#e3e8f0]">
                <span>Maintenir la session</span>
            </label>

            <button type="submit"
                    class="w-full bg-[#134e6f] hover:bg-[#0e3b54] text-white text-sm font-medium py-3 rounded-full transition-colors">
                Se connecter
            </button>
        </form>
    </div>
</body>
</html>
