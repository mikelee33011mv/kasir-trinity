@extends('components.navbar')
@section('content')
    <div class="mt-10 w-full md:px-10" >
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 w-full">
            <div class="flex items-center gap-3 bg-white px-5 py-8 rounded-lg shadow">
                <div class="bg-blue-100 p-2 rounded ">
                    <i class="fa-solid fa-dollar-sign text-blue-500 text-3xl"></i>
                </div>
                <div>
                    <p class="text-gray-500">Total Penjualan Hari Ini</p>
                    <p class="font-bold text-2xl">{{ number_format($transaksis->sum('total'), 0, ',', '.') }}</p>
                </div>
            </div>
            <div class="flex items-center gap-3 bg-white p-5 rounded-lg shadow">
                <div class="bg-green-200 p-2 rounded ">
                    <i class="fa-solid fa-bag-shopping text-green-500 text-3xl"></i>
                </div>
                <div>
                    <p class="text-gray-500">Jumlah Transaksi</p>
                    <p class="font-bold text-2xl">{{$transaksis->count()}}</p>
                </div>
            </div>
            <div class="flex items-center gap-3 bg-white p-5 rounded-lg shadow">
                <div class="bg-purple-200 p-2 rounded ">
                    <i class="fa-solid fa-arrow-trend-up text-purple-500 text-3xl"></i>
                </div>
                <div>
                    <p class="text-gray-500">Rata-rata Transaksi</p>
                    <p class="font-bold text-2xl">{{ number_format($transaksis->avg('total'), 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
        <div class="p-10 bg-white shadow rounded-xl mt-10">
            <h2 class="text-xl font-semibold text-gray-700">Riwayat Transaksi</h2>
            <p class="text-sm mt-1 text-gray-600">Daftar Transaksi Hari Ini</p>

            <div class="rounded-xl border border-gray-200 overflow-y-auto pb-10 mt-5">
                <table class="w-full text-left ">
                    <thead class="bg-gray-100 text-gray-600 text-sm">
                        <th class="py-2 px-3 text-gray-600 ">No</th>
                        <th class="py-2 px-3 text-gray-600 ">Waktu</th>
                        <th class="py-2 px-3 text-gray-600 ">Jumlah</th>
                        <th class="py-2 px-3 text-gray-600 ">Total</th>
                        <th class="py-2 px-3 text-gray-600 ">Metode Pembayaran</th>
                        <th class="py-2 px-3 text-gray-600 ">Lihat Struk</th>
                    </thead>
                    <tbody>
                        @foreach ($transaksis as $trks)    
                        <tr class="border-b border-gray-300 hover:bg-gray-100 transition-all duration-200">
                            <td class="py-3 px-4 text-gray-600">{{$trks->kode_transaksi}}</td>
                            <td class="py-3 px-4 text-gray-600">{{$trks->created_at}}</td>
                            <td class="py-3 px-4 text-gray-600">{{$trks->jumlah_item}} Item</td>
                            <td class="py-3 px-4 text-gray-600">Rp {{number_format($trks->total, 0 , ',', '.')}}</td>
                            <td class="py-3 px-4 text-gray-600">{{$trks->metode_bayar}}</td>
                            <td class="py-3 px-4 text-gray-600">
                                <button class="view-struk flex items-center rounded-lg py-1 px-3  gap-2 hover:cursor-pointer hover:bg-blue-100 transition duration-200" 
                                data-id = "{{$trks->id}}">
                                    <i class="fa-regular fa-eye text-blue-600"></i>
                                    <p class="text-blue-500">Lihat Struk</p>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- modal struk --}}
    <div id="modal-struk" class="fixed left-0 top-1 h-screen overflow-y-auto w-full hidden items-center z-50 justify-center bg-black/50">
        <div class="h-150 overflow-y-auto">
            <div class="bg-white p-8 rounded-lg shadow">
                <h2 class="text-center font-semibold text-2xl">Struk Pembayaran</h2>
                
                <div class="my-5 flex items-center flex-col">
                    <h3 class="text-lg font-semibold">Nama Kasir</h3>
                    <p class="text-gray-700">Jl. SMPN 8 Gang Setia Kawan</p>
                    <p class="text-gray-700">Telp. 08229087</p>
                </div>
                <hr class="border-dashed">
                <div>
                    <h2 class="font-semibold text-lg my-3">Detail Pesanan</h2>
                    <div id="detail-pesanan">
    
                    </div>
                </div>
                <hr class="border-dashed">
                <div class="flex justify-between my-3">
                    <p class="font-bold text-xl text-gray-800">TOTAL</p>
                    <p class="font-bold text-xl" id="total"></p>
                </div>
                <hr class="border-dashed">
                <div class="flex justify-between my-3 items-center">
                    <p class="text-sm">Metode Pembayaran</p>
                    <p class="font-semibold text-gray-700" id="metode-bayar">Cash</p>
                </div>
                <hr class="border-dashed">
                <div class="text-center my-5">
                    <p>Terima kasih atas kunjungan Anda</p>
                    <p>Barang yang sudah dibeli tidak dapat dikembalikan</p>
                </div>
    
                <div class="flex flex-col gap-2">
                    <button class="py-3 rounded bg-blue-500 text-white hover:bg-blue-600 hover:cursor-pointer transition-all duration-200">Cetak Struk</button>
                    <button id="closeModal" class="py-3 rounded border border-gray-300 hover:border-gray-500 hover:cursor-pointer transition-all duration-200 ">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    {{-- modal struk --}}
@endsection