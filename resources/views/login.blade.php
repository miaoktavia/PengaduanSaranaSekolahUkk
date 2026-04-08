<!DOCTYPE html>
<html>
<head>
    <title>Login </title>
    <style>
        /* Pengaturan Dasar */
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0; padding: 0; 
            background-color: #f8f9fa; 
            display: flex; justify-content: center; align-items: center; 
            height: 100vh;
        }

        /* Kotak Login */
        .login-card { 
            background: white; padding: 40px; 
            border-radius: 12px; border-top: 6px solid #002b5b;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1); 
            width: 100%; max-width: 400px;
        }

        /* Judul */
        h2 { color: #002b5b; text-align: center; margin-bottom: 5px; font-size: 28px; }
        p.subtitle { text-align: center; color: #777; margin-bottom: 30px; font-size: 14px; }

        /* Label & Input */
        label { font-weight: bold; display: block; margin-bottom: 8px; color: #444; font-size: 16px; }
        input { 
            width: 100%; padding: 12px; margin-bottom: 20px; 
            border: 1px solid #ccc; border-radius: 6px; font-size: 16px;
            box-sizing: border-box; outline: none; transition: 0.3s;
        }
        input:focus { border-color: #002b5b; box-shadow: 0 0 5px rgba(0,43,91,0.2); }

        /* Tombol */
        .btn-login { 
            width: 100%; background-color: #002b5b; color: white; border: none; 
            padding: 12px; border-radius: 6px; font-weight: bold; 
            cursor: pointer; font-size: 16px; transition: 0.3s;
        }
        .btn-login:hover { background-color: #001a38; }

        /* Link Register */
        .footer { text-align: center; margin-top: 20px; font-size: 15px; color: #666; }
        .footer a { color: #002b5b; text-decoration: none; font-weight: bold; }
        .footer a:hover { text-decoration: underline; }

        /* Notifikasi Error/Sukses */
        .alert-error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; border: 1px solid #f5c6cb; }
        .alert-success { background: #d4edda; color: #155724; padding: 10px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; border: 1px solid #c3e6cb; }
    </style>
</head>
<body>

    <div class="login-card">
        <h2>Login</h2>
        <p class="subtitle">Silakan masuk ke akun Anda</p>

        @if(session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <form action="/login" method="POST">
            @csrf
            <div>
                <label>NIS / Username:</label>
                <input type="text" name="nis" placeholder="Contoh: 12345 atau admin" required autofocus>
            </div>

            <div>
                <label>Password:</label>
                <input type="password" name="password" placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn-login">Masuk Sekarang</button>
        </form>

        <div class="footer">
            Belum punya akun? <a href="/register">Daftar Akun Baru</a>
        </div>
    </div>

</body>
</html>