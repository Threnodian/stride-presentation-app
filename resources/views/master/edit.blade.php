@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto">
    <nav class="mb-6 flex items-center gap-2 text-sm">
        <a href="{{ route('master.index') }}" class="text-blue-600 hover:underline">Tutorials</a>
        <span class="text-gray-400">/</span>
        <span class="text-gray-600">Edit Settings</span>
    </nav>

    <div class="bg-white border border-gray-300 rounded-lg shadow-sm overflow-visible">
        <div class="border-b border-gray-200 px-6 py-4 bg-gray-50 rounded-t-lg">
            <h3 class="font-bold text-gray-900">Tutorial Settings</h3>
        </div>

        <form action="{{ route('master.update', $master->id) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')
            
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Tutorial Title</label>
                <input type="text" name="judul" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required value="{{ $master->judul }}">
                <p class="text-[11px] text-gray-500 mt-2 italic">Ini akan menjadi judul utama pada halaman presentasi mahasiswa.</p>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Subject (Mata Kuliah)</label>
                <select name="kode_matkul" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-white" required>
                    @foreach($matkuls as $matkul)
                        <option value="{{ $matkul['kdmk'] }}" {{ $master->kode_matkul == $matkul['kdmk'] ? 'selected' : '' }}>
                            {{ $matkul['kdmk'] }} — {{ $matkul['nama'] }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="{{ route('master.index') }}" class="text-sm font-medium text-gray-600 hover:bg-gray-100 px-4 py-2 rounded-md transition border border-gray-200">
                    Cancel
                </a>
                <button type="submit" class="bg-[#2da44e] hover:bg-[#2c974b] text-white px-4 py-2 rounded-md text-sm font-semibold shadow-sm transition">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection