<?php
$myBookings = [];
if ($customer) {
    $q = $pdo->prepare("SELECT * FROM bookings WHERE customer_email = ? ORDER BY booking_date DESC, booking_time DESC");
    $q->execute([$customer['email']]);
    $myBookings = $q->fetchAll();
}
?>
<section class="page-heading"><p class="eyebrow">YOUR SCHEDULE</p><h1>Jadwal <em>saya.</em></h1><p class="section-copy">Semua sesi yang sudah kamu pesan tersimpan di sini.</p></section>
<?php if (!$customer): ?>
    <section class="empty-state"><h2>Masuk terlebih dahulu</h2><a class="btn" href="index.php?page=masuk">Masuk</a></section>
<?php elseif (!$myBookings): ?>
    <section class="empty-state"><div class="empty-icon">✿</div><h2>Belum ada jadwal</h2><p>Yuk, pilih kelas pertamamu.</p><a class="btn" href="index.php?page=kelas">Pesan Kelas</a></section>
<?php else: ?>
<section class="booking-list section">
<?php foreach ($myBookings as $booking): ?>
    <article class="booking-item booking-detail">
        <div><p class="eyebrow"><?= e($booking['booking_code']) ?></p><h3><?= e($booking['class_name']) ?></h3><p><?= e($booking['booking_date']) ?> · <?= e(substr($booking['booking_time'],0,5)) ?> WITA</p><p><?= e($booking['room_name']) ?> · Instruktur <?= e($booking['instructor']) ?></p></div>
        <span class="status"><?= e($booking['status']) ?></span>
    </article>
<?php endforeach; ?>
</section>
<?php endif; ?>
