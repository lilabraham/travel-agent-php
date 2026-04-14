<?php
include '../layout_header.php';
if ($_SESSION['role'] != 'kasir') { header("Location: ../../index.php"); exit; }
?>
<div class="card">
    <h2>Halo, Kasir!</h2>
    <p>Silakan kelola transaksi pembayaran tiket di sini.</p>
    </div>
</div>

<?php include '../layout_footer.php'; ?>
</body></html>