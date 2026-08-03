<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">
<link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"crossorigin="anonymous"referrerpolicy="no-referrer" />
@vite('resources/css/app.css')
<title>Login | Warkop Trinity</title>
</head>
<body class="min-h-screen bg-[#F8F5EF] flex items-center justify-center p-3">
    <!-- Decorative Background -->
    <div class="fixed top-0 left-0 w-96 h-96 bg-[#D6C08D]/20 rounded-full blur-3xl"></div>
    <div class="fixed bottom-0 right-0 w-96 h-96 bg-[#0F4C45]/10 rounded-full blur-3xl"></div>
    <div class="relative z-10 w-full max-w-5xl">
        <div class="grid md:grid-cols-2 overflow-hidden rounded-4xl shadow-2xl bg-white  md:max-h-175">
            <!-- LEFT SIDE -->
            <div class="hidden lg:block relative">
                <!-- Background -->
                <img
                    src="{{ asset('image/logo_trinity.jpg') }}"
                    alt="Warkop Trinity"
                    class="absolute inset-0 w-full h-full object-cover"
                >
                <!-- Overlay -->
                <div class="absolute inset-0 bg-[#0F4C45]/92"></div>
                <!-- Content -->
                <div class="relative z-10 flex flex-col items-center justify-center h-full px-12 text-center">
                    <img
                        src="{{ asset('image/logo_trinity_2.jpeg') }}"
                        alt="Logo Trinity"
                        class="w-24 h-24 rounded-full border-4 border-[#D6C08D] shadow-xl"
                    >
                    <h1 class="mt-6 text-4xl font-bold text-white">
                        Warkop
                        <span class="text-[#D6C08D] italic">
                            Trinity
                        </span>
                    </h1>
                    <div class="w-24 h-1 bg-[#D6C08D] rounded-full my-4"></div>
                    <p class="text-base leading-relaxed text-gray-200 max-w-md">
                        Sistem kasir digital yang membantu pengelolaan transaksi,
                        menu, dan laporan secara cepat dan akurat
                    </p>
                    <div class="grid grid-cols-2 gap-6 mt-6 w-full max-w-lg">
                        <div class="text-center">
                            <i class="fa-solid fa-receipt text-3xl text-[#D6C08D]"></i>
                            <p class="text-white mt-3">
                                Transaksi
                                Cepat
                            </p>
                        </div>
                        <div class="text-center">
                            <i class="fa-solid fa-chart-column text-3xl text-[#D6C08D]"></i>
                            <p class="text-white mt-3">
                                Laporan
                                Akurat
                            </p>
                        </div>
                    </div>
                    <div class="mt-6 border border-[#D6C08D]/30 rounded-2xl px-6 py-5 bg-white/5 backdrop-blur-sm">
                        <p class="text-[#D6C08D] italic text-xl">
                            "Melayani dengan cepat,
                            mencatat dengan tepat."
                        </p>
                    </div>
                </div>
            </div>
            <!-- RIGHT SIDE -->
            <div class="bg-[#FAF8F4] flex items-center justify-center">
                <div class="w-full max-w-md p-6 lg:p-8">
                    <!-- Mobile Logo -->
                    <div class="flex justify-center mb-8 lg:hidden">
                        <img
                            src="{{ asset('image/logo_trinity.jpg') }}"
                            alt="Logo Trinity"
                            class="w-28 h-28 rounded-full border-4 border-[#D6C08D]"
                        >
                    </div>
                    <!-- Heading -->
                    <div class="text-center mb-10">
                        <h1 class="text-4xl font-bold text-[#0F4C45]">
                            Warkop
                            <span class="text-[#C9A86A] italic">
                                Trinity
                            </span>
                        </h1>
                        <p class="text-gray-500 mt-3">
                            Selamat datang kembali! Silakan masuk untuk melanjutkan.
                        </p>
                    </div>
                    <!-- Form -->
                    <form action="/login" method="POST" class="space-y-6">
                        @csrf
                        <!-- Username -->
                        <div>
                            <label
                                for="username"
                                class="block mb-2 text-sm font-medium text-gray-700">
                                Username
                            </label>
                            <div class="relative">
                                <i class="fa-regular fa-user absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input
                                    type="text"
                                    name="username"
                                    id="username"
                                    value="{{ old('username') }}"
                                    placeholder="Masukkan username"
                                    class="w-full pl-12 pr-4 py-3 rounded-2xl border border-[#D6C08D]/40 bg-white focus:outline-none focus:ring-2 focus:ring-[#0F4C45] transition"
                                >
                            </div>
                            @error('username')
                                <small class="text-red-500 block mt-2">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>
                        <!-- Password -->
                        <div>
                            <label
                                for="password"
                                class="block mb-2 text-sm font-medium text-gray-700">
                                Password
                            </label>
                            <div class="relative">
                                <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    placeholder="Masukkan password"
                                    class="w-full pl-12 pr-4 py-3 rounded-2xl border border-[#D6C08D]/40 bg-white focus:outline-none focus:ring-2 focus:ring-[#0F4C45] transition"
                                >
                                <i id="togglePassword" class="fa-solid fa-eye absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 cursor-pointer"></i>
                            </div>
                            @error('password')
                                <small class="text-red-500 block mt-2">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>
                        <!-- Remember -->
                        <div class="flex items-center justify-between text-sm">
                            {{-- <label class="flex items-center gap-2 text-gray-600">
                                <input
                                    type="checkbox"
                                    class="rounded border-gray-300 text-[#0F4C45] focus:ring-[#0F4C45]"
                                >
                                Ingatkan Saya
                            </label> --}}
                            <a
                                href="{{route('forgot-password')}}"
                                class="text-[#C9A86A] hover:text-[#0F4C45] transition">
                                Lupa Password?
                            </a>
                        </div>
                        <!-- Submit -->
                        <button
                            type="submit"
                            class="w-full py-4 rounded-2xl bg-[#0F4C45] hover:bg-[#123C38] text-white font-semibold text-lg shadow-lg transition duration-300"
                        >
                            Login
                        </button>
                    </form>
                    <!-- Error Message -->
                    @if(session('failed'))
                        <div class="mt-5 bg-red-50 border border-red-200 text-red-600 text-sm px-4 py-3 rounded-xl">
                            {{ session('failed') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <script>
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');

        togglePassword.addEventListener('click', function () {

            const type = passwordInput.getAttribute('type') === 'password'
                ? 'text'
                : 'password';

            passwordInput.setAttribute('type', type);

            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>

