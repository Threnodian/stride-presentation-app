<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use App\Models\MasterTutorial;
use App\Models\DetailTutorial;
use Illuminate\Http\Request;

class DetailTutorialController extends Controller
{
    // Menampilkan daftar langkah untuk 1 Master Tutorial tertentu
    public function index(MasterTutorial $master)
    {
        // Ambil detail berdasarkan urutan (order_priority)
        $details = $master->details()->orderBy('order_priority', 'asc')->get();
        return view('detail.index', compact('master', 'details'));
    }

    // Form tambah langkah baru
    public function create(MasterTutorial $master)
    {
        return view('detail.create', compact('master'));
    }

    // Menyimpan langkah baru ke database
    public function store(Request $request, MasterTutorial $master)
    {
        $validatedData = $request->validate([
            'content_text' => 'nullable|string',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validasi gambar
            'content_code' => 'nullable|string',
            'external_url' => 'nullable|url',
            'order_priority' => 'required|integer|min:1',
            'status' => 'required|in:show,hide',
        ]);

        // Proses Upload Gambar (jika dosen mengunggah gambar)
        if ($request->hasFile('image_path')) {
            // Simpan ke folder storage/app/public/tutorials
            $validatedData['image_path'] = $request->file('image_path')->store('tutorials', 'public');
        }

        // Masukkan ID master tutorialnya
        $validatedData['master_tutorial_id'] = $master->id;
        
        DetailTutorial::create($validatedData);

        return redirect()->route('master.detail.index', $master->id)->with('success', 'Langkah tutorial berhasil ditambahkan!');
    }

    // Fungsi cepat untuk mengubah status Show/Hide (dibutuhkan untuk auto-refresh nanti)
    public function update(Request $request, DetailTutorial $detail)
{
    if ($request->has('status')) {
        
        // tidak sentuh updated_at untuk aksi ini
        $detail->timestamps = false; 
        
        $detail->update(['status' => $request->status]);

        return back()->with('success', 'Status berhasil diubah tanpa memperbarui waktu edit.');
    }

    return back();
}

    // Menampilkan form edit untuk satu langkah
    public function edit(DetailTutorial $detail)
    {
        return view('detail.edit', compact('detail'));
    }

    // Menyimpan perubahan pada langkah
    public function updateForm(Request $request, DetailTutorial $detail)
    {
        $validatedData = $request->validate([
            'content_text' => 'nullable|string',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'content_code' => 'nullable|string',
            'external_url' => 'nullable|url',
            'order_priority' => 'required|integer|min:1',
            'status' => 'required|in:show,hide',
        ]);

        // Jika dosen mengunggah gambar baru
        if ($request->hasFile('image_path')) {
            // Hapus gambar lama jika ada
            if ($detail->image_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($detail->image_path);
            }
            // Simpan gambar baru
            $validatedData['image_path'] = $request->file('image_path')->store('tutorials', 'public');
        }

        $detail->update($validatedData);

        return redirect()->route('master.detail.index', $detail->master_tutorial_id)
            ->with('success', 'Langkah ke-' . $detail->order_priority . ' berhasil diperbarui!');
    }

    // Menghapus langkah
    public function destroy(DetailTutorial $detail)
    {
        $masterId = $detail->master_tutorial_id;

        // Hapus gambar fisik dari server jika ada
        if ($detail->image_path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($detail->image_path);
        }

        $detail->delete();

        return redirect()->route('master.detail.index', $masterId)
            ->with('success', 'Langkah tutorial berhasil dihapus!');
    }
}