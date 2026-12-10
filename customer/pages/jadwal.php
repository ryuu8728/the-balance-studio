<?php $classId = $_SESSION['selected_class'] ?? null; ?>
<section class="form-section">
<div class="form-card wide">
    <?php if (!$classId || !isset($classes[$classId])): ?>
        <p class="eyebrow">BOOK A SESSION</p><h1>Pilih kelas <em>dulu.</em></h1><p class="muted">Kamu belum memilih kelas.</p><a class="btn" href="index.php?page=kelas">Lihat Kelas</a>
    <?php else: $class = $classes[$classId]; ?>
        <p class="eyebrow">BOOK A SESSION</p>
        <h1>Pilih jadwal <em>kelas.</em></h1>
        <div class="selected-class"><strong><?= e($class['name']) ?></strong><span><?= e($class['room']) ?> · <?= e($class['duration']) ?></span><b><?= rupiah($class['price']) ?></b></div>
        <form method="post">
            <input type="hidden" name="action" value="choose_schedule">
            <label>Tanggal kelas</label>
            <input type="date" name="booking_date" min="<?= date('Y-m-d') ?>" required>
            <label>Jam kelas</label>
            <select name="booking_time" required>
                <option value="">Pilih jam</option>
                <?php foreach ($allowedTimes as $time): ?><option value="<?= e($time) ?>"><?= e($time) ?> WITA</option><?php endforeach; ?>
            </select>
            <label>Instruktur</label>
            <select name="instructor" required><option value="">Pilih instruktur</option><?php foreach ($instructors as $instructor): ?><option value="<?= e($instructor) ?>"><?= e($instructor) ?></option><?php endforeach; ?></select>
            <div class="info-note">Setiap sesi memiliki kapasitas maksimal 6 peserta. Jadwal akan dicek kembali saat pemesanan disimpan.</div>
            <button class="btn full" type="submit">Lanjutkan</button>
        </form>
    <?php endif; ?>
</div>
</section>
