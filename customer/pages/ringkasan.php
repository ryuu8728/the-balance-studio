<?php
$classId = $_SESSION['selected_class'] ?? null;
$schedule = $_SESSION['selected_schedule'] ?? null;
?>
<section class="form-section">
<div class="form-card wide">
    <p class="eyebrow">REVIEW YOUR BOOKING</p><h1>Ringkasan <em>pemesanan.</em></h1>
    <?php if (!$customer): ?><p>Silakan masuk terlebih dahulu.</p><a class="btn" href="index.php?page=masuk">Masuk</a>
    <?php elseif (!$classId || !isset($classes[$classId]) || !$schedule): ?><p>Data jadwal belum lengkap.</p><a class="btn" href="index.php?page=kelas">Pilih Kelas</a>
    <?php else: $class = $classes[$classId]; ?>
        <div class="summary-list">
            <div><span>Nama</span><strong><?= e($customer['name']) ?></strong></div>
            <div><span>Kelas</span><strong><?= e($class['name']) ?></strong></div>
            <div><span>Ruangan</span><strong><?= e($class['room']) ?></strong></div>
            <div><span>Tanggal</span><strong><?= e($schedule['date']) ?></strong></div>
            <div><span>Jam</span><strong><?= e($schedule['time']) ?> WITA</strong></div>
            <div><span>Instruktur</span><strong><?= e($schedule['instructor']) ?></strong></div>
            <div class="total"><span>Total pembayaran</span><strong><?= rupiah($class['price']) ?></strong></div>
        </div>
        <a class="btn full" href="index.php?page=pembayaran">Lanjut ke Pembayaran</a>
        <a class="back-link" href="index.php?page=jadwal">Ubah jadwal</a>
    <?php endif; ?>
</div>
</section>
