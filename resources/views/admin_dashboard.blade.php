<!DOCTYPE html>
<html>
<head>
    <title>Panel Admin - Pengaduan Sarana Sekolah</title>
    <style>
        /* Pengaturan Dasar */
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0; padding: 40px; 
            background-color: #f8f9fa; 
            color: #333;
        }

        .container { max-width: 1200px; margin: auto; }

        /* Header */
        .header { 
            display: flex; justify-content: space-between; align-items: center; 
            margin-bottom: 30px; border-bottom: 3px solid #002b5b; padding-bottom: 15px;
        }
        h2 { color: #002b5b; margin: 0; }

        /* Kotak Filter */
        .filter-box { 
            background: white; padding: 20px; 
            border-radius: 8px; border: 1px solid #dee2e6;
            margin-bottom: 30px;
        }
        .filter-box b { color: #002b5b; margin-right: 10px; }
        select, input[type="date"] {
            padding: 8px; border-radius: 4px; border: 1px solid #ccc; margin-right: 5px;
        }

        /* Tombol */
        .btn-cari { background: #002b5b; color: white; border: none; padding: 9px 20px; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .btn-reset { background: #6c757d; color: white; text-decoration: none; padding: 8px 15px; border-radius: 4px; font-size: 14px; margin-left: 5px; }
        .btn-logout { background: #dc3545; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer; }
        .btn-simpan { background: #28a745; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer; font-weight: bold; width: 100%; margin-top: 10px; }

        /* Tabel Styling */
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; border: 1px solid #dee2e6; }
        th { background-color: #002b5b; color: white; padding: 15px; text-align: left; font-size: 14px; }
        td { padding: 15px; border-bottom: 1px solid #eee; vertical-align: top; font-size: 14px; }

        /* Badge Status */
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: bold; color: white; text-transform: uppercase; }
        .bg-menunggu { background-color: #6c757d; }
        .bg-proses { background-color: #007bff; }
        .bg-selesai { background-color: #28a745; }

        .alert { background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #c3e6cb; }
        
        textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; resize: vertical; box-sizing: border-box; }
        
        /* Gaya Gambar Admin */
        .img-admin { 
            max-width: 120px; 
            border-radius: 6px; 
            border: 1px solid #ddd; 
            margin-top: 5px; 
            cursor: zoom-in;
            transition: 0.2s;
        }
        .img-admin:hover { transform: scale(1.05); }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>Pengaduan Sarana Sekolah <span style="font-size: 14px; color: #666; font-weight: normal;">| PANEL ADMIN</span></h2>
        <form action="/logout" method="POST">
            @csrf
            <button type="submit" class="btn-logout">Logout</button>
        </form>
    </div>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <div class="filter-box">
        <form action="/admin/dashboard" method="GET">
            <b>Filter Laporan:</b>
            
            <select name="kategori_id">
                <option value="">Semua Kategori</option>
                @foreach($kategoris as $kat)
                    <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                        {{ $kat->ket_kategori }}
                    </option>
                @endforeach
            </select>

            <select name="status">
                <option value="">Semua Status</option>
                <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="Proses" {{ request('status') == 'Proses' ? 'selected' : '' }}>Proses</option>
                <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
            </select>

            <input type="date" name="tanggal" value="{{ request('tanggal') }}">

            <button type="submit" class="btn-cari">Cari Data</button>
            <a href="/admin/dashboard" class="btn-reset">Reset</a>
        </form>
    </div>

    <h3>Daftar Aspirasi Siswa</h3>
    <table>
        <thead>
            <tr>
                <th width="15%">Info Siswa</th>
                <th width="25%">Detail Laporan</th>
                <th width="20%">Foto Bukti</th>
                <th width="40%">Tanggapan & Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporans as $laporan)
                @php 
                    $status = $laporan->tanggapan->status ?? 'Menunggu'; 
                    $warna = ($status == 'Selesai') ? 'bg-selesai' : (($status == 'Proses') ? 'bg-proses' : 'bg-menunggu');
                @endphp
            <tr>
                <td>
                    <b>{{ $laporan->user->nis ?? 'N/A' }}</b><br>
                    Kelas: {{ $laporan->user->kelas ?? '-' }}<br>
                    <small style="color: #888;">{{ $laporan->created_at->format('d/m/Y H:i') }}</small>
                </td>
                <td>
                    <span style="color: #002b5b; font-weight: bold;">[{{ $laporan->kategori->ket_kategori ?? '-' }}]</span><br>
                    <p style="margin: 5px 0;">{{ $laporan->ket }}</p>
                   <small style="color: #747d8c;">Lokasi: {{ $laporan->lokasi }}</small>
                </td>
                <td style="text-align: center;">
                    @if($laporan->foto)
                        <a href="{{ asset('uploads/aspirasi/' . $laporan->foto) }}" target="_blank">
                            <img src="{{ asset('uploads/aspirasi/' . $laporan->foto) }}" class="img-admin" title="Klik untuk memperbesar">
                        </a>
                    @else
                        <span style="color: #ccc; font-style: italic; font-size: 12px;">Tanpa Foto</span>
                    @endif
                </td>
                <td style="background-color: #fafafa;">
                    <form action="/admin/tanggapi/{{ $laporan->id }}" method="POST">
                        @csrf
                        <div style="margin-bottom: 10px;">
                            Status Saat Ini: <span class="badge {{ $warna }}">{{ $status }}</span>
                        </div>
                        
                        <div style="display: flex; gap: 10px; flex-direction: column;">
                            <div>
                                <label style="font-size: 12px; font-weight: bold;">Ubah Ke:</label>
                                <select name="status" style="width: 100%;">
                                    <option value="Menunggu" {{ $status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                    <option value="Proses" {{ $status == 'Proses' ? 'selected' : '' }}>Proses</option>
                                    <option value="Selesai" {{ $status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </div>

                            <div>
                                <label style="font-size: 12px; font-weight: bold;">Tulis Feedback:</label>
                                <textarea name="feedback" rows="2" placeholder="Berikan balasan untuk siswa...">{{ $laporan->tanggapan->feedback ?? '' }}</textarea>
                            </div>
                        </div>

                        <button type="submit" class="btn-simpan">Update Laporan</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align: center; padding: 30px; color: #999;">Tidak ada laporan ditemukan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

</body>
</html>