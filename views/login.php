<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplikasi Travel</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-logo">✈️</div>

            <h2>Travel Agent</h2>
            <p>Silakan login untuk melanjutkan</p>

            <?php
            if (isset($_GET['pesan'])) {
                if ($_GET['pesan'] == "gagal") {
                    echo "<div class='alert-error'>⚠️ Username atau Password salah!</div>";
                } else if ($_GET['pesan'] == "logout") {
                    echo "<div class='alert-error' style='color: green; background: #dcfce7; border-color: #bbf7d0;'>✅ Anda berhasil logout.</div>";
                } else if ($_GET['pesan'] == "belum_login") {
                    echo "<div class='alert-error'>⛔ Silakan login terlebih dahulu.</div>";
                }
            }
            ?>

            <form action="../index.php?aksi=login" method="POST">

                <div class="input-icon-wrapper">
                    <input type="text" name="username" class="login-input" placeholder="Username" required
                        autocomplete="off">
                </div>

                <div class="input-icon-wrapper">
                    <input type="password" name="password" class="login-input" placeholder="Password" required>
                </div>

                <button type="submit" class="btn-login btn-full">MASUK SEKARANG</button>
            </form>
            <p style="margin-top: 20px; margin-bottom: 0;">
                Belum punya akun? <a href="register.php"
                    style="color: var(--primary-color); font-weight: bold; text-decoration: none;">Daftar disini</a>
            </p>
            <p style="margin-top: 30px; font-size: 0.8rem; color: #9ca3af;">
                &copy; 2026 Uji Kompetensi Keahlian
            </p>
        </div>
    </div>

</body>

</html>