@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('master.index') }}" class="text-sm font-medium text-gray-500 hover:text-blue-600 transition flex items-center gap-2 mb-2">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
        <h2 class="text-2xl font-bold text-gray-900">Buat Tutorial Baru</h2>
        <p class="text-gray-500 text-sm mt-1">Buat kerangka presentasi untuk mata kuliah Anda.</p>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
        <form action="{{ route('master.store') }}" method="POST" class="p-6">
            @csrf
            
            <div class="mb-5">
                <label class="block text-gray-900 text-sm font-semibold mb-2">Judul Tutorial <span class="text-red-500">*</span></label>
                <input type="text" name="judul" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-blue-500 focus:border-blue-500 focus:bg-white block px-3 py-2.5 transition" required placeholder="Contoh: Pengenalan Routing Laravel">
            </div>

            <div class="mb-8">
                <label class="block text-gray-900 text-sm font-semibold mb-2">Mata Kuliah <span class="text-red-500">*</span></label>
                <select name="kode_matkul" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-blue-500 focus:border-blue-500 focus:bg-white block px-3 py-2.5 transition" required>
                    <option value="" disabled selected>Pilih mata kuliah yang relevan...</option>
                    @foreach($matkuls as $matkul)
                        <option value="{{ $matkul['kdmk'] }}">{{ $matkul['kdmk'] }} - {{ $matkul['nama'] }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="border-t border-gray-200 pt-5 flex justify-end gap-3">
                <a href="{{ route('master.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-[#2da44e] border border-transparent rounded-md hover:bg-[#2c974b] transition">
                    Simpan Tutorial
                </button>
            </div>
        </form>
    </div>
</div>
@endsection