<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Kasir</title>
</head>
<body class="font-inter bg-gray-100">
    <nav class="w-full hidden shadow-md bg-white md:flex justify-between px-10 py-2 sticky top-0 z-50">
        <div class="flex gap-2 items-center">
             <div class="p-1 ">
                <img src="{{asset('image/logo_trinity.jpg')}}" alt="" class="w-15 rounded-full">
            </div>
            <a href="" class="text-xl font-semibold text-gray-800">Kasir Trinity</a>
        </div>
        <div class="flex items-center gap-4">
            <div class="flex items-center gap-2 px-5 py-2 rounded-md {{request()->routeIs('kasir') ? 'bg-blue-500 text-white' : 'hover:bg-gray-200'}}">
                <i class="fa-solid fa-cart-shopping" style="font-size: 12px;"></i>
                <a href="{{route('kasir')}}" class="">Pemesanan</a>
            </div>
            <div class=" flex items-center gap-2 px-5 py-2 rounded-md {{request()->routeIs('laporan') ? 'bg-blue-500 text-white' : 'hover:bg-gray-200'}}">
                    <i class="fa-regular fa-file-lines" style="font-size:12px;"></i>
                    <a href="{{route('laporan')}}" class="">Laporan transaksi</a>
            </div>
            <div class=" flex items-center gap-2 px-5 py-2 rounded-md text-red-600">
                <form action="{{route('logout')}}" method="POST">
                    @csrf
                    <button class="">
                        <span><i class="fa-solid fa-arrow-right-from-bracket"></i></span>
                        Keluar
                    </button>
                    
                </form>
            </div>
        </div>
    </nav>


    {{-- mobile --}}
    <nav class="md:hidden bg-white p-5 sticky top-0 z-50  shadow-md">
        <div class="flex justify-between items-center">
            <div class="flex gap-2 items-center">
                <div class="">
                    <img src="{{asset('image/logo_trinity.jpg')}}" alt="" class="w-10 rounded-full">
                </div>
                <a href="" class="text-lg font-semibold text-gray-800">Kasir Trinity</a>
            </div>
            <span id="toggleMenu" class="text-xl"><i class="fa-solid fa-bars"></i></span>
        </div>
        <div id="menu" class="overflow-hidden max-h-0 opacity-0 transition-all duration-300 ease-in-out">
            <div class="flex items-center gap-2 px-4 py-3 rounded-[10px] {{request()->routeIs('kasir') ? 'bg-blue-500 text-white' : 'hover:bg-gray-200'}}">
                    <i class="fa-solid fa-cart-shopping" style="font-size: 12px;"></i>
                    <a href="{{route('kasir')}}" class="">Pemesanan</a>
            </div>
            <div class="flex items-center gap-2 px-4 py-3 rounded-[10px] transition-colors {{request()->routeIs('laporan') ? 'bg-blue-500 text-white' : 'hover:bg-gray-200'}}">
                    <i class="fa-regular fa-file-lines" style="font-size:12px;"></i>
                    <a href="{{route('laporan')}}" class="">Laporan transaksi</a>
            </div>
            <div class=" flex items-center gap-2 px-5 py-2 rounded-md text-red-600">
                <form action="{{route('logout')}}" method="POST">
                    @csrf
                    <span><i class="fa-solid fa-arrow-right-from-bracket"></i></span>
                    <button class="">Keluar</button>
                </form>
            </div>
        </div>
    </nav>
    <main class="md:px-15 px-5 py-5">
        @yield('content')
    </main>
</body>
</html>