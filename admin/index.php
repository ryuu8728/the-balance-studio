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
function money($v) { return 'Rp' . number_format((int)$v, 0, ',', '.'); }

$adminAccount = ['username' => 'admin', 'password' => 'admin123'];
$error = '';
$notice = $_SESSION['notice'] ?? '';
unset($_SESSION['notice']);

if (isset($_GET['logout'])) {
    unset($_SESSION['tbs_admin']);
    header('Location: index.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'login') {
    if (($_POST['username'] ?? '') === $adminAccount['username'] &&
        ($_POST['password'] ?? '') === $adminAccount['password']) {
        $_SESSION['tbs_admin'] = true;
        header('Location: index.php'); exit;
    }
    $error = 'Username atau password admin tidak sesuai.';
}

if (empty($_SESSION['tbs_admin'])):
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Login | The Balance Studio</title><link rel="stylesheet" href="assets/admin.css"></head>
<body class="login-body">
<div class="login-wrap">
    <div class="login-art"><span class="eyebrow">THE BALANCE STUDIO</span><h1>Manage with<br><em>balance.</em></h1><p>Kelola kelas, jadwal, dan pemesanan studio dalam satu tempat.</p></div>
    <form class="login-card" method="post">
        <span class="eyebrow">ADMIN PORTAL</span><h2>Selamat datang.</h2><p>Masuk ke dashboard pemilik studio.</p>
        <?php if ($error): ?><div class="alert error"><?= h($error) ?></div><?php endif; ?>
        <input type="hidden" name="action" value="login">
        <label>Username</label><input name="username" required placeholder="Username admin">
        <label>Password</label><input name="password" type="password" required placeholder="Password">
        <button class="btn" type="submit">Masuk Dashboard</button>
        <small>Demo login: <b>admin</b> / <b>admin123</b></small>
        <a class="back" href="../customer/">← Kembali ke website</a>
    </form>
</div></body></html>
<?php
exit;
endif;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_status') {
    $id = (int)($_POST['booking_id'] ?? 0);
    $status = $_POST['status'] ?? '';
    if (in_array($status, ['Terkonfirmasi', 'Selesai', 'Dibatalkan'], true)) {
        $stmt = $pdo->prepare('UPDATE bookings SET status = ? WHERE id = ?');
        $stmt->execute([$status, $id]);
        $_SESSION['notice'] = 'Status pemesanan berhasil diperbarui.';
    }
    header('Location: index.php?page=bookings'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete_booking') {
    $id = (int)($_POST['booking_id'] ?? 0);
    // Keep booking history; mark it cancelled instead of deleting the record.
    $stmt = $pdo->prepare("UPDATE bookings SET status = 'Dibatalkan' WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['notice'] = 'Pemesanan dibatalkan. Riwayat tetap tersimpan.';
    header('Location: index.php?page=bookings'); exit;
}

$page = $_GET['page'] ?? 'dashboard';
$allowed = ['dashboard', 'bookings', 'schedule'];
if (!in_array($page, $allowed, true)) $page = 'dashboard';

$total = (int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE status <> 'Dibatalkan'")->fetchColumn();
$confirmed = (int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'Terkonfirmasi'")->fetchColumn();
$completed = (int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'Selesai'")->fetchColumn();
$revenue = (int)$pdo->query("SELECT COALESCE(SUM(price),0) FROM bookings WHERE status IN ('Terkonfirmasi','Selesai')")->fetchColumn();
$today = date('Y-m-d');
$todayStmt = $pdo->prepare("SELECT * FROM bookings WHERE booking_date = ? ORDER BY booking_time ASC");
$todayStmt->execute([$today]);
$todayBookings = $todayStmt->fetchAll();

$search = trim($_GET['q'] ?? '');
if ($page === 'bookings') {
    if ($search !== '') {
        $stmt = $pdo->prepare("SELECT * FROM bookings WHERE customer_name LIKE ? OR customer_email LIKE ? OR booking_code LIKE ? ORDER BY booking_date DESC, booking_time DESC");
        $like = '%' . $search . '%';
        $stmt->execute([$like, $like, $like]);
    } else {
        $stmt = $pdo->query("SELECT * FROM bookings ORDER BY booking_date DESC, booking_time DESC, created_at DESC");
    }
    $bookings = $stmt->fetchAll();
}
if ($page === 'schedule') {
    $dateFilter = $_GET['date'] ?? $today;
    $stmt = $pdo->prepare("SELECT * FROM bookings WHERE booking_date = ? ORDER BY booking_time, room_name");
    $stmt->execute([$dateFilter]);
    $scheduleRows = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Dashboard | The Balance Studio</title><link rel="stylesheet" href="assets/admin.css"></head>
<body>
<div class="app-shell">
<aside class="sidebar">
    <a class="brand" href="index.php">the balance <span>studio</span></a>
    <div class="side-caption">MANAGEMENT</div>
    <a class="<?= $page==='dashboard'?'active':'' ?>" href="index.php">▦ <span>Dashboard</span></a>
    <a class="<?= $page==='bookings'?'active':'' ?>" href="index.php?page=bookings">▤ <span>Pemesanan</span></a>
    <a class="<?= $page==='schedule'?'active':'' ?>" href="index.php?page=schedule">▦ <span>Jadwal Kelas</span></a>
    <div class="side-bottom"><a href="../customer/" target="_blank">↗ <span>Lihat Website</span></a><a href="index.php?logout=1">⇥ <span>Keluar</span></a></div>
</aside>
<main class="main-area">
<header class="topbar"><div><span class="eyebrow">OWNER / ADMIN</span><h1><?= $page==='dashboard'?'Dashboard':($page==='bookings'?'Data Pemesanan':'Jadwal Kelas') ?></h1></div><div class="admin-profile"><span class="avatar">A</span><div><b>Admin Studio</b><small>Pemilik</small></div></div></header>
<?php if ($notice): ?><div class="alert success"><?= h($notice) ?></div><?php endif; ?>

<?php if ($page === 'dashboard'): ?>
<section class="welcome-panel"><div><span class="eyebrow">STUDIO OVERVIEW</span><h2>Selamat datang kembali.</h2><p>Pantau aktivitas The Balance Studio hari ini.</p></div><div class="welcome-date"><?= date('d F Y') ?></div></section>
<section class="stats-grid">
    <article class="stat-card"><span>Total booking aktif</span><strong><?= $total ?></strong><small>Semua jadwal yang tidak dibatalkan</small></article>
    <article class="stat-card"><span>Menunggu / terkonfirmasi</span><strong><?= $confirmed ?></strong><small>Pemesanan terkonfirmasi</small></article>
    <article class="stat-card"><span>Sesi selesai</span><strong><?= $completed ?></strong><small>Booking berstatus selesai</small></article>
    <article class="stat-card"><span>Total nilai booking</span><strong class="money"><?= money($revenue) ?></strong><small>Akumulasi booking aktif dan selesai</small></article>
</section>
<section class="panel"><div class="panel-head"><div><span class="eyebrow">TODAY</span><h2>Jadwal hari ini</h2></div><a class="subtle-link" href="index.php?page=schedule">Lihat jadwal →</a></div>
<?php if (!$todayBookings): ?><div class="empty">Belum ada pemesanan untuk hari ini.</div><?php else: ?>
<div class="table-wrap"><table><thead><tr><th>Jam</th><th>Customer</th><th>Kelas</th><th>Ruangan</th><th>Instruktur</th><th>Status</th></tr></thead><tbody>
<?php foreach ($todayBookings as $b): ?><tr><td><?= h(substr($b['booking_time'],0,5)) ?></td><td><?= h($b['customer_name']) ?><small><?= h($b['customer_email']) ?></small></td><td><?= h($b['class_name']) ?></td><td><?= h($b['room_name']) ?></td><td><?= h($b['instructor']) ?></td><td><span class="pill"><?= h($b['status']) ?></span></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></section>
<?php elseif ($page === 'bookings'): ?>
<section class="panel"><div class="panel-head"><div><span class="eyebrow">CUSTOMER RECORDS</span><h2>Semua pemesanan</h2></div><form class="search" method="get"><input type="hidden" name="page" value="bookings"><input name="q" value="<?= h($search) ?>" placeholder="Cari nama, email, kode..."><button class="btn small">Cari</button></form></div>
<div class="table-wrap"><table><thead><tr><th>Kode / Customer</th><th>Kelas & Ruangan</th><th>Tanggal & Jam</th><th>Instruktur</th><th>Harga</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach ($bookings as $b): ?><tr><td><b><?= h($b['booking_code']) ?></b><small><?= h($b['customer_name']) ?><br><?= h($b['customer_email']) ?></small></td><td><?= h($b['class_name']) ?><small><?= h($b['room_name']) ?></small></td><td><?= h($b['booking_date']) ?><small><?= h(substr($b['booking_time'],0,5)) ?> WITA</small></td><td><?= h($b['instructor']) ?></td><td><?= money($b['price']) ?></td><td><span class="pill"><?= h($b['status']) ?></span></td><td><form method="post" class="inline-form"><input type="hidden" name="action" value="update_status"><input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>"><select name="status"><option <?= $b['status']==='Terkonfirmasi'?'selected':'' ?>>Terkonfirmasi</option><option <?= $b['status']==='Selesai'?'selected':'' ?>>Selesai</option><option <?= $b['status']==='Dibatalkan'?'selected':'' ?>>Dibatalkan</option></select><button class="btn tiny">Simpan</button></form></td></tr><?php endforeach; ?>
<?php if (!$bookings): ?><tr><td colspan="7" class="empty">Belum ada data pemesanan.</td></tr><?php endif; ?>
</tbody></table></div></section>
<?php else: ?>
<section class="panel"><div class="panel-head"><div><span class="eyebrow">DAILY CLASS PLAN</span><h2>Jadwal berdasarkan tanggal</h2></div><form class="search" method="get"><input type="hidden" name="page" value="schedule"><input type="date" name="date" value="<?= h($dateFilter) ?>"><button class="btn small">Tampilkan</button></form></div>
<div class="table-wrap"><table><thead><tr><th>Jam</th><th>Kelas</th><th>Ruangan</th><th>Instruktur</th><th>Customer</th><th>Status</th></tr></thead><tbody>
<?php foreach ($scheduleRows as $b): ?><tr><td><?= h(substr($b['booking_time'],0,5)) ?></td><td><?= h($b['class_name']) ?></td><td><?= h($b['room_name']) ?></td><td><?= h($b['instructor']) ?></td><td><?= h($b['customer_name']) ?></td><td><span class="pill"><?= h($b['status']) ?></span></td></tr><?php endforeach; ?>
<?php if (!$scheduleRows): ?><tr><td colspan="6" class="empty">Belum ada booking pada tanggal ini.</td></tr><?php endif; ?>
</tbody></table></div></section>
<?php endif; ?>
<footer class="footer-note">The Balance Studio · Admin Management</footer>
</main></div></body></html>
