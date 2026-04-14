<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Travel Agent</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="login-wrapper">
    <div class="login-card" style="max-width: 450px;">
        <div class="login-logo">📝</div>
        
        <h2>Buat Akun Baru</h2>
        <p>Bergabunglah untuk memesan tiket perjalanan.</p>

        <form action="proses_register.php" method="POST">
            
            <div class="input-icon-wrapper">
                <input type="text" name="nama_lengkap" class="login-input" placeholder="Nama Lengkap Anda" required autocomplete="off">
            </div>

            <div class="input-icon-wrapper">
                <input type="text" name="username" class="login-input" placeholder="Buat Username" required autocomplete="off">
            </div>

            <div class="input-icon-wrapper">
                <input type="password" name="password" class="login-input" placeholder="Buat Password" required>
            </div>

            <button type="submit" class="btn-login btn-full" style="background: var(--success-color);">DAFTAR SEKARANG</button>
        </form>

        <p style="margin-top: 20px; margin-bottom: 0;">
            Sudah punya akun? <a href="login.php" style="color: var(--primary-color); font-weight: bold; text-decoration: none;">Login disini</a>
        </p>
    </div>
</div>

</body>
</html>