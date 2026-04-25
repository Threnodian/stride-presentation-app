@extends('layouts.app')

@section('content')
<div class="mb-6">
    <a href="{{ route('master.index') }}" class="text-gray-500 hover:text-indigo-600 transition flex items-center gap-2 mb-4 text-sm font-medium">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Master
    </a>
    <div class="flex flex-col md:flex-row justify-between items-center gap-4">
        <div>
            <h2 class="text-3xl font-extrabold text-gray-800 tracking-tight">Detail Langkah</h2>
            <p class="text-gray-500 mt-1">Tutorial: <span class="text-indigo-600 font-semibold">{{ $master->judul }}</span></p>
        </div>
        <a href="{{ route('master.detail.create', $master->id) }}" class="bg-[#2da44e] text-white px-4 py-2 rounded-md hover:bg-[#2c974b] transition text-sm font-semibold shadow-sm flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> Tambah Langkah
        </a>
    </div>
</div>

<div class="bg-white shadow-md rounded-xl border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-500 uppercase text-[10px] font-bold tracking-wider border-b border-gray-200">
                    <th class="py-4 px-6 text-center w-20">Urutan</th>
                    <th class="py-4 px-6">Konten (Teks / Media)</th>
                    <th class="py-4 px-6 text-center w-40">Status & Timestamps</th>
                    <th class="py-4 px-6 text-center w-48">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-700 text-sm">
                @forelse($details as $detail)
                <tr class="border-b border-gray-100 hover:bg-indigo-50/30 transition">
                    
                    <td class="py-4 px-6 text-center">
                        <span class="bg-gray-100 text-gray-600 font-black w-8 h-8 rounded-full flex items-center justify-center mx-auto border border-gray-200 text-xs">
                            {{ $detail->order_priority }}
                        </span>
                    </td>
                    
                    <td class="py-4 px-6">
                        @if($detail->content_text)
                            <p class="mb-2 text-gray-800 line-clamp-2 leading-relaxed font-medium">{{ $detail->content_text }}</p>
                        @endif
                        <div class="flex gap-2 mt-1">
                            @if($detail->image_path)
                                <span class="bg-blue-50 text-blue-600 border border-blue-200 px-2 py-0.5 rounded text-[10px] font-bold flex items-center gap-1">
                                    <i class="fa-regular fa-image"></i> Gambar
                                </span>
                            @endif
                            @if($detail->content_code)
                                <span class="bg-gray-800 text-gray-200 border border-gray-900 px-2 py-0.5 rounded text-[10px] font-bold flex items-center gap-1">
                                    <i class="fa-solid fa-code"></i> Kode
                                </span>
                            @endif
                        </div>
                    </td>
                    
                    <td class="py-4 px-6">
                        <div class="flex flex-col items-center">
                            @if($detail->status == 'show')
                                <span class="bg-emerald-50 text-emerald-600 border border-emerald-200 px-3 py-0.5 rounded-full text-[10px] font-bold flex items-center justify-center gap-1.5 mb-2">
                                    <i class="fa-solid fa-circle text-[6px]"></i> SHOW
                                </span>
                            @else
                                <span class="bg-rose-50 text-rose-600 border border-rose-200 px-3 py-0.5 rounded-full text-[10px] font-bold flex items-center justify-center gap-1.5 mb-2">
                                    <i class="fa-solid fa-circle text-[6px]"></i> HIDE
                                </span>
                            @endif

                            <div class="text-[10px] text-gray-400 space-y-0.5 text-center">
                                <p title="Created At"><i class="fa-solid fa-plus-circle opacity-50"></i> {{ $detail->created_at->diffForHumans() }}</p>
                                <p title="Updated At"><i class="fa-solid fa-pen-nib opacity-50"></i> {{ $detail->updated_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    </td>
                    
                    <td class="py-4 px-6 text-center">
                        <div class="flex justify-center gap-2 items-center">
                            <form action="{{ route('detail.update', $detail->id) }}" method="POST" class="m-0" title="Ubah Status">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="{{ $detail->status == 'show' ? 'hide' : 'show' }}">
                                <button type="submit" class="w-9 h-9 flex items-center justify-center text-gray-500 bg-gray-50 hover:bg-gray-200 hover:text-gray-800 rounded-md transition border border-gray-200">
                                    @if($detail->status == 'show')
                                        <i class="fa-solid fa-eye-slash fa-sm"></i>
                                    @else
                                        <i class="fa-solid fa-eye fa-sm"></i>
                                    @endif
                                </button>
                            </form>

                            <div class="w-px h-6 bg-gray-200 mx-1"></div> 
                            
                            <a href="{{ route('detail.edit', $detail->id) }}" class="w-9 h-9 flex items-center justify-center text-amber-500 bg-amber-50 hover:bg-amber-100 hover:text-amber-600 rounded-md transition border border-amber-100" title="Edit Langkah">
                                <i class="fa-solid fa-pen-to-square fa-sm"></i>
                            </a>
                            
                            <form action="{{ route('detail.destroy', $detail->id) }}" method="POST" class="m-0" onsubmit="return confirm('Yakin ingin menghapus langkah ini?');" title="Hapus Langkah">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-9 h-9 flex items-center justify-center text-red-500 bg-red-50 hover:bg-red-100 hover:text-red-600 rounded-md transition border border-red-100">
                                    <i class="fa-solid fa-trash-can fa-sm"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-16 text-center">
                        <div class="flex flex-col items-center justify-center text-gray-400">
                            <i class="fa-solid fa-list-ol text-6xl mb-4 text-gray-300"></i>
                            <p class="text-lg font-medium text-gray-500">Belum ada langkah tutorial.</p>
                            <p class="text-sm mt-1">Klik tombol "Tambah Langkah Baru" untuk mulai menyusun.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection