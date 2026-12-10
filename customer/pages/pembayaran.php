<?php
$classId = $_SESSION['selected_class'] ?? null;
$schedule = $_SESSION['selected_schedule'] ?? null;
?>
<section class="form-section">
<div class="form-card wide payment-card">
    <p class="eyebrow">SECURE CHECKOUT</p><h1>Pembayaran <em>QRIS.</em></h1>
    <?php if (!$customer || !$classId || !isset($classes[$classId]) || !$schedule): ?>
        <p>Data pemesanan belum lengkap.</p><a class="btn" href="index.php?page=kelas">Kembali ke Kelas</a>
    <?php else: $class = $classes[$classId]; ?>
        <div class="payment-placeholder"><div class="qr-pattern">▦</div><strong>QRIS DEMO</strong><small>Simulasi pembayaran untuk keperluan tugas.</small></div>
        <div class="payment-total"><span>Total pembayaran</span><strong><?= rupiah($class['price']) ?></strong></div>
        <p class="tiny-note">Pembayaran ini hanya simulasi. Tidak ada transaksi uang sungguhan.</p>
        <form method="post"><input type="hidden" name="action" value="pay"><button class="btn full" type="submit">Saya Sudah Membayar (Simulasi)</button></form>
    <?php endif; ?>
</div>
</section>
