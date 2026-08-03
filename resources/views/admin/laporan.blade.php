@extends('components.sidebar')
@section('content')
@section('title', 'Laporan Transaksi')

<div class="mb-5 flex justify-between items-center">
    <div>
        <h2 class="md:text-3xl text-xl font-semibold mb-1">Laporan</h2>
        <p class="text-gray-600">Berisi Laporan Transaksi</p>
    </div>
    
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    {{-- total transaksi --}}
    <div class="p-5 shadow bg-white rounded ">
        <p>Total Transaksi</p>
        <h2>{{ $data->count() }}</h2>
    </div>
    {{-- total pendapatan --}}
    <div class="p-5 shadow bg-white rounded ">
        <p>Total Pendapatan</p>
        <h2>Rp {{ number_format($data->sum('total'), 0, ',', '.') }}</h2>
    </div>
    {{-- rata rata pertransaksi --}}
    <div class="p-5 shadow bg-white rounded ">
        <p>Rata rata transaksi</p>
        <h2>{{ number_format($data->avg('total'), 0, ',', '.') }}</h2>
    </div>
</div>

{{-- filter tools --}}
<div class="mt-5 rounded bg-white p-5 shadow">
    <div class="flex items-center justify-between gap-2 text-yellow-600 mb-3">
        <div>
            <i class="fa-solid fa-filter"></i>
            <h2 class="text-lg font-semibold ">Filter Laporan</h2>
        </div>
        <div>
            <button class="px-3 py-2 rounded text-white shadow bg-green-600"> 
                <a href="{{ route('laporan.export', [
                    'date_from' => request('date_from'),
                    'date_to' => request('date_to'),
                    'kasir' => request('kasir')
                ]) }}"
                class="px-3 py-2 rounded text-white shadow bg-green-600 inline-block">

                    <span><i class="fa-solid fa-download"></i></span>
                    Cetak Laporan Excel
                </a>
            </button>
        </div>
    </div>
    <form action="{{route('laporan_admin')}}" method="GET">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="mb-2">
                <label for="date_from" class="block text-gray-700 mb-1">Mulai dari</label>
                <input type="date" name="date_from" class="border px-3 py-2 rounded border-gray-500 w-full"
                value="{{old('date_from', request('date_from'))}}" >
            </div>
            <div class="mb-2">
                <label for="date_to" class="block text-gray-700 mb-1">Sampai</label>
                <input type="date" name="date_to" class="border px-3 py-2 rounded border-gray-500 w-full"
                value="{{old('date_to', request('date_to'))}}">
            </div>
            <div class="mb-2">
                <label for="date_to" class="block text-gray-700 mb-1">Kasir</label>
                <select name="kasir" id="kasir"
                class="border px-3 py-2 rounded border-gray-500 w-full">
                <option value="">Semua</option>
                @foreach ($cashiers as $item)
                    <option value="{{ $item->id }}"
                        {{ old('kasir', $cashier) == $item->id ? 'selected' : '' }}>
                        {{ $item->username }}
                    </option>
                @endforeach
                </select>
            </div>
            <div class="mb-2 flex items-end ">
                <button type="submit" class="px-3 py-3 rounded bg-blue-600 font-semibold text-white w-full cursor-pointer">Terapkan</button>
            </div>
        </div>

    </form>
</div>
{{-- table laporan --}}
<div class="bg-white rounded shadow p-5 overflow-x-scroll">
    <table class="w-full border border-gray-200 text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-3 py-2 text-left">No</th>
                <th class="px-3 py-2 text-left">Item</th>
                <th class="px-3 py-2 text-left">Metode Pembayaran</th>
                <th class="px-3 py-2 text-left">Total</th>
                <th class="px-3 py-2 text-left">Waktu</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $item)    
            <tr class="border-t">
                <td class="px-3 py-2">{{$loop->iteration}}</td>
                <td class="px-3 py-2">
                    @foreach ($item->detailTransaksi as $detail)
                        <div>
                            {{$detail->menu->nama}}
                            x ({{$detail->qty}})
                        </div>
                    @endforeach
                </td>
                <td class="px-3 py-2">{{$item->metode_bayar}}</td>
                <td class="px-3 py-2">Rp {{number_format($item->total, 0, ',', '.')}}</td>
                <td class="px-3 py-2">{{$item->created_at}}</td>
            </tr>
            @empty

            <tr>
                <td colspan="5" class="p-3 text-center text-gray-500">
                        Data tidak ditemukan
                </td>
            </tr>            
            @endforelse
        </tbody>
    </table>
</div>




@endsection