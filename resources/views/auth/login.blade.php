<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - {{ $profil->nama_desa ?? 'Website Desa' }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-cream min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md mx-4">
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <div class="text-center mb-8">
                @if($profil && $profil->logo)
                    <img src="{{ asset('storage/' . $profil->logo) }}" alt="Logo" class="h-16 w-16 mx-auto mb-4 rounded-full">
                @else
                    <div class="h-16 w-16 bg-sage rounded-full mx-auto mb-4 flex items-center justify-center text-white text-2xl font-bold">D</div>
                @endif
                <h1 class="text-2xl font-bold text-sage-dark">Admin Panel</h1>
                <p class="text-gray-500 text-sm mt-1">{{ $profil->nama_desa ?? 'Website Desa' }}</p>
            </div>

            @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                {{ $errors->first() }}
            </div>
            @endif

            <form action="{{ route('auth.login') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" required autofocus class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none" placeholder="admin@desa.id">
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none" placeholder="********">
                </div>
                <button type="submit" class="btn-sage w-full">Masuk</button>
            </form>
        </div>
    </div>
</body>
</html>