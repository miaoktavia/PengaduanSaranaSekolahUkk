<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InputAspirasi;
use App\Models\Aspirasi;
use App\Models\Kategori; 
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    
    public function index(Request $request)
    {
      
        if(Auth::user()->role !== 'admin') {
            return redirect('/');
        }

       
        $kategoris = Kategori::all();

        // Mulai menyiapkan query database
        $query = InputAspirasi::with(['user', 'kategori', 'tanggapan']);

        // 1. Jika Admin memfilter berdasarkan KATEGORI
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        // 2. Jika Admin memfilter berdasarkan TANGGAL
        if ($request->filled('tanggal')) {
            // Gunakan whereDate untuk mencari berdasarkan tanggal (mengabaikan jam)
            $query->whereDate('created_at', $request->tanggal);
        }

        // 3. Jika Admin memfilter berdasarkan STATUS
        if ($request->filled('status')) {
            $status = $request->status;
            
            if ($status == 'Menunggu') {
                // 'Menunggu' itu berarti laporannya belum dibalas SAMA SEKALI, ATAU sudah dibalas tapi statusnya masih Menunggu
                $query->where(function ($q) {
                    $q->whereDoesntHave('tanggapan')
                      ->orWhereHas('tanggapan', function ($subQ) {
                          $subQ->where('status', 'Menunggu');
                      });
                });
            } else {
                // Untuk status Proses & Selesai, cari yang sudah ada tanggapannya
                $query->whereHas('tanggapan', function ($q) use ($status) {
                    $q->where('status', $status);
                });
            }
        }

        // Eksekusi query: urutkan dari yang paling baru
        $laporans = $query->orderBy('created_at', 'desc')->get();

        return view('admin_dashboard', compact('laporans', 'kategoris'));
    }

    // Fungsi tanggapi biarkan sama seperti sebelumnya
    public function tanggapi(Request $request, $id)
    {
        $request->validate([
            'status' => 'required'
        ]);

        Aspirasi::updateOrCreate(
            ['input_aspirasi_id' => $id],
            [
                'status' => $request->status,
                'feedback' => $request->feedback
            ]
        );

        return back()->with('success', 'Tanggapan dan status berhasil diperbarui!');
    }
    
}