<!DOCTYPE html>
<html>
<head>
    <title>Daftar Akun </title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f8f9fa; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 100%; max-width: 400px; border-top: 5px solid #002b5b; }
        h2 { color: #002b5b; text-align: center; margin-bottom: 20px; }
        label { font-weight: bold; display: block; margin-bottom: 5px; color: #555; }
        input { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; font-size: 16px; }
        .btn { width: 100%; padding: 12px; background: #002b5b; color: white; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; font-size: 16px; }
        .footer { text-align: center; margin-top: 15px; font-size: 14px; }
        .footer a { color: #002b5b; text-decoration: none; font-weight: bold; }
        .error { color: red; font-size: 13px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Daftar Akun Siswa</h2>
        
        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </div>
        @endif

        <form action="/register" method="POST">
            @csrf
            <label>NIS:</label>
            <input type="text" name="nis" placeholder="Masukkan NIS Anda" required>

            <label>Kelas:</label>
            <input type="text" name="kelas" placeholder="Contoh: XII RPL 1" required>

            <label>Password:</label>
            <input type="password" name="password" placeholder="Minimal 5 Karakter" required>

            <label>Konfirmasi Password:</label>
            <input type="password" name="password_confirmation" placeholder="Ulangi Password" required>

            <button type="submit" class="btn">Daftar Sekarang</button>
        </form>

        <div class="footer">
            Sudah punya akun? <a href="/">Login di sini</a>
        </div>
    </div>
</body>
</html>