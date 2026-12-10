<section class="form-section">
<div class="form-card">
    <p class="eyebrow">YOUR PROFILE</p><h1>Profil <em>saya.</em></h1>
    <?php if (!$customer): ?><p>Silakan masuk untuk melihat profil.</p><a class="btn" href="index.php?page=masuk">Masuk</a>
    <?php else: ?>
        <div class="summary-list">
            <div><span>Nama</span><strong><?= e($customer['name']) ?></strong></div>
            <div><span>Email</span><strong><?= e($customer['email']) ?></strong></div>
            <div><span>Nomor WhatsApp</span><strong><?= e($customer['phone'] ?? '-') ?></strong></div>
        </div>
        <a class="btn full" href="index.php?page=jadwal-saya">Lihat Jadwal Saya</a>
    <?php endif; ?>
</div>
</section>
