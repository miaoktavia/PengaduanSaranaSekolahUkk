<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InputAspirasi;
use App\Models\Kategori;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SiswaController extends Controller
{
    // Menampilkan halaman dashboard siswa (Form + Histori)
    public function index()
    {
        // Ambil data kategori untuk pilihan di form (Fasilitas, Kebersihan, dll)
        $kategoris = Kategori::all();
        
        // Ambil riwayat aspirasi KHUSUS milik siswa yang sedang login
        $history = InputAspirasi::where('user_id', Auth::id())
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('siswa_dashboard', compact('kategoris', 'history'));
    }

   public function store(Request $request)
{
    // ... validasi tetap sama ...

    $data = [
    'user_id'     => Auth::id(),
    'kategori_id' => $request->kategori_id, // GANTI id_kategori JADI kategori_id
    'lokasi'      => $request->lokasi,
    'ket'         => $request->ket,
];

    // ... logika upload foto tetap sama ...
    if ($request->hasFile('foto')) {
        $file = $request->file('foto');
        $nama_file = time() . '_' . Auth::user()->nis . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/aspirasi'), $nama_file);
        $data['foto'] = $nama_file;
    }

    \App\Models\InputAspirasi::create($data);

    return redirect()->back()->with('success', 'Aspirasi dan foto berhasil dikirim!');
}
}