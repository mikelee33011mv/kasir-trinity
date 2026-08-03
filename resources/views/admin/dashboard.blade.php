@extends('components.sidebar')
@section('content')
@section('title', 'Kategori')
<div class="mb-5">
    <h2 class="md:text-3xl text-xl font-semibold mb-1">Dashboard</h2>
    <p class="text-gray-600">Ringkasan Aktivitas Hari Ini</p>
</div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="shadow p-5 bg-white rounded-lg">
            <button class="p-2 bg-blue-200 rounded mb-3">
                <i class="fa-solid fa-arrow-trend-up text-blue-700 text-xl"></i>
            </button>
            <div>
                @if ($laporan->total_pendapatan)
                <h3 class="text-xl font-semibold">Rp {{number_format($laporan->total_pendapatan, 0, ',', '.') }}</h3>
                @else
                    <h3 class="text-xl font-semibold">0</h3>
                @endif
                <p class="font-sm text-gray-700">Total Pendapatan</p>
            </div>
        </div>
        <div class="shadow p-5 bg-white rounded-lg">
            <button class="p-2 bg-green-200 rounded mb-3">
                <i class="fa-solid fa-dollar-sign text-green-700 text-xl"></i>
            </button>
            <div>
                @if ($item)
                    <h3 class="text-xl font-semibold">{{$item}}</h3>
                @else 
                    <h3 class="text-xl font-semibold">0</h3>
                @endif
                <p class="font-sm text-gray-700">Total Item Terjual</p>
            </div>
        </div>
        <div class="shadow p-5 bg-white rounded-lg">
            <button class="p-2 bg-yellow-200 rounded mb-3">
                <i class="fa-solid fa-mug-hot text-yellow-700 text-xl"></i>
            </button>
            <div>
                @if ($menu)
                    <h3 class="text-xl font-semibold">{{$menu}}</h3>
                @else 
                    <h3 class="text-xl font-semibold">Belum ada menu</h3>
                @endif
                <p class="font-sm text-gray-700">Total Menu ({{$k}} kategori)</p>
            </div>
        </div>
    </div>

    <div class="my-3 p-5 bg-white rounded shadow">
        <div class="w-full h-75">
            <canvas id="myCart">
                {{-- cart perhari --}}
            </canvas>
        </div>
    </div>
{{-- table --}}
    <div class="bg-white rounded shadow p-5 overflow-x-scroll">
        <table class="w-full border border-gray-200 text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-3 py-2 text-left">No</th>
                    <th class="px-3 py-2 text-left">Item</th>
                    <th class="px-3 py-2 text-left">Metode Pembayaran</th>
                    <th class="px-3 py-2 text-left">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($table as $item)
                    <tr class="border-t">
                        <td class="px-3 py-2">{{ $loop->iteration }}</td>

                        <td class="px-3 py-2">
                            @foreach ($item->detailTransaksi as $detail)
                                <div>
                                    {{ $detail->menu->nama ?? '-' }} 
                                    (x{{ $detail->qty }})
                                </div>
                            @endforeach
                        </td>

                        <td class="px-3 py-2">
                            {{ $item->metode_bayar }}
                        </td>

                        <td class="px-3 py-2">
                            Rp {{ number_format($item->total, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-gray-500">
                            Tidak ada data
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const labels = @json($labels);
        const values = @json($values);

        new Chart(document.getElementById('myCart'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Transaksi',
                    data: values
                }]
            }
        })
    </script>
@endsection