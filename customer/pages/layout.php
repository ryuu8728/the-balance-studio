<?php
$page = $page ?? ($_GET['page'] ?? 'beranda');
$customer = $customer ?? null;
$notice = $notice ?? '';
$error = $error ?? '';

$pages = [
    'beranda' => 'beranda.php',
    'daftar' => 'daftar.php',
    'masuk' => 'masuk.php',
    'dashboard' => 'dashboard.php',
    'kelas' => 'kelas.php',
    'jadwal' => 'jadwal.php',
    'ringkasan' => 'ringkasan.php',
    'pembayaran' => 'pembayaran.php',
    'berhasil' => 'berhasil.php',
    'jadwal-saya' => 'jadwal-saya.php',
    'profil' => 'profil.php'
];
$currentPage = $pages[$page] ?? 'beranda.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Balance Studio | Pilates & Yoga</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/customer.css">
</head>
<body>
<header class="site-header">
    <div class="nav-wrap">
        <a class="brand" href="index.php?page=beranda">the balance <span>studio</span></a>
        <button class="menu-toggle" id="menuToggle" aria-label="Buka menu">☰</button>
        <nav class="main-nav" id="mainNav">
            <a href="index.php?page=beranda">Beranda</a>
            <a href="index.php?page=kelas">Kelas</a>
            <?php if ($customer): ?>
                <a href="index.php?page=jadwal-saya">Jadwal Saya</a>
                <a href="index.php?page=profil">Profil</a>
                <a class="nav-cta" href="index.php?action=logout">Keluar</a>
            <?php else: ?>
                <a href="index.php?page=masuk">Masuk</a>
                <a class="nav-cta" href="index.php?page=daftar">Daftar</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<?php if ($notice): ?><div class="alert success"><?= e($notice) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>

<main>
    <?php
    $filePath = __DIR__ . '/' . $currentPage;
    if (is_file($filePath)) {
        require $filePath;
    } else {
        echo '<section class="section narrow"><h1>Halaman belum tersedia</h1><p>Silakan kembali ke beranda.</p><a class="btn" href="index.php">Kembali</a></section>';
    }
    ?>
</main>

<footer class="site-footer">
    <a class="brand footer-brand" href="index.php">the balance <span>studio</span></a>
    <p>Find your balance, one breath at a time.</p>
    <small>© <?= date('Y') ?> The Balance Studio. All rights reserved.</small>
</footer>
<script src="assets/js/customer.js"></script>
</body>
</html>
