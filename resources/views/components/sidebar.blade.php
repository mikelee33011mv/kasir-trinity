<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" name="csrf-token" content="{{ csrf_token() }}">
    <title>Coffee POS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="bg-stone-100">

<div class="flex h-screen overflow-x-hidden">
    <aside id="sidebar"
    class="fixed top-0 left-0 h-full w-72 bg-white border-r border-gray-200
    flex flex-col transform -translate-x-full transition duration-300
    md:translate-x-0 md:static">
        {{-- Logo --}}
        <div class="px-6 py-5 border-b border-gray-200">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-blue-600 flex items-center justify-center shadow-md">
                    <i class="fa-solid fa-mug-hot text-white text-xl"></i>
                </div>
                <div>
                    <h2 class="text-xl font-semibold text-gray-600">
                        Admin
                    </h2>
                    <p class="text-gray-500">
                        POS Management
                    </p>
                </div>
            </div>
        </div>

        {{-- Menu --}}
        <div class="px-4 py-8 flex-1">

            <p class="text-xs font-bold tracking-[2px] text-gray-400 px-4 mb-6">
                MAIN MENU
            </p>

            <nav class="space-y-2">

                <a href="{{ route('dashboard') }}"
                class="flex items-center justify-between px-5 py-4 rounded-2xl transition-all
                {{ request()->routeIs('dashboard')
                ? 'bg-blue-600 text-white shadow-lg'
                : 'text-gray-700 hover:bg-blue-50' }}">

                    <div class="flex items-center gap-4">
                        <i class="fa-solid fa-table-cells-large"></i>
                        <span class="font-medium">Dashboard</span>
                    </div>

                    @if(request()->routeIs('dashboard'))
                        <i class="fa-solid fa-angle-right"></i>
                    @endif

                </a>

                <a href="{{ route('kategori.view') }}"
                class="flex items-center gap-4 px-5 py-4 rounded-2xl transition-all
                {{ request()->routeIs('kategori.view')
                ? 'bg-blue-600 text-white shadow-lg'
                : 'text-gray-700 hover:bg-blue-50' }}">

                    <i class="fa-solid fa-tag"></i>
                    <span class="font-medium">Manage Categories</span>
                </a>

                <a href="{{ route('menu') }}"
                class="flex items-center gap-4 px-5 py-4 rounded-2xl transition-all
                {{ request()->routeIs('menu')
                ? 'bg-blue-600 text-white shadow-lg'
                : 'text-gray-700 hover:bg-blue-50' }}">

                    <i class="fa-solid fa-utensils"></i>
                    <span class="font-medium">Manage Menu</span>
                </a>

                <a href="{{ route('laporan_admin') }}"
                class="flex items-center gap-4 px-5 py-4 rounded-2xl transition-all
                {{ request()->routeIs('laporan_admin')
                ? 'bg-blue-600 text-white shadow-lg'
                : 'text-gray-700 hover:bg-blue-50' }}">

                    <i class="fa-solid fa-chart-column"></i>
                    <span class="font-medium">Reports</span>
                </a>

                <a href="{{ route('user') }}"
                class="flex items-center gap-4 px-5 py-4 rounded-2xl transition-all
                {{ request()->routeIs('user')
                ? 'bg-blue-600 text-white shadow-lg'
                : 'text-gray-700 hover:bg-blue-50' }}">

                    <i class="fa-solid fa-users"></i>
                    <span class="font-medium">Account Management</span>
                </a>

            </nav>

        </div>

        {{-- Profile --}}
        <div class="p-4 border-t border-gray-200">

            <div class="bg-red-50 hover:bg-gray-100 text-center rounded-2xl p-4 flex items-center gap-3">
                <form action="/logout" method="POST">
                    @csrf

                    <button
                    class="text-red-400 hover:text-red-500 w-full transition">
                    Keluar
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </button>

                </form>

            </div>

        </div>
    </aside>
    <div class="flex-1 md:flex flex-col w-full">
        <header class="bg-white border-b border-gray-200 px-8 py-5 flex items-center justify-between">

            <button id="openBtn" class="md:hidden text-2xl text-gray-700">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    <div class="flex items-center gap-2">
                        <div class="flex justify-center items-center w-10 h-10 bg-blue-500 rounded-full">
                            <p class="text-white">{{ strtoupper(substr(auth()->user()->username,0,1)) }}</p>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-600">
                                {{ auth()->user()->username }}
                            </p>
                        </div>
                    </div>
                </h1>
            </div>

        </header>
        <main class="flex-1 p-8 overflow-y-auto">
            @yield('content')
        </main>
    </div>
</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const btn = document.getElementById('openBtn');
    const close = document.getElementById('closeBtn');

    btn.addEventListener('click', function() {
        sidebar.classList.toggle('-translate-x-full')
    })
    close.addEventListener('click', function() {
        sidebar.classList.toggle('-translate-x-full')
    })


</script>

</body>
</html>
