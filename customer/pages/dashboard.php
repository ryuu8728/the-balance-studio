<?php
$recent = [];
if ($customer) {
    $q = $pdo->prepare("SELECT * FROM bookings WHERE customer_email = ? ORDER BY created_at DESC LIMIT 3");
    $q->execute([$customer['email']]);
    $recent = $q->fetchAll();
}
?>
<section class="section dashboard-head">
    <p class="eyebrow">YOUR PERSONAL SPACE</p>
    <h1>Halo, <?= e($customer['name'] ?? ''); ?> <em>♡</em></h1>
    <p class="section-copy">Selamat datang kembali di The Balance Studio.</p>
    <a class="btn" href="index.php?page=kelas">Pesan Kelas</a>
</section>
<?php if (!$customer): ?>
    <section class="empty-state"><h2>Masuk untuk melanjutkan</h2><p>Silakan masuk atau daftar untuk mulai melakukan pemesanan.</p><a class="btn" href="index.php?page=masuk">Masuk</a></section>
<?php elseif (!$recent): ?>
    <section class="empty-state"><div class="empty-icon">✿</div><h2>Belum ada pemesanan</h2><p>Jadwalkan sesi pertamamu dan mulai perjalanan sehatmu.</p><a class="btn" href="index.php?page=kelas">Pilih Kelas</a></section>
<?php else: ?>
    <section class="section"><h2>Pemesanan terbaru</h2><div class="booking-list">
    <?php foreach ($recent as $booking): ?>
        <article class="booking-item"><div><strong><?= e($booking['class_name']) ?></strong><p><?= e($booking['booking_date']) ?> · <?= e(substr($booking['booking_time'],0,5)) ?></p></div><span class="status"><?= e($booking['status']) ?></span></article>
    <?php endforeach; ?>
    </div></section>
<?php endif; ?>
