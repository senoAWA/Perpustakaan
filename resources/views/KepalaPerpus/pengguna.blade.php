@extends('layout.index')
@section('title', 'Daftar Pengguna')
@section('page_title', 'Daftar Pengguna')
@section('content')
<div class="p-6 bg-white rounded-lg shadow-md">
    <!-- Header: Search & Tambah -->
    <div class="flex justify-between items-center mb-6">
        <form action="/pengguna" method="GET" class="flex gap-2">
            <div class="relative">
                <input type="text" name="cari" placeholder="Cari Username, NIK/NIS, E..."
                    class="w-64 pl-10 pr-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition">
                <div class="absolute left-3 top-2.5 text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
            <button type="submit" class="px-6 py-2 bg-slate-800 text-white rounded-lg hover:bg-slate-700 transition">
                Cari
            </button>
        </form>

        <button
            class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path
                    d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6zM16 7a1 1 0 10-2 0v1h-1a1 1 0 100 2h1v1a1 1 0 102 0v-1h1a1 1 0 100-2h-1V7z" />
            </svg>
            Tambah Pengguna
        </button>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-gray-400 text-sm border-b">
                    <th class="pb-4 font-medium">Profil</th>
                    <th class="pb-4 font-medium">Username</th>
                    <th class="pb-4 font-medium">Nama Lengkap</th>
                    <th class="pb-4 font-medium">Email</th>
                    <th class="pb-4 font-medium text-center">No Telp</th>
                    <th class="pb-4 font-medium text-center">NIK/NIS</th>
                    <th class="pb-4 font-medium">Peran/Role</th>
                    <th class="pb-4 font-medium text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm text-gray-600">
                @foreach ($users as $user)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="py-4">
                            <div class="w-10 h-10 bg-gray-200 rounded flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400"
                                    fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                                </svg>
                            </div>
                        </td>
                        <td class="py-4">{{ $user->username }}</td>
                        <td class="py-4">{{ $user->name }}</td>
                        <td class="py-4 text-blue-500">{{ $user->email }}</td>
                        <td class="py-4 text-center">{{ $user->phone }}</td>
                        <td class="py-4 text-center">{{ $user->id_number }}</td>
                        <td class="py-4">
                            <span class="px-2 py-1 rounded-full bg-gray-100 text-xs">
                                {{ $user->role }}
                            </span>
                        </td>
                        <td class="py-4">
                            <div class="flex justify-center gap-2">
                                <button class="p-1 text-green-500 hover:bg-green-50 rounded" title="Detail">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                                <button class="p-1 text-orange-400 hover:bg-orange-50 rounded" title="Edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                </button>
                                <button class="p-1 text-red-500 hover:bg-red-50 rounded" title="Hapus">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6 flex justify-between items-center text-sm text-gray-500">
        <p>Showing 1 to 5 of 5 entries</p>
        <div class="flex border rounded overflow-hidden shadow-sm">
            <button class="px-3 py-1 border-r hover:bg-gray-100">&lt;</button>
            <button class="px-3 py-1 border-r bg-slate-800 text-white">1</button>
            <button class="px-3 py-1 border-r hover:bg-gray-100">2</button>
            <button class="px-3 py-1 hover:bg-gray-100">&gt;</button>
        </div>
    </div>
</div>
@endsection
