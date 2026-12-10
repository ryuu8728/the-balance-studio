<?php $booking = $_SESSION['last_booking'] ?? null; ?>
<section class="success-page">
    <div class="success-mark">✓</div>
    <p class="eyebrow">BOOKING CONFIRMED</p>
    <h1>Pemesanan <em>berhasil!</em></h1>
    <p>Terima kasih sudah memilih The Balance Studio. Sampai bertemu di kelas!</p>
    <?php if ($booking): ?>
    <div class="confirmation-card">
        <span>Kode pemesanan</span><strong class="booking-code"><?= e($booking['booking_code']) ?></strong>
        <div><span>Kelas</span><b><?= e($booking['class_name']) ?></b></div>
        <div><span>Ruangan</span><b><?= e($booking['room_name']) ?></b></div>
        <div><span>Tanggal</span><b><?= e($booking['booking_date']) ?></b></div>
        <div><span>Jam</span><b><?= e($booking['booking_time']) ?> WITA</b></div>
        <div><span>Instruktur</span><b><?= e($booking['instructor']) ?></b></div>
        <div><span>Total</span><b><?= rupiah($booking['price']) ?></b></div>
    </div>
    <?php endif; ?>
    <div class="hero-actions center"><a class="btn" href="index.php?page=jadwal-saya">Lihat Jadwal Saya</a><a class="text-link" href="index.php?page=beranda">Kembali ke Beranda</a></div>
</section>
