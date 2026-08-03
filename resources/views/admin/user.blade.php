@extends('components.sidebar')
@section('title', 'Kelola User')
    
@section('content')
<div class="flex justify-between">
    <div class="mb-5">
        <h2 class="md:text-3xl text-xl font-semibold mb-1">Kelola User</h2>
        <p class="text-gray-600">Kelola akun pengguna sistem</p>
    </div>
    <div>
        <button id="openUser" type="button" class="p-2 rounded bg-blue-500 text-white">Tambahkan akun</button>
    </div>
</div>
<div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">

    {{-- Header --}}
    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
        <div>
            <h3 class="text-lg font-semibold text-gray-800">
                Daftar Akun
            </h3>
            <p class="text-sm text-gray-500">
                Kelola akun pengguna sistem
            </p>
        </div>

        <div class="text-sm text-gray-500">
            Total:
            <span class="font-semibold text-gray-700">
                {{ count($users) }}
            </span>
        </div>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto">

        <table class="min-w-full">

            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-gray-500">
                        No
                    </th>

                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-gray-500">
                        Pengguna
                    </th>

                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-gray-500">
                        Nama
                    </th>

                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-gray-500">
                        Role
                    </th>

                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-gray-500">
                        Status
                    </th>

                    <th class="px-6 py-4 text-center text-xs font-semibold uppercase text-gray-500">
                        Aksi
                    </th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">

                @forelse($users as $user)

                <tr class="hover:bg-blue-50 transition">

                    {{-- Nomor --}}
                    <td class="px-6 py-4 font-medium text-gray-700">
                        {{ $loop->iteration }}
                    </td>

                    {{-- Username --}}
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">

                            <div class="w-10 h-10 rounded-full bg-blue-500 text-white flex items-center justify-center font-semibold">
                                {{ strtoupper(substr($user->username, 0, 1)) }}
                            </div>

                            <div>
                                <p class="font-medium text-gray-800">
                                    {{ $user->username }}
                                </p>
                            </div>

                        </div>
                    </td>

                    {{-- Nama --}}
                    <td class="px-6 py-4 text-gray-700">
                        {{ $user->name }}
                    </td>

                    {{-- Role --}}
                    <td class="px-6 py-4">

                        @if($user->role == 'admin')
                            <span class="px-3 py-1 rounded-full bg-purple-100 text-purple-700 text-xs font-semibold">
                                Admin
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">
                                Kasir
                            </span>
                        @endif

                    </td>

                    {{-- Status --}}
                    <td class="px-6 py-4">

                        @if($user->status)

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

                    {{-- Aksi --}}
                    <td class="px-6 py-4">

                        <div class="flex justify-center gap-2 flex-wrap">

                            {{-- Toggle --}}
                            <form action="{{ route('toggle.status', $user->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <button
                                    type="submit"
                                    class="flex items-center gap-2 px-3 py-2 rounded-lg text-white text-sm transition
                                    {{ $user->status
                                    ? 'bg-gray-500 hover:bg-gray-600'
                                    : 'bg-green-500 hover:bg-green-600' }}">

                                    <i class="fa-solid {{ $user->status ? 'fa-ban' : 'fa-check' }}"></i>

                                    {{ $user->status ? 'Nonaktifkan' : 'Aktifkan' }}

                                </button>
                            </form>

                            {{-- Edit --}}
                            <button
                                class="btnEdit flex items-center gap-2 px-3 py-2 rounded-lg bg-blue-500 hover:bg-blue-600 text-white text-sm transition"
                                data-id="{{ $user->id }}"
                                data-username="{{ $user->username }}"
                                data-name="{{ $user->name }}">

                                <i class="fa-solid fa-pen"></i>
                                Edit

                            </button>
                        </div>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="6" class="py-12">

                        <div class="flex flex-col items-center gap-3">

                            <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center">
                                <i class="fa-solid fa-users text-2xl text-gray-400"></i>
                            </div>

                            <div class="text-center">

                                <h4 class="font-semibold text-gray-700">
                                    Belum Ada Akun
                                </h4>

                                <p class="text-sm text-gray-500">
                                    Silakan tambahkan akun terlebih dahulu.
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
{{-- MODAL --}}
<div  id="modalUser" class="fixed inset-0 hidden items-center justify-center bg-black/50 backdrop-blur-sm z-50 md:px-4 px-2">
    <div class="w-full max-w-lg bg-white rounded-3xl shadow-2xl p-7 relative animate-fadeIn">
        {{-- HEADER --}}
        <div class="md:mb-6 mb-2">
            <h2 class="md:text-2xl text-lg font-semibold text-blue-500">
                Tambahkan Akun
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Tambahkan akun admin atau kasir baru
            </p>
        </div>
        <form action="/user" method="POST" autocomplete="off">
            @csrf
            
            <div class="md:mb-4 mb-2">
                <label for="username" class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                <input type="text" id="username"  name="username" class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 transition" placeholder="Masukkan username" value="{{old('username')}}">
                @error('username', 'createUser')
                    <small class="text-red-600 mt-2">{{$message}}</small>
                @enderror
            </div>
            <div class="md:mb-4 mb-2">
                <label  for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama</label>
                <input type="text" id="name" name="name" class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 transition" placeholder="Masukkan nama kasir" value="{{old('name')}}">
                @error('name', 'createUser')
                    <small class="text-red-600 mt-2">{{$message}}</small>
                @enderror
            </div>
            {{-- Password --}}
            <div class="md:mb-4 mb-2">
                <label  for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                <input type="password" id="password" name="password" autocomplete="new-password" class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 transition" placeholder="Masukkan password">
                @error('password', 'createUser')
                    <small class="text-red-500 mt-1 block">
                        {{$message}}
                    </small>
                @enderror
            </div>
            <div class="md:mb-4 mb-2">
                <label  for="role" class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                <select name="role" id="role" class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    <option value="kasir" {{ old('role') == 'kasir' ? 'selected' : '' }}>Kasir</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
            <div id="email_field" class="hidden md:mb-5 mb-2">
                <label  for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Admin</label>
                <input type="email" id="email" name="email" class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 transition" placeholder="Masukkan email admin" value="{{old('email')}}">
                @error('email', 'createUser')
                    <small class="text-red-500 mt-1 block">
                        {{$message}}
                    </small>
                @enderror

            </div>
            <div class="flex items-center justify-end gap-3">
                <button type="button" id="closeUser" class="px-5 py-3 rounded-2xl bg-gray-200 text-gray-700 hover:bg-gray-300 transition hover:cursor-pointer">Batal</button>
                <button type="submit" class="px-5 py-3 rounded-2xl bg-linear-to-r from-blue-500 to-blue-600 text-white shadow-lg hover:shadow-blue-300/50 hover:scale-[1.02] transition duration-300 hover:cursor-pointer">Tambahkan</button>
            </div>
        </form>
    </div>
</div>

{{-- modal edit --}}
{{-- MODAL EDIT USER --}}
<div id="modalEdit" class="fixed inset-0 hidden items-center justify-center bg-black/50 backdrop-blur-sm z-50 px-4">
    <div class="w-full max-w-lg bg-white rounded-3xl shadow-2xl overflow-hidden animate-fadeIn">
        {{-- HEADER --}}
        <div class="flex items-center justify-between px-6 py-5 border-b border-gray-100">
            <div>
                <h2 class="text-2xl font-semibold text-blue-500">
                    Edit User
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Perbarui data akun kasir
                </p>
            </div>
            <button type="button" id="closeEdit" class="w-10 h-10 rounded-full hover:bg-gray-100 flex items-center justify-center text-gray-500 hover:text-gray-700 transition">✕</button>
        </div>
        {{-- FORM --}}
        <form action="" id="formEdit" method="POST" class="p-6" autocomplete="off">
            @csrf
            @method('PUT')
            {{-- id hidden --}}
            <input type="hidden" name="id" id="edit_id">
            {{-- NAMA --}}
            <div class="mb-5">
                <label for="edit_name" class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                <input type="text" value="{{old('name')}}" name="name" id="edit_name" class="w-full px-4 py-3 rounded-2xl border border-gray-200 bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition" placeholder="Masukkan nama lengkap">
                @error('name', 'editUser')
                    <small class="text-red-500 mt-1 block">
                        {{$message}}
                    </small>
                @enderror
            </div>
            {{-- USERNAME --}}
            <div class="mb-5">
                <label for="edit_username" class="block text-sm font-semibold text-gray-700 mb-2">Username</label>
                <input type="text" name="username" id="edit_username" value="{{old('username')}}" class="w-full px-4 py-3 rounded-2xl border border-gray-200 bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition" placeholder="Masukkan username">
                @error('username', 'editUser')
                    <small class="text-red-500 mt-1 block">
                        {{$message}}
                    </small>
                @enderror
            </div>
            {{-- PASSWORD --}}
            <div class="mb-6">
                <label for="edit_password" class="block text-sm font-semibold text-gray-700 mb-2">Password Baru</label>
                <input autocomplete="new-password" type="password" name="password" id="edit_password" class="w-full px-4 py-3 rounded-2xl border border-gray-200 bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition" placeholder="Kosongkan jika tidak ingin diubah"
                >
                @error('password', 'editUser')
                    <small class="text-red-500 mt-1 block">
                        {{$message}}
                    </small>
                @enderror
                <p class="text-xs text-gray-400 mt-2">
                    Biarkan kosong jika password tidak ingin diganti
                </p>
            </div>
            {{-- BUTTON --}}
            <div class="flex items-center justify-end gap-3">
                <button type="button" id="closeEditButton" class="px-5 py-3 rounded-2xl bg-gray-200 text-gray-700 font-medium hover:bg-gray-300 transition hover:cursor-pointer">Batal</button>
                <button type="submit" class="px-5 py-3 rounded-2xl bg-linear-to-r from-blue-500 to-blue-600 text-white font-medium shadow-lg hover:shadow-blue-300/50 hover:scale-[1.02] transition duration-300 hover:cursor-pointer">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
{{-- modal edit --}}
@if ($errors->createUser->any())
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            const modalUser = document.getElementById('modalUser');
            modalUser.classList.remove('hidden');
            modalUser.classList.add('flex');
        });
    </script>
@endif
@if ($errors->editUser->any())

    @foreach ($errors->editUser->all() as $error)

        <p>{{ $error }}</p>

    @endforeach

@endif
@endsection
