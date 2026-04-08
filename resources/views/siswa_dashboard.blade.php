<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Siswa - Pengaduan Sarana Sekolah</title>
    <style>
        /* Pengaturan Dasar */
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0; padding: 40px; 
            background-color: #f8f9fa; 
            color: #333;
        }

        .container { max-width: 1100px; margin: auto; }

        /* Header */
        .header { 
            display: flex; justify-content: space-between; align-items: center; 
            margin-bottom: 30px; border-bottom: 3px solid #002b5b; padding-bottom: 15px;
        }
        h2 { color: #002b5b; margin: 0; }

        /* Card / Kotak Form */
        .card { 
            background: white; padding: 25px; 
            border-radius: 10px; border: 1px solid #dee2e6;
            margin-bottom: 40px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        
        label { font-weight: bold; display: block; margin-bottom: 8px; color: #555; font-size: 16px; }
        
        input, select, textarea { 
            width: 100%; padding: 12px; margin-bottom: 20px; 
            border: 1px solid #ccc; border-radius: 6px; font-size: 16px;
            outline: none; transition: 0.3s; box-sizing: border-box;
        }

        /* Tombol */
        .btn-kirim { 
            background-color: #002b5b; color: white; border: none; 
            padding: 12px 30px; border-radius: 6px; font-weight: bold; 
            cursor: pointer; font-size: 16px; transition: 0.3s;
        }
        .btn-kirim:hover { background-color: #001a38; }

        .btn-logout { 
            background-color: #dc3545; color: white; border: none; 
            padding: 8px 18px; border-radius: 6px; cursor: pointer; font-weight: bold;
        }

        /* Tabel Riwayat */
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; border: 1px solid #dee2e6; }
        th { background-color: #002b5b; color: white; padding: 15px; text-align: left; font-size: 16px; }
        td { padding: 15px; border-bottom: 1px solid #eee; font-size: 16px; vertical-align: top; }
        
        /* Status Badge */
        .badge { padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; color: white; text-transform: uppercase; }
        .bg-menunggu { background-color: #6c757d; }
        .bg-proses { background-color: #007bff; }
        .bg-selesai { background-color: #28a745; }

        .alert { background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 25px; border: 1px solid #c3e6cb; font-weight: bold; }
        
        .img-table { max-width: 100px; border-radius: 6px; border: 1px solid #ddd; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
      <h2>Pengaduan Sarana Sekolah <span style="font-size: 16px; color: #666; font-weight: normal;">| DASHBOARD SISWA</span></h2>
        <div>
            <span style="margin-right: 15px;">Halo, <b>{{ Auth::user()->nis }}</b> ({{ Auth::user()->kelas }})</span>
            <form action="/logout" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </div>

    <div class="card">
        <h3 style="margin-top:0; color: #002b5b;">Sampaikan Aspirasi Anda</h3>
        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <form action="/siswa/aspirasi" method="POST" enctype="multipart/form-data">
            @csrf
            <label>Pilih Kategori:</label>
            <select name="kategori_id" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategoris as $kat)
                    <option value="{{ $kat->id }}">{{ $kat->ket_kategori }}</option>
                @endforeach
            </select>

            <label>Lokasi Kejadian:</label>
            <input type="text" name="lokasi" required placeholder="Contoh: Kantin, Lab Komputer, Toilet Lt. 2">

            <label>Isi Aspirasi / Pengaduan:</label>
            <textarea name="ket" rows="5" required placeholder="Tuliskan detail laporan atau keluhan Anda di sini..."></textarea>

            <label>Unggah Foto Bukti (Opsional):</label>
            <input type="file" name="foto" accept="image/*" style="border: none; padding: 10px 0;">

            <button type="submit" class="btn-kirim">Kirim Aspirasi Sekarang</button>
        </form>
    </div>

    <h3 style="color: #002b5b; margin-bottom: 15px;">Riwayat Laporan Kamu</h3>
    <table>
        <thead>
            <tr>
                <th width="12%">Tanggal</th>
                <th width="18%">Kategori & Lokasi</th>
                <th width="30%">Detail Laporan</th>
                <th width="15%">Foto Bukti</th>
                <th width="25%">Status & Balasan Admin</th>
            </tr>
        </thead>
        <tbody>
            @forelse($history as $item)
                @php
                    $status = $item->tanggapan->status ?? 'Menunggu';
                    $warna = ($status == 'Selesai') ? 'bg-selesai' : (($status == 'Proses') ? 'bg-proses' : 'bg-menunggu');
                @endphp
            <tr>
                <td style="color: #777;">{{ $item->created_at->format('d/m/Y') }}</td>
                <td>
                    <b>{{ $item->kategori->ket_kategori }}</b><br>
                    <small style="color: #666;">Lokasi: {{ $item->lokasi }}</small>
                </td>
                <td>{{ $item->ket }}</td>
                <td style="text-align: center;">
                    @if($item->foto)
                        <a href="{{ asset('uploads/aspirasi/' . $item->foto) }}" target="_blank">
                            <img src="{{ asset('uploads/aspirasi/' . $item->foto) }}" class="img-table">
                        </a>
                    @else
                        <span style="color: #ccc; font-size: 12px;">Tanpa Foto</span>
                    @endif
                </td>
                <td>
                    <span class="badge {{ $warna }}" style="display: inline-block; margin-bottom: 10px;">{{ $status }}</span><br>
                    <p style="font-style: italic; color: #555; margin: 0; font-size: 14px;">
                        <b>Balasan:</b> {{ $item->tanggapan->feedback ?? 'Menunggu tanggapan admin...' }}
                    </p>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center; padding: 30px; color: #999;">Anda belum pernah mengirim laporan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

</body>
</html>