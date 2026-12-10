<?php
session_start();
date_default_timezone_set('Asia/Makassar');

try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=the_balance_studio;charset=utf8mb4',
        'root',
        '',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    exit('Koneksi database gagal. Pastikan MySQL aktif dan database the_balance_studio tersedia.');
}
function h($v) { return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8'); }

$instructorNames = ['Ayu', 'Nadia', 'Maya'];
$error = '';
if (isset($_GET['logout'])) {
    unset($_SESSION['tbs_instructor']);
    header('Location: index.php'); exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'login') {
    $name = $_POST['instructor'] ?? '';
    if (in_array($name, $instructorNames, true)) {
        $_SESSION['tbs_instructor'] = $name;
        header('Location: index.php'); exit;
    }
    $error = 'Silakan pilih nama instruktur yang tersedia.';
}
if (empty($_SESSION['tbs_instructor'])):
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Instruktur Login | The Balance Studio</title><link rel="stylesheet" href="assets/instructor.css"></head>
<body class="login-body"><div class="login-wrap">
<div class="login-art"><span class="eyebrow">THE BALANCE STUDIO</span><h1>Teach with<br><em>presence.</em></h1><p>Ruang instruktur untuk melihat jadwal kelas dan peserta.</p></div>
<form class="login-card" method="post"><span class="eyebrow">INSTRUCTOR PORTAL</span><h2>Halo, instructor.</h2><p>Pilih nama untuk membuka jadwal mengajar.</p>
<?php if ($error): ?><div class="alert error"><?= h($error) ?></div><?php endif; ?>
<input type="hidden" name="action" value="login"><label>Nama instruktur</label><select name="instructor" required><option value="">Pilih nama</option><?php foreach ($instructorNames as $name): ?><option value="<?= h($name) ?>"><?= h($name) ?></option><?php endforeach; ?></select>
<button class="btn" type="submit">Lihat Jadwal Saya</button><small>Demo instruktur: Ayu, Nadia, atau Maya. Login ini belum memakai password.</small><a class="back" href="../customer/">← Kembali ke website</a></form></div></body></html>
<?php
exit;
endif;

$name = $_SESSION['tbs_instructor'];
$date = $_GET['date'] ?? date('Y-m-d');
$stmt = $pdo->prepare("SELECT booking_date, booking_time, class_name, room_name, instructor, customer_name, customer_email, booking_code, status, COUNT(*) OVER (PARTITION BY booking_date, booking_time, room_name) AS session_count FROM bookings WHERE instructor = ? AND booking_date = ? AND status <> 'Dibatalkan' ORDER BY booking_time, room_name, customer_name");
$stmt->execute([$name, $date]);
$rows = $stmt->fetchAll();

$upcoming = $pdo->prepare("SELECT * FROM bookings WHERE instructor = ? AND booking_date >= ? AND status <> 'Dibatalkan' ORDER BY booking_date, booking_time LIMIT 12");
$upcoming->execute([$name, date('Y-m-d')]);
$upcomingRows = $upcoming->fetchAll();

$grouped = [];
foreach ($rows as $r) {
    $key = $r['booking_date'] . '|' . $r['booking_time'] . '|' . $r['room_name'];
    if (!isset($grouped[$key])) $grouped[$key] = ['first' => $r, 'people' => []];
    $grouped[$key]['people'][] = $r;
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Instructor Dashboard | The Balance Studio</title><link rel="stylesheet" href="assets/instructor.css"></head>
<body><div class="app-shell">
<aside class="sidebar"><a class="brand" href="index.php">the balance <span>studio</span></a><div class="side-caption">INSTRUCTOR SPACE</div><a class="active" href="index.php">▦ <span>Jadwal Saya</span></a><a href="../customer/" target="_blank">↗ <span>Lihat Website</span></a><div class="side-bottom"><a href="index.php?logout=1">⇥ <span>Keluar</span></a></div></aside>
<main class="main-area">
<header class="topbar"><div><span class="eyebrow">INSTRUCTOR PORTAL</span><h1>Halo, <?= h($name) ?>.</h1><p>Ini jadwal mengajarmu di The Balance Studio.</p></div><div class="avatar"><?= h(substr($name,0,1)) ?></div></header>
<section class="welcome-panel"><div><span class="eyebrow">YOUR CLASS SCHEDULE</span><h2>Teach, guide, inspire.</h2><p>Pastikan kamu hadir sebelum sesi dimulai.</p></div><div class="welcome-date"><?= date('d F Y') ?></div></section>
<section class="panel"><div class="panel-head"><div><span class="eyebrow">DAILY PLAN</span><h2>Jadwal mengajar</h2></div><form class="date-form" method="get"><input type="date" name="date" value="<?= h($date) ?>"><button class="btn small">Tampilkan</button></form></div>
<?php if (!$grouped): ?><div class="empty">Tidak ada jadwal mengajar pada tanggal ini.</div><?php else: ?>
<div class="class-session-list">
<?php foreach ($grouped as $session): $first = $session['first']; ?>
<article class="session-card"><div class="session-time"><?= h(substr($first['booking_time'],0,5)) ?><small>WITA</small></div><div class="session-info"><span class="eyebrow"><?= h($first['room_name']) ?></span><h3><?= h($first['class_name']) ?></h3><p><?= h($first['booking_date']) ?> · <?= count($session['people']) ?>/6 peserta terdaftar</p><div class="attendees"><?php foreach ($session['people'] as $person): ?><span><?= h($person['customer_name']) ?></span><?php endforeach; ?></div></div><span class="pill">Terjadwal</span></article>
<?php endforeach; ?>
</div><?php endif; ?></section>
<section class="panel"><div class="panel-head"><div><span class="eyebrow">NEXT SESSIONS</span><h2>Jadwal mendatang</h2></div></div>
<?php if (!$upcomingRows): ?><div class="empty">Belum ada jadwal mendatang.</div><?php else: ?><div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Jam</th><th>Kelas</th><th>Ruangan</th><th>Customer</th><th>Kode Booking</th></tr></thead><tbody>
<?php foreach ($upcomingRows as $r): ?><tr><td><?= h($r['booking_date']) ?></td><td><?= h(substr($r['booking_time'],0,5)) ?></td><td><?= h($r['class_name']) ?></td><td><?= h($r['room_name']) ?></td><td><?= h($r['customer_name']) ?></td><td><?= h($r['booking_code']) ?></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></section>
<footer class="footer-note">The Balance Studio · Instructor Space</footer>
</main></div></body></html>
