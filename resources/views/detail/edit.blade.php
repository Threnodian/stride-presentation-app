@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('master.detail.index', $detail->master_tutorial_id) }}" class="text-sm font-medium text-gray-500 hover:text-blue-600 transition flex items-center gap-2 mb-2">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Langkah
        </a>
        <h2 class="text-2xl font-bold text-gray-900">Edit Langkah</h2>
        <p class="text-gray-500 text-sm mt-1">Tutorial: <span class="font-semibold text-gray-700">{{ $detail->master->judul }}</span></p>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
        <form action="{{ route('detail.updateForm', $detail->id) }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-2 gap-4 mb-5">
                <div>
                    <label class="block text-gray-900 text-sm font-semibold mb-2">Urutan Langkah</label>
                    <input type="number" name="order_priority" min="1" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-blue-500 focus:border-blue-500 focus:bg-white block px-3 py-2 transition" required value="{{ $detail->order_priority }}">
                </div>
                <div>
                    <label class="block text-gray-900 text-sm font-semibold mb-2">Status</label>
                    <select name="status" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-blue-500 focus:border-blue-500 focus:bg-white block px-3 py-2 transition" required>
                        <option value="hide" {{ $detail->status == 'hide' ? 'selected' : '' }}>Hide (Draft)</option>
                        <option value="show" {{ $detail->status == 'show' ? 'selected' : '' }}>Show (Publik)</option>
                    </select>
                </div>
            </div>

            <div class="mb-5">
                <label class="block text-gray-900 text-sm font-semibold mb-2">Penjelasan Teks</label>
                <textarea name="content_text" rows="3" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-blue-500 focus:border-blue-500 focus:bg-white block px-3 py-2 transition">{{ $detail->content_text }}</textarea>
            </div>

            <div class="mb-5">
                <label class="block text-gray-900 text-sm font-semibold mb-2">Ganti Gambar (Opsional)</label>
                @if($detail->image_path)
                    <div class="mb-3 p-2 bg-gray-50 border border-gray-200 rounded-md w-max">
                        <p class="text-[10px] uppercase font-bold text-gray-400 mb-1">Gambar Saat Ini</p>
                        <img src="{{ asset('storage/' . $detail->image_path) }}" class="h-24 rounded border">
                    </div>
                @endif
                <input type="file" name="image_path" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200 cursor-pointer">
            </div>

            <div class="mb-8">
                <label class="block text-gray-900 text-sm font-semibold mb-2">Kode Program (Opsional)</label>
                <!-- Textarea asli disembunyikan oleh CodeMirror, tapi nilainya tetap tersubmit -->
                <textarea id="code-editor" name="content_code" class="hidden">{{ old('content_code', $detail->content_code) }}</textarea>
            </div>
            
            <div class="border-t border-gray-200 pt-5 flex justify-end gap-3">
                <button type="submit" class="px-6 py-2.5 text-sm font-medium text-white bg-[#2da44e] border border-transparent rounded-md hover:bg-[#2c974b] transition shadow-sm">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- CodeMirror Library for VS Code-like Neon Code Editor -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/codemirror.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/theme/dracula.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/codemirror.min.js"></script>
<!-- Languages -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/xml/xml.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/javascript/javascript.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/css/css.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/clike/clike.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/php/php.min.js"></script>

<style>
    .CodeMirror {
        height: 300px;
        border-radius: 0.375rem;
        font-family: 'Consolas', 'Monaco', 'Courier New', monospace;
        font-size: 14px;
        border: 1px solid #374151;
        padding: 4px 0;
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var editor = CodeMirror.fromTextArea(document.getElementById("code-editor"), {
            lineNumbers: true,
            mode: "application/x-httpd-php", // Mendukung HTML, CSS, JS, dan PHP
            theme: "dracula",
            indentUnit: 4,
            matchBrackets: true,
            lineWrapping: true
        });
    });
</script>
@endsection