@extends('components.navbar')
@section('content')
    <div class="md:mt-10 grid md:grid-cols-4 gap-6  grid-cols-1  md:px-10 px-5" >

        <!-- LEFT SIDE -->
        <div class="col-span-3 mb-10">
            <div class="mb-6">
                <input id="cari-produk" type="text" placeholder="Cari produk..." class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-sm">
            </div>
            <div class="flex gap-3 mb-6">
                <div class="flex gap-2 overflow-x-auto pb-2 -mx-4 px-4 sm:mx-0 sm:px-0 sm:flex-wrap">
                    <button data-kategori = "semua" class="kategori px-5 py-2 bg-blue-600 text-white rounded-xl shadow hover:cursor-pointer">
                        Semua
                    </button>
                    @foreach ($categories as $c)
                    <button data-kategori ="{{$c->nama}}"  class="kategori bg-white px-5 py-2.5 rounded-[10px] transition-all whitespace-nowrap">{{$c->nama}}</button>
                    @endforeach
                </div>    
            </div>
            <div class="h-100 overflow-y-auto pb-10">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    @foreach ($menus as $menu)    
                    <div data-nama = "{{$menu->nama}}" data-kategori = "{{$menu->categories->nama}}" class="menu bg-white rounded-2xl shadow-md overflow-hidden transition-all duration-300 opacity-100 scale-100">
                        <img src="{{asset('storage/' . $menu->gambar)}}" class="h-32 w-full object-cover">
                        <div class="p-4">
                            <h3 class=" text-lg">{{$menu->nama}}</h3>
                            <p class=" kategori-menu text-gray-400 text-sm mb-3">{{$menu->categories->nama}}</p>
        
                            <div class="flex items-center justify-between">
                                <span class="font-semibold text-lg">{{number_format($menu->harga, 0, ',' . '.')}}</span>
                                <button class="add-to-cart bg-blue-600 text-white w-10 h-10 rounded-lg flex items-center justify-center hover:bg-blue-700"
                                    data-id = "{{$menu->id}}"
                                    data-nama = "{{$menu->nama}}"
                                    data-harga = "{{$menu->harga}}"
                                    data-gambar = "{{'storage/' . $menu->gambar}}"
                                >
                                    +
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div id="cart-panel"
            class="fixed md:static lg:sticky lg:top-20 
                    bottom-0 left-0 right-0 z-50 md:z-auto
                    translate-y-full md:translate-y-0
                    transition-transform duration-300">
            <div class="w-full md:h-120 h-screen md:w-90 bg-white rounded-t-2xl md:rounded-2xl shadow-xl p-5 flex flex-col">
                
                <div class="flex justify-between">
                    <h2 class="text-xl font-semibold mb-6">Keranjang</h2>
                    <button id="close" class="md:hidden">
                        <i class="fa-solid fa-xmark text-xl"></i>
                    </button>
                </div>
                <div class="overflow-y-auto h-100 md:h-50 mb-5">
                    <div id="cart-items"></div>
                </div>
                <hr class="mb-6">
                <div class="flex justify-between font-semibold text-lg mb-6">
                    <span>Total</span>
                    <span id="total">Rp 0</span>
                </div>
                <button id="btn-bayar" class="bg-blue-600 text-white py-3 rounded-xl mb-3 hover:bg-blue-700">
                    Bayar
                </button>
                <button id="reset-cart" class="bg-gray-200 py-3 rounded-xl hover:bg-gray-300">
                    Reset
                </button>
            </div>
        </div>
    </div>


    {{-- modal konfirmasi bayar --}}
    <div id="modal-bayar" class="fixed left-0 top-0 hidden justify-center items-center h-screen w-full bg-black/50 z-50">
        <div class="bg-white shadow p-5 w-110 py-10 rounded-lg">
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-2xl">Pembayaran</h2>
                <i id="close-payment" class="fa-solid fa-xmark hover:cursor-pointer text-xl" style="color: #696464;"></i>
            </div>
            <div class="my-10 text-center">
                <p class="text-gray-600">Total Pembayaran</p>
                <h2 id="modal-total" class="text-3xl font-semibold">0</h2>
            </div>
            <div class="mb-5">
                <p class="text-gray-600 mb-2">Metode pembayaran</p>
                <div class="text-3xl flex flex-col gap-3 justify-around">
                    <button type="button" class="metode px-10 border-2 border-gray-500 rounded shadow transition-all duration-300 ease-in-out" id="btn-cash" data-method="cash">
                        <i class="fa-solid fa-money-bill text-gray-500" style=""></i>
                        <p class="text-sm font-semibold">Cash</p>
                    </button>
                    <button type="button" class="metode px-10 py-3 border-2 border-gray-500 rounded shadow" data-method="qris">
                        <i class="fa-solid fa-mobile text-gray-500" style=""></i>
                        <p class="text-sm font-semibold">Qris</p>
                    </button>
                    {{-- <button type="button" class="metode px-10 border-2 border-gray-500 rounded shadow" data-method="transfer">
                        <i class="fa-solid fa-credit-card text-gray-500" style=""></i>
                        <p class="text-sm font-semibold">Transfer</p>
                    </button> --}}
                </div>
            </div>
            {{-- metode cash --}}
            <div id="cash-section" class="hidden my-5 opacity-0 scale-95 pointer-events-none 
            transition-all duration-300 ease-in-out mt-5">
                <div class="mb-3">
                    <p class="mb-1 text-gray-700 font-semibold">Uang Diterima</p>
                    <input type="number" 
                    class="w-full rounded px-5 py-2 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500  bg-gray-50"
                    placeholder="0"
                    id="cash-input">  
                </div>
                <div>
                    <div class="py-3 px-2 bg-green-100 rounded ">
                        <p class="mb-1 text-gray-700 font-thin">Kembalian</p>
                        <p class="text-2xl text-green-700 font-semibold" id="change-amount">0</p>
                        {{-- pesan kalo uang ga cukup --}}
                        <p id="cash-warning" class="hidden text-red-500 text-xs">Uang tidak cukup</p>
                    </div>
                </div>
            </div>
            <button type="submit" id="btn-confirm" class="w-full py-3 bg-blue-600 rounded-lg shadow text-white hover:cursor-pointer disabled:bg-gray-500
            disabled:cursor-not-allowed
            ">Bayar</button>
        </div>
    </div>

    <div id="toggle-cart" class="md:hidden fixed flex bottom-13 right-10">
        <button class="bg-blue-600 text-white p-3 rounded-lg shadow-lg shadow-blue-500/50 hover:bg-blue-700 flex items-center gap-2" id="mobile-cart-btn">
             Keranjang
             <
            <span class="w-4 h-4"><i class="fa-solid fa-cart-shopping"></i></span>
        </button>
    </div>

    {{-- modal qris --}}
    <div id="modal-qris" class="hidden fixed inset-0 bg-black/50 items-center justify-center z-50">
        <div class="bg-white w-full max-w-md rounded-2xl shadow-xl p-6 text-center">
            <h2 class="text-2xl font-bold mb-2">
                Pembayaran QRIS
            </h2>
            <p class="text-gray-500 text-sm mb-4">
                Silakan scan QR Code untuk melakukan pembayaran
            </p>
            <div class="flex justify-center">
                <img
                    id="qris-image"
                    class="w-64 h-64 object-contain border rounded-lg p-2"
                    alt="QRIS">
            </div>
            <p
                id="payment-status"
                class="mt-4 text-yellow-600 font-semibold">
                Menunggu pembayaran...
            </p>
            <div class="mt-4 text-sm text-gray-500">
                Invoice:
                <span id="invoice-number"></span>
            </div>
            <button
                id="close-qris"
                class="mt-6 w-full bg-red-500 hover:bg-red-600 text-white py-2 rounded-lg">
                Batal
            </button>
        </div>
    </div>
    {{-- modal qris --}}

    <script>
        const cart = document.getElementById('cart-panel');
        const btn = document.getElementById('toggle-cart');
        const closeBtn = document.getElementById('close');

        btn.addEventListener('click', () => {
            cart.classList.toggle('translate-y-full');
        });

        closeBtn.addEventListener('click', () => {
            cart.classList.add('translate-y-full');
        });
    </script>
@endsection