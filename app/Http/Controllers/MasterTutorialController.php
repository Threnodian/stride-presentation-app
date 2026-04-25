<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use App\Models\MasterTutorial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class MasterTutorialController extends Controller
{
    // Fungsi pembantu API Matkul
    private function getMataKuliahFromApi()
    {
        $token = Session::get('api_token');
        if (!$token) return [];

        $response = Http::withToken($token)->get('https://jwt-auth-eight-neon.vercel.app/getMakul');
        return $response->successful() ? $response->json('data') : [];
    }

    public function index(Request $request)
    {
        $query = MasterTutorial::query();

        // 1. Filter Pencarian (Judul atau Email)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('creator_email', 'like', "%{$search}%");
            });
        }

        // 2. Filter Kode Mata Kuliah
        if ($request->filled('kode_matkul')) {
            $query->where('kode_matkul', $request->kode_matkul);
        }

        // 3. Sorting Logika
        switch ($request->sort) {
            case 'oldest':
                $query->oldest();
                break;
            case 'az':
                $query->orderBy('judul', 'asc');
                break;
            default:
                $query->latest(); // Default: Terbaru
                break;
        }

        $masters = $query->get();

        // Ambil daftar matkul yang UNIK dari database untuk dropdown filter
        $matkulList = MasterTutorial::select('kode_matkul')
            ->distinct()
            ->orderBy('kode_matkul')
            ->pluck('kode_matkul');

        return view('master.index', compact('masters', 'matkulList'));
    }

    public function create()
    {
        $matkuls = $this->getMataKuliahFromApi();
        return view('master.create', compact('matkuls'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'kode_matkul' => 'required|string',
        ]);

        $baseSlug = Str::slug($request->judul); 
        $uniqueCode = strtolower(Str::random(6)); 

        $validatedData['url_presentation'] = $baseSlug . '-' . $uniqueCode;
        $validatedData['url_finished'] = $baseSlug . '-pdf-' . $uniqueCode;
        $validatedData['creator_email'] = Session::get('user_email');

        MasterTutorial::create($validatedData);

        return redirect()->route('master.index')->with('success', 'Tutorial berhasil dibuat!');
    }

    public function edit(MasterTutorial $master)
    {
        $matkuls = $this->getMataKuliahFromApi();
        return view('master.edit', compact('master', 'matkuls'));
    }

    public function update(Request $request, MasterTutorial $master)
    {
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'kode_matkul' => 'required|string',
        ]);

        $master->update($validatedData);
        return redirect()->route('master.index')->with('success', 'Perubahan berhasil disimpan!');
    }

    public function destroy(MasterTutorial $master)
    {
        $master->delete();
        return redirect()->route('master.index')->with('success', 'Tutorial berhasil dihapus!');
    }
}