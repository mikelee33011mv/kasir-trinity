@extends('components.sidebar')
@section('content')    
@section('title', 'Kategori')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div>
        <div class="flex items-center gap-3">
            <div>
                <h2 class="text-2xl md:text-3xl font-semibold text-stone-800">
                    Kategori
                </h2>
                <p class="text-stone-500">
                    Kelola kategori menu Warkop Trinity
                </p>
            </div>
        </div>
    </div>
    <div class="flex items-center gap-3">
        <div class="hidden md:flex items-center gap-2 px-4 py-2 bg-white border border-stone-200 rounded-xl shadow-sm">
            <i class="fa-solid fa-layer-group text-blue-500"></i>
            <span class="text-sm text-stone-600">
                Total:
                <span class="font-semibold text-stone-800">
                    {{ count($categories) }}
                </span>
            </span>
        </div>
        <button
            id="tambahMdl"
            type="button"
            class="flex items-center gap-2 px-5 py-3 rounded-xl
            bg-linear-to-r from-blue-500 to-blue-600
            hover:from-blue-600 hover:to-blue-700
            text-white font-medium shadow-md hover:shadow-lg
            transition-all duration-300 hover:-translate-y-0.5 hover:cursor-pointer">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Kategori</span>
        </button>
    </div>
</div>
{{-- pemberitahuan --}}
@if (@session('success') || @session('failed') || $errors->any())
    <div id="notificationModal" class="fixed inset-0 flex items-center justify-center bg-black/50 z-50">
        <div id="modalContent" class="bg-white rounded-lg shadow-xl p-6 w-96 transform transition-all duration-300 scale-95 opacity-0">
            <div class="text-center">
                @if (@session('success'))
                    <h2 class="text-lg font-semibold text-green-600">Berhasil</h2>
                    <p class="mt-2 text-gray-600">{{session('success')}}</p>
                @endif

                @if (@session('failed'))
                    <h2 class="text-lg font-semibold text-red-600">Gagal</h2>
                    <p class="mt-2 text-gray-600">{{session('failed')}}</p>
                @endif
                @if ($errors->any())
                    <h2 class="text-lg font-semibold text-red-600">Gagal</h2>
                    <div class="mt-2 text-gray-600">
                        <ul class="space-y-1">
                            @foreach ($errors->all() as $err)
                                <li>{{$err}}</li>    
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endif
{{-- Table Kategori --}}
<div class="">
    <div class="bg-white rounded-2xl shadow-sm border border-stone-200 overflow-hidden">

        {{-- Header --}}
        <div class="px-6 py-4 border-b border-stone-200 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-stone-800">
                    Daftar Kategori
                </h3>
                <p class="text-sm text-stone-500">
                    Kelola kategori menu Warkop Trinity
                </p>
            </div>
            <form method="GET">
                <select name="status" onchange="this.form.submit()" class="border rounded-lg border-gray-200 px-3 py-2 text-sm">
                    <option value="active" {{ $filter == 'active' ? 'selected' : '' }}>
                        Kategori Aktif
                    </option>
                    <option value="all" {{ $filter == 'all' ? 'selected' : '' }}>
                        Semua Kategori
                    </option>
                        <option value="inactive" {{ $filter == 'inactive' ? 'selected' : '' }}>
                            Kategori Tidak Aktif
                        </option>
                </select>
            </form>
            {{-- <div class="flex gap-2">
                <a href="{{ route('kategori.view') }}"
                class="px-3 py-2 rounded-lg {{ $filter == 'all' ? 'bg-amber-600 text-white' : 'bg-gray-100' }}">
                    Semua
                </a>

                <a href="{{ route('kategori.view', ['status' => 'active']) }}"
                class="px-3 py-2 rounded-lg {{ $filter == 'active' ? 'bg-green-600 text-white' : 'bg-gray-100' }}">
                    Aktif
                </a>

                <a href="{{ route('kategori.view', ['status' => 'inactive']) }}"
                class="px-3 py-2 rounded-lg {{ $filter == 'inactive' ? 'bg-red-600 text-white' : 'bg-gray-100' }}">
                    Tidak Aktif
                </a>
            </div> --}}
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="min-w-full">

                <thead class="bg-stone-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-stone-600">
                            No
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-stone-600">
                            Nama Kategori
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-stone-600">
                            Status
                        </th>

                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-stone-600">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-stone-100">

                    @forelse ($categories as $c)
                    <tr class="hover:bg-stone-50 transition">

                        <td class="px-6 py-4 font-medium text-stone-700">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="font-medium text-stone-800">
                                {{ $c->nama }}
                            </span>
                        </td>

                        <td class="px-6 py-4">
                            @if ($c->status)
                                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                    <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                                    <span class="w-2 h-2 rounded-full bg-gray-500"></span>
                                    Nonaktif
                                </span>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">

                                {{-- Edit --}}
                                <button
                                    onclick="openEditModal({{ $c->id }}, '{{ $c->nama }}')"
                                    class="flex items-center gap-2 px-3 py-2 rounded-lg bg-blue-500 hover:bg-blue-600 text-white text-sm transition">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                    Edit
                                </button>

                                {{-- Toggle --}}
                                <form action="{{ route('kategori.toggle', $c->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-white transition
                                        {{ $c->status
                                            ? 'bg-stone-500 hover:bg-stone-600'
                                            : 'bg-green-500 hover:bg-green-600' }}">

                                        <i class="fa-solid {{ $c->status ? 'fa-ban' : 'fa-check' }}"></i>

                                        {{ $c->status ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>
                    @empty

                    <tr>
                        <td colspan="4" class="py-12 text-center">

                            <div class="flex flex-col items-center gap-3">

                                <div class="w-16 h-16 rounded-full bg-stone-100 flex items-center justify-center">
                                    <i class="fa-regular fa-folder-open text-2xl text-stone-400"></i>
                                </div>

                                <div>
                                    <h4 class="font-semibold text-stone-700">
                                        Belum Ada Kategori
                                    </h4>

                                    <p class="text-sm text-stone-500">
                                        Silakan tambahkan kategori terlebih dahulu.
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
</div>
{{-- modal tambah kategori --}}
<div id="modalTambahKategori" class="fixed left-0 top-0 transition-all ease-in-out duration-200 hidden justify-center items-center w-full h-screen px-5 bg-black/50 ">
    <div id="modalBox" class="bg-white w-96 rounded-xl shadow-xl p-6 transform scale-95 opacity-0 transition-all duration-300 ease-in-out">
        <h2 class="text-center font-semibold mb-4 text-lg ">Tambah Kategori</h2>
        <form action="/kategori" method="post">
            @csrf
            <div class="mb-3">
                <label for="nama" class="block mb-0.5">Nama Kategori</label>
                <input type="text" name="nama" id="nama" class="border border-gray-500 rounded px-2 py-1.5 w-full">
            </div>
            <div class="mb-3 flex justify-end gap-2.5">
                <button type="submit" class="px-2 py-1.5 rounded bg-blue-500 text-white hover:bg-blue-600 hover:cursor-pointer">Tambahkan</button>
                <button id="tutupModalKategori" type="button" class="px-2 py-1.5 rounded bg-gray-500 text-white hover:bg-gray-600 hover:cursor-pointer">Batal</button>
            </div>
        </form>
    </div>
</div>
{{-- modal edit kategori --}}
<div id="editKategori" class="fixed left-0 top-0 transition-all ease-in-out duration-200 hidden justify-center items-center w-full h-screen px-5 bg-black/50 ">
    <div id="modalBox" class="bg-white w-96 rounded-xl shadow-xl p-6 transform scale-95  transition-all duration-300 ease-in-out">
        <h2 class="text-center font-semibold mb-4 text-lg ">Edit Kategori</h2>
        <form id="editForm" method="post" action="">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="editNama" class="block mb-0.5">Nama Kategori</label>
                <input type="text" name="nama" id="editNama" class="border border-gray-500 rounded px-2 py-1.5 w-full">
            </div>
            <div class="mb-3 flex justify-end gap-2.5">
                <button type="submit" class="px-2 py-1.5 rounded bg-blue-500 text-white hover:bg-blue-600 hover:cursor-pointer">Tambahkan</button>
                <button onclick="closeEditModal()" type="button" class="px-2 py-1.5 rounded bg-gray-500 text-white hover:bg-gray-600 hover:cursor-pointer">Batal</button>
            </div>
        </form>
    </div>
</div>
@endsection()
