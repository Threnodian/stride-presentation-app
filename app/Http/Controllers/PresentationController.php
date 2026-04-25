<?php

namespace App\Http\Controllers;

use App\Models\MasterTutorial;
use Illuminate\Http\Request;

class PresentationController extends Controller
{
    // Menampilkan halaman tutorial untuk mahasiswa
    public function show($slug)
    {
        // Cari master berdasarkan slug presentation
        $master = MasterTutorial::where('url_presentation', $slug)->firstOrFail();
        
        // Ambil hanya detail yang statusnya 'show'
        $details = $master->details()
            ->where('status', 'show')
            ->orderBy('order_priority', 'asc')
            ->get();

        return view('presentation.show', compact('master', 'details'));
    }

    // Fungsi khusus untuk fitur Auto-Refresh (dipanggil oleh JavaScript)
    public function checkUpdates($slug)
    {
        $master = MasterTutorial::where('url_presentation', $slug)->first();
        if (!$master) return response()->json(['count' => 0]);

        // Hitung berapa jumlah langkah yang saat ini berstatus 'show'
        $count = $master->details()->where('status', 'show')->count();

        return response()->json(['count' => $count]);
    }
}