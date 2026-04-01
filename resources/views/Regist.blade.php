<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

@vite('resources/css/app.css')
    <link rel="stylesheet" href="/css/style.css">
</head>

<body class="min-h-screen flex items-center justify-center bg-gray-200">

<div class="min-h-screen w-full flex items-center justify-center bg-cover bg-center bg-no-repeat p-4" 
     style="background-image: url('{{ asset('img/bg.png') }}')"">
    
    <div class="w-full max-w-md bg-white/40 backdrop-blur-md border border-white/30 rounded-[40px] p-8 shadow-2xl">
        
        <div class="text-center mb-8">
            <h1 class="text-red-700 text-3xl font-bold mb-1">Akademi Pustaka</h1>
            <h2 class="text-gray-800 text-2xl font-semibold">Daftar Form</h2>
        </div>

        <form action="/register" method="POST" class="space-y-5">
            @csrf
            
            <div class="space-y-1">
                <label for="username" class="text-sm font-semibold text-gray-700 ml-1">Username</label>
                <input type="text" id="username" name="username" placeholder="Username" 
                    class="w-full px-4 py-3 rounded-lg border border-gray-400 bg-white/60 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                    required>
            </div>
            <div class="space-y-1">
                <label for="email" class="text-sm font-semibold text-gray-700 ml-1">Email</label>
                <input type="email" id="email" name="email" placeholder="Email" 
                class="w-full px-4 py-3 rounded-lg border border-gray-400 bg-white/60 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                required>
            </div>
            
            <div class="space-y-1">
                <label for="no_telephone" class="text-sm font-semibold text-gray-700 ml-1">no_telephone</label>
                <input type="text" id="no_telephone" name="no_telephone" placeholder="no_telephone" 
                    class="w-full px-4 py-3 rounded-lg border border-gray-400 bg-white/60 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                    required>
            </div>

            <div class="space-y-1">
                <label for="password" class="text-sm font-semibold text-gray-700 ml-1">Kata Sandi</label>
                <div class="relative">
                    <input type="password" id="password" name="password" placeholder="Kata Sandi" 
                        class="w-full px-4 py-3 rounded-lg border border-gray-400 bg-white/60 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                        required>
                    <div class="absolute inset-y-0 right-3 flex items-center text-gray-500 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.644C3.412 8.356 7.306 5.5 12 5.5s8.588 2.856 9.964 6.178a1.012 1.012 0 010 .644C20.588 15.644 16.694 18.5 12 18.5s-8.588-2.856-9.964-6.178z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                </div>
            </div>


            <div class="pt-4">
                <button type="submit" 
                    class="w-full py-3 bg-blue-900 hover:bg-blue-950 text-white font-bold rounded-full transition-colors tracking-widest text-sm shadow-lg uppercase">
                    DAFTAR
                </button>
            </div>
        </form>

        <p class="mt-6 text-center text-xs font-medium text-gray-800">
            Memiliki Akun? <a href="/Login" class="text-orange-700 hover:underline">Login Sekarang</a>
        </p>
    </div>
</div>

</body>
</html>