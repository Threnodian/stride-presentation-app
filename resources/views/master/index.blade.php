@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
    <div>
        <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Master Tutorials</h2>
        <p class="text-sm text-gray-500 mt-0.5">Kelola kerangka presentasi dan modul praktikum Anda.</p>
    </div>
    <a href="{{ route('master.create') }}" class="bg-[#2da44e] text-white px-4 py-2 rounded-md hover:bg-[#2c974b] transition text-sm font-semibold shadow-sm flex items-center gap-2">
        <i class="fa-solid fa-plus"></i> Tambah Panduan
    </a>
</div>

{{-- Filter & Search Bar --}}
<form method="GET" action="{{ route('master.index') }}" class="bg-white border border-gray-200 rounded-lg p-4 mb-4 shadow-sm">
    <div class="flex flex-col md:flex-row gap-4 items-end">

        {{-- Search Input --}}
        <div class="flex-1 w-full">
            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5 ml-1">Cari</label>
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul atau creator..."
                    class="w-full border border-gray-300 rounded-md pl-9 pr-3 py-1.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition placeholder:text-gray-400">
            </div>
        </div>

        {{-- Course Filter --}}
        <div class="w-full md:w-48">
            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5 ml-1">Mata Kuliah</label>
            <select name="kode_matkul" onchange="this.form.submit()"
                class="w-full border border-gray-300 rounded-md px-3 py-1.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none transition bg-white cursor-pointer">
                <option value="">Semua Mata Kuliah</option>
                @foreach($matkulList as $kode)
                    <option value="{{ $kode }}" {{ request('kode_matkul') == $kode ? 'selected' : '' }}>{{ $kode }}</option>
                @endforeach
            </select>
        </div>

        {{-- Sort Filter --}}
        <div class="w-full md:w-40">
            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5 ml-1">Urutkan</label>
            <select name="sort" onchange="this.form.submit()"
                class="w-full border border-gray-300 rounded-md px-3 py-1.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none transition bg-white cursor-pointer">
                <option value="newest" {{ request('sort', 'newest') == 'newest' ? 'selected' : '' }}>Terbaru</option>
                <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Terlama</option>
                <option value="az" {{ request('sort') == 'az' ? 'selected' : '' }}>A — Z</option>
            </select>
        </div>

        {{-- Reset Button (Only shows if filtering) --}}
        <div class="flex gap-2">
            <button type="submit" class="bg-gray-800 text-white px-4 py-1.5 rounded-md hover:bg-black transition text-sm font-semibold">
                Terapkan
            </button>
            @if(request()->anyFilled(['search', 'kode_matkul']) || (request('sort') && request('sort') !== 'newest'))
                <a href="{{ route('master.index') }}" class="bg-gray-100 text-gray-500 px-3 py-1.5 rounded-md hover:bg-gray-200 transition" title="Clear Filters">
                    <i class="fa-solid fa-xmark"></i>
                </a>
            @endif
        </div>
    </div>
</form>

<div class="flex items-center justify-between mb-3 px-1">
    <p class="text-[11px] text-gray-400 font-medium uppercase tracking-wider">
        Showing <span class="text-gray-700 font-bold">{{ $masters->count() }}</span> results
    </p>
</div>

{{-- Main Table --}}
<div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-gray-50 text-gray-500 uppercase text-[10px] font-bold tracking-wider border-b border-gray-200">
                <th class="py-3 px-6">Tutorial & Creator</th>
                <th class="py-3 px-6">Mata Kuliah</th>
                <th class="py-3 px-6">Timestamps</th>
                <th class="py-3 px-6 text-center w-48">Aksi</th>
            </tr>
        </thead>
        <tbody class="text-gray-700 text-sm">
            @forelse($masters as $master)
            <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                <td class="py-4 px-6">
                    <div class="font-bold text-gray-900 text-base mb-0.5">{{ $master->judul }}</div>
                    <div class="text-[11px] text-gray-500 flex items-center gap-1.5 font-medium">
                        <i class="fa-solid fa-envelope opacity-60"></i> {{ $master->creator_email }}
                    </div>
                </td>
                <td class="py-4 px-6">
                    <span class="bg-indigo-50 text-indigo-700 border border-indigo-100 px-2.5 py-0.5 rounded text-[10px] font-black tracking-tight">
                        {{ $master->kode_matkul }}
                    </span>
                </td>
                <td class="py-4 px-6">
                    <div class="text-[10px] text-gray-500 space-y-1">
                        <div class="flex items-center gap-2" title="Created">
                            <i class="fa-solid fa-plus-circle text-emerald-500 opacity-70"></i>
                            <span class="font-medium">{{ $master->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="flex items-center gap-2" title="Last Modified">
                            <i class="fa-solid fa-clock-rotate-left text-blue-500 opacity-70"></i>
                            <span class="font-medium">{{ $master->updated_at->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>
                </td>
                <td class="py-4 px-6">
                    <div class="flex justify-center gap-2 items-center">
                        <a href="{{ route('master.detail.index', $master->id) }}" class="w-9 h-9 flex items-center justify-center text-emerald-600 bg-emerald-50 hover:bg-emerald-100 rounded-md transition border border-emerald-100" title="Detail Langkah">
                            <i class="fa-solid fa-list-check fa-lg"></i>
                        </a>
                        <a href="/presentation/{{ $master->url_presentation }}" target="_blank" class="w-9 h-9 flex items-center justify-center text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-md transition border border-blue-100" title="Tampilkan Slide">
                            <i class="fa-solid fa-display fa-lg"></i>
                        </a>
                        <div class="w-px h-6 bg-gray-200 mx-1"></div>
                        <a href="{{ route('master.edit', $master->id) }}" class="w-9 h-9 flex items-center justify-center text-amber-600 bg-amber-50 hover:bg-amber-100 rounded-md transition border border-amber-100" title="Edit Master">
                            <i class="fa-solid fa-pen-to-square fa-lg"></i>
                        </a>
                        <form action="{{ route('master.destroy', $master->id) }}" method="POST" class="m-0" onsubmit="return confirm('Hapus tutorial ini?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-9 h-9 flex items-center justify-center text-red-600 bg-red-50 hover:bg-red-100 rounded-md transition border border-red-100" title="Hapus">
                                <i class="fa-solid fa-trash-can fa-lg"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="py-20 text-center">
                    <div class="flex flex-col items-center justify-center text-gray-400">
                        <i class="fa-solid fa-magnifying-glass text-5xl mb-4 opacity-20"></i>
                        <p class="text-base font-semibold text-gray-500">Data tidak ditemukan</p>
                        <p class="text-xs mt-1">Coba gunakan kata kunci lain atau bersihkan filter.</p>
                        @if(request()->anyFilled(['search', 'kode_matkul', 'sort']))
                            <a href="{{ route('master.index') }}" class="mt-4 text-xs font-bold text-indigo-600 hover:underline">Clear All Filters</a>
                        @endif
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection