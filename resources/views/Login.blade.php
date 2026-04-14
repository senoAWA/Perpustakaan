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
                <h2 class="text-gray-800 text-2xl font-semibold">Login Form</h2>
            </div>

            <form action="masuk" method="POST" class="space-y-5">
                @csrf

                <div class="space-y-1">
                    <label for="email" class="text-sm font-semibold text-gray-700 ml-1">email</label>
                    <input type="text" id="email" name="email" placeholder="email"
                        class="w-full px-4 py-3 rounded-lg border border-gray-400 bg-white/60 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                        required>
                </div>

<div class="relative">
    <input type="password" id="password" name="password" placeholder="Kata Sandi"
        class="w-full px-4 py-3 rounded-lg border border-gray-400 bg-white/60 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition-all"
        required>
    
    <button type="button" id="togglePassword" class="absolute inset-y-0 right-3 flex items-center text-gray-500 hover:text-gray-700 focus:outline-none">
        <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
            stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
            <path id="eyeOpen" stroke-linecap="round" stroke-linejoin="round"
                d="M2.036 12.322a1.012 1.012 0 010-.644C3.412 8.356 7.306 5.5 12 5.5s8.588 2.856 9.964 6.178a1.012 1.012 0 010 .644C20.588 15.644 16.694 18.5 12 18.5s-8.588-2.856-9.964-6.178z" />
            <path id="eyeOpenCircle" stroke-linecap="round" stroke-linejoin="round"
                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            <path id="eyeClosed" class="hidden" stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
        </svg>
    </button>
</div>

                <div class="flex items-center justify-between text-xs px-1">
                    <label class="flex items-center text-gray-700">
                        <input type="checkbox" name="remember"
                            class="rounded border-gray-300 text-blue-900 mr-2 focus:ring-0">
                        Ingat saya
                    </label>
                    <a href="#" class="text-gray-700 hover:underline">Lupa kata sandi</a>
                </div>

                <div class="pt-4">
                    <!-- Alert Berhasil -->
                    @if (session('success'))
                        <div class="mb-4 flex items-center p-4 text-sm text-green-800 border border-green-300 rounded-xl bg-green-50/50 backdrop-blur-md"
                            role="alert">
                            <svg class="flex-shrink-0 inline w-4 h-4 mr-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z" />
                            </svg>
                            <div>
                                <span class="font-medium">Berhasil!</span> {{ session('success') }}
                            </div>
                        </div>
                    @endif
                
                    <!-- Alert Error -->
                    @if (session('error') || $errors->any())
                        <div class="mb-4 flex items-center p-4 text-sm text-red-800 border border-red-300 rounded-xl bg-red-50/50 backdrop-blur-md"
                            role="alert">
                            <svg class="flex-shrink-0 inline w-4 h-4 mr-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9 5a1 1 0 1 1 2 0v5a1 1 0 0 1-2 0V5Zm1 10a1 1 0 1 1 0-2 1 1 0 0 1 0 2Z" />
                            </svg>
                            <div>
                                <span class="font-medium">Gagal!</span>
                                @if (session('error'))
                                    {{ session('error') }}
                                @else
                                    email atau password salah.
                                @endif
                            </div>
                        </div>
                    @endif
                    <button type="submit"
                        class="w-full py-3 bg-blue-900 hover:bg-blue-950 text-white font-bold rounded-full transition-colors tracking-widest text-sm shadow-lg uppercase">
                        MASUK
                    </button>
                </div>
            </form>

            <p class="mt-6 text-center text-xs font-medium text-gray-800">
                Tidak Memiliki Akun? <a href="/Regist" class="text-orange-700 hover:underline">Daftar Sekarang</a>
            </p>
        </div>
    </div>
    <script>
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');
    const eyeOpen = document.querySelector('#eyeOpen');
    const eyeOpenCircle = document.querySelector('#eyeOpenCircle');
    const eyeClosed = document.querySelector('#eyeClosed');

    togglePassword.addEventListener('click', function () {
        // Toggle tipe input
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);

        // Toggle ikon mata
        if (type === 'text') {
            eyeOpen.classList.add('hidden');
            eyeOpenCircle.classList.add('hidden');
            eyeClosed.classList.remove('hidden');
        } else {
            eyeOpen.classList.remove('hidden');
            eyeOpenCircle.classList.remove('hidden');
            eyeClosed.classList.add('hidden');
        }
    });
</script>
</body>


</html>
