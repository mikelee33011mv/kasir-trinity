@extends('components.sidebar')
@section('title', 'Menu')
@section('content')   
    <div class="flex justify-between">
        <div class="mb-5">
            <h2 class="md:text-3xl text-xl font-semibold mb-1">Dashboard</h2>
            <p class="text-gray-600">Ringkasan Aktivitas Hari Ini</p>
        </div>
        <div class="mb-3 flex gap-2 items-center">
            <div class="hidden md:flex items-center gap-2 px-4 py-2 bg-white border border-stone-200 rounded-xl shadow-sm">
                <i class="fa-solid fa-layer-group text-blue-500"></i>
                <span class="text-sm text-stone-600">
                    Total:
                    <span class="font-semibold text-stone-800">
                        {{ count($categories) }}
                    </span>
                </span>
            </div>
            <button id="openMenu" class="flex items-center gap-2 px-5 py-3 rounded-xl
            bg-linear-to-r from-blue-500 to-blue-600
            hover:from-blue-600 hover:to-blue-700
            text-white font-medium shadow-md hover:shadow-lg
            transition-all duration-300 hover:-translate-y-0.5 hover:cursor-pointer">Tambah Menu</button>
        </div>
    </div> 

    @if (@session('success') || @session('failed') || $errors->any())    
        <div id="notificationModal" class="fixed inset-0 flex items-center justify-center bg-black/50 z-50">
            <div id="modalContent" class="bg-white rounded-lg shadow-xl p-6 w-96 transform transition-all duration-300 scale-95 opacity-0">
                <div class="text-center">
                    @if (@session('success'))
                        <h2 class="text-lg font-semibold text-green-600">Berhasil</h2>
                        <p class="mt-2 text-gray-600">{{ session('success') }}</p>
                    @endif

                    @if(@session('failed'))  
                        <h2 class="text-lg font-semibold text-red-600">Gagal</h2>
                        <p class="mt-2 text-gray-600">{{ session('failed') }}</p>
                    @endif
                    @if ($errors->any())
                        <h2 class="text-lg font-semibold text-red-600">Gagal</h2>
                        <div class="mt-2 text-gray-600">
                            <ul class="space-y-1">
                                @foreach ($errors as $error)
                                    <li>{{$error}}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif        
{{--table menu  --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">

    {{-- Header Table --}}
    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
        <div>
            <h3 class="text-lg font-semibold text-gray-800">
                Daftar Menu
            </h3>
            <p class="text-sm text-gray-500">
                Kelola seluruh menu yang tersedia
            </p>
        </div>

        <form method="GET">
            <select name="status" onchange="this.form.submit()" class="border rounded-lg border-gray-200 px-3 py-2 text-sm">
                <option value="active" {{ $filter == 'active' ? 'selected' : '' }}>
                    Menu Aktif
                </option>
                <option value="all" {{ $filter == 'all' ? 'selected' : '' }}>
                    Semua Menu
                </option>
                    <option value="inactive" {{ $filter == 'inactive' ? 'selected' : '' }}>
                        Menu Tidak Aktif
                    </option>
            </select>
        </form>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto">

        <table class="min-w-full">

            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-gray-500">No</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-gray-500">Menu</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-gray-500">Kategori</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-gray-500">Harga</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-gray-500">Status</th>
                    <th class="px-6 py-4 text-center text-xs font-semibold uppercase text-gray-500">Gambar</th>
                    <th class="px-6 py-4 text-center text-xs font-semibold uppercase text-gray-500">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">

                @forelse($menus as $menu)

                <tr class="hover:bg-blue-50 transition">

                    {{-- Nomor --}}
                    <td class="px-6 py-4 font-medium text-gray-700">
                        {{ $loop->iteration }}
                    </td>

                    {{-- Nama Menu --}}
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-800">
                            {{ $menu->nama }}
                        </div>
                    </td>

                    {{-- Kategori --}}
                    <td class="px-6 py-4 text-gray-600">
                        {{ $menu->categories->nama ?? '-' }}
                    </td>

                    {{-- Harga --}}
                    <td class="px-6 py-4 font-medium text-blue-600">
                        Rp {{ number_format($menu->harga,0,',','.') }}
                    </td>

                    {{-- Status --}}
                    <td class="px-6 py-4">
                        @if($menu->status)
                            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                                <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-gray-100 text-gray-600 text-xs font-semibold">
                                <span class="w-2 h-2 rounded-full bg-gray-500"></span>
                                Nonaktif
                            </span>
                        @endif
                    </td>

                    {{-- Gambar --}}
                    <td class="px-6 py-4">

                        <div class="flex justify-center">

                            @if($menu->gambar)
                                <img
                                    src="{{ asset('storage/'.$menu->gambar) }}"
                                    class="w-16 h-16 rounded-xl object-cover border border-gray-200 shadow-sm">
                            @else
                                <div class="w-16 h-16 rounded-xl bg-gray-100 flex items-center justify-center">
                                    <i class="fa-regular fa-image text-gray-400"></i>
                                </div>
                            @endif

                        </div>

                    </td>

                    {{-- Aksi --}}
                    <td class="px-6 py-4">

                        <div class="flex justify-center gap-2 flex-wrap">

                            {{-- Edit --}}
                            <button
                                class="btnEdit flex items-center gap-2 md:px-3 md:py-2 px-2 py-1.5 rounded-lg bg-blue-500 hover:bg-blue-600 text-white md:text-sm text-xs transition"
                                data-id="{{$menu->id}}"
                                data-nama="{{$menu->nama}}"
                                data-kategori="{{$menu->id_kategori}}"
                                data-harga="{{$menu->harga}}"
                                data-gambar="{{asset('storage/' . $menu->gambar)}}">

                                <i class="fa-solid fa-pen"></i>
                                Edit

                            </button>

                            {{-- Toggle Status --}}
                            <form action="{{route('menu.toggle', $menu->id)}}" method="POST">
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="flex items-center gap-2 md:px-3 md:py-2 px-2 py-1.5 rounded-lg text-sm text-white transition
                                    {{ $menu->status
                                    ? 'bg-gray-500 hover:bg-gray-600'
                                    : 'bg-green-500 hover:bg-green-600' }}">
                                    <i class="fa-solid {{ $menu->status ? 'fa-ban' : 'fa-check' }}"></i>
                                    {{ $menu->status ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                            {{-- Delete --}}
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="py-12">
                        <div class="flex flex-col items-center gap-3">
                            <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center">
                                <i class="fa-solid fa-mug-hot text-2xl text-gray-400"></i>
                            </div>
                            <div class="text-center">
                                <h4 class="font-semibold text-gray-700">
                                    Belum Ada Menu
                                </h4>
                                <p class="text-sm text-gray-500">
                                    Silakan tambahkan menu terlebih dahulu.
                                </p>
                            </div>
                        </div>
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>
{{-- modal tambah menu --}}
    <div id="modalMenu" class="fixed top-0 left-0 hidden justify-center items-center h-screen w-full bg-black/50">
        <div id="contentModalMenu" class="p-5 md:w-130 w-100 bg-white rounded shadow">
            <h2 class="text-center text-2xl font-semibold text-blue-500 mb-3">Tambahkan Menu</h2>
            <form action="/menu" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="nama" class="block mb-1">Nama Menu</label>
                    <input type="text" name="nama" id="nama" class="w-full rounded border p-1.5" value="{{ old('nama') }}">
                    @error('nama')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="id_kategori" class="block mb-1">Kategori</label>
                    <select name="id_kategori" id="id_kategori" class="w-full rounded p-1.5 border">
                        <option value="">Pilih Kategori</option>
                        @foreach ($categories as $c)
                            <option value="{{$c->id}}" {{ old('id_kategori') == $c->id ? 'selected' : '' }}>{{$c->nama}}</option>
                        @endforeach
                    </select>
                    @error('id_kategori')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="harga" class="block mb-1">Harga</label>
                    <input type="text" name="harga" id="harga" class="w-full rounded border p-1.5" value="{{ old('harga') }}">
                    @error('harga')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="gambar" class="block mb-1">Gambar</label>
                    <input type="file" name="gambar" id="gambar" class="w-full rounded border p-1.5">
                </div>
                <div class="mb-3">
                    <button type="submit" class="px-2 py-1 rounded text-white bg-blue-500 hover:bg-blue-600 hover:cursor-pointer">Tambahkan</button>
                    <button id="closeModalMenu" type="button" class="px-2 py-1 rounded text-white bg-gray-500 hover:bg-gray-600 hover:cursor-pointer">Batal</button>
                </div>
            </form>
        </div>
    </div>
    {{-- modal edit menu --}}
    <div id="editMenu" class="fixed top-0 left-0 w-full h-screen hidden justify-center items-center bg-black/50">
        <div class="bg-white md:w-140 w-100 p-5 rounded ">
            <h2 class="text-center text-blue-500 font-semibold text-2xl">Edit Menu</h2>
            <form id="formEdit" action="" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" id="menu_id" value="{{ session('edit_menu') }}">
                <div class="mb-3">
                    <label for="nama" class="block mb-1">Nama Menu</label>
                    <input type="text" name="nama" id="namaEdit" class="w-full rounded border p-1.5" value="{{ old('nama') }}">
                    @error('nama', 'updateMenu')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="id_kategori" class="block mb-1">Kategori</label>
                    <select name="id_kategori" id="kategoriEdit" class="w-full rounded p-1.5 border">
                        <option value="">Pilih Kategori</option>
                        @foreach ($categories as $c)
                            <option  value="{{$c->id}}" {{ old('id_kategori') == $c->id ? 'selected' : '' }}>{{$c->nama}}</option>
                        @endforeach
                    </select>
                    @error('id_kategori', 'updateMenu')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="harga" class="block mb-1">Harga</label>
                    <input type="text" name="harga" id="hargaEdit" class="w-full rounded border p-1.5" value="{{ old('harga') }}">
                    @error('harga', 'updateMenu')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block mb-1">Gambar Lama</label>
                    <img id="previewGambar" src="" class="w-32 rounded border">
                </div>
                <div class="mb-3">
                    <label for="gambar" class="block mb-1">Gambar</label>
                    <input type="file" name="gambar" id="gambar" class="w-full rounded border p-1.5" value="{{ old('gambar') }}">
                    @error('gambar', 'updateMenu')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-3">
                    <button type="submit" class="px-2 py-1 rounded text-white bg-blue-500 hover:bg-blue-600 hover:cursor-pointer">Tambahkan</button>
                    <button id="closeMdlDlt" type="button" class="px-2 py-1 rounded text-white bg-gray-500 hover:bg-gray-600 hover:cursor-pointer">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <div id="openDelete" class="fixed left-0 top-0 hidden justify-center items-center w-full h-screen bg-black/50 ">
        <div class="p-5 w-100 bg-white shadow rounded">
            <form action="" method="POST" id="formDelete">
                @csrf
                @method('DELETE')
                <h2 class="text-center font-semibold text-xl text-red-500 mb-3">Hapus data</h2>
                <p class="">Apakah anda yakin ingin menghapus data <span id="menu" class="font-bold"> </span>?</p>
                <div class="my-3 flex gap-2">
                    <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:cursor-pointer hover:bg-red-600">Hapus</button>
                    <button type="button" id="closeDltBtn" class="bg-gray-500 text-white px-3 py-1 rounded hover:cursor-pointer hover:bg-gray-600">Batal</button>
                </div>
            </form>
        </div>
    </div>
    @if ($errors->storeMenu->any())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                document.getElementById('modalMenu').classList.remove('hidden');
                document.getElementById('modalMenu').classList.add('flex');
            });
        </script>
    @endif
    @if ($errors->updateMenu->any())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                document.getElementById('editMenu').classList.remove('hidden');
                document.getElementById('editMenu').classList.add('flex');
            });
        </script>
    @endif
@endsection
