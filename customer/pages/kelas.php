<section class="page-heading">
    <p class="eyebrow">FIND YOUR FLOW</p>
    <h1>Pilih kelas <em>favoritmu.</em></h1>
    <p class="section-copy">Temukan latihan yang paling sesuai dengan kebutuhan tubuhmu.</p>
</section>
<section class="class-grid">
<?php foreach ($classes as $id => $class): ?>
    <article class="class-card">
        <img src="<?= e($class['image']) ?>" alt="<?= e($class['name']) ?>">
        <div class="class-card-body">
            <p class="eyebrow"><?= e($class['duration']) ?> · Maks. 6 peserta</p>
            <h2><?= e($class['name']) ?></h2>
            <p><?= e($class['description']) ?></p>
            <div class="class-meta"><strong><?= rupiah($class['price']) ?></strong><span><?= e($class['room']) ?></span></div>
            <form method="post"><input type="hidden" name="action" value="choose_class"><input type="hidden" name="class_id" value="<?= e($id) ?>"><button class="btn full" type="submit">Pilih Kelas</button></form>
        </div>
    </article>
<?php endforeach; ?>
</section>
