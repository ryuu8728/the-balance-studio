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
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Koneksi database gagal. Pastikan MySQL XAMPP aktif dan database the_balance_studio sudah dibuat. Detail: ' . htmlspecialchars($e->getMessage()));
}

if (!isset($_SESSION['customer'])) $_SESSION['customer'] = null;
if (!isset($_SESSION['selected_class'])) $_SESSION['selected_class'] = null;
if (!isset($_SESSION['selected_schedule'])) $_SESSION['selected_schedule'] = null;
if (!isset($_SESSION['last_booking'])) $_SESSION['last_booking'] = null;

$classes = [
    'mat' => [
        'name' => 'Mat Pilates',
        'room' => 'Ruang Mat Pilates',
        'price' => 125000,
        'duration' => '60 menit',
        'description' => 'Latihan dasar untuk memperkuat otot inti, memperbaiki postur, dan meningkatkan fleksibilitas.',
        'image' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1000&q=85'
    ],
    'reformer' => [
        'name' => 'Reformer Pilates',
        'room' => 'Ruang Reformer Pilates',
        'price' => 200000,
        'duration' => '60 menit',
        'description' => 'Latihan menggunakan mesin reformer untuk gerakan yang lebih terarah dan terkontrol.',
        'image' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1000&q=85'
    ],
    'yoga' => [
        'name' => 'Yoga',
        'room' => 'Ruang Yoga',
        'price' => 150000,
        'duration' => '60 menit',
        'description' => 'Latihan pernapasan, keseimbangan, dan kelenturan untuk membantu tubuh lebih rileks.',
        'image' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=1000&q=85'
    ]
];

$allowedTimes = ['08:00', '11:00', '13:00', '14:30'];
$instructors = ['Ayu', 'Nadia', 'Maya'];

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
function rupiah($value) {
    return 'Rp' . number_format((int)$value, 0, ',', '.');
}
function go($page = 'beranda') {
    header('Location: index.php?page=' . urlencode($page));
    exit;
}

$page = $_GET['page'] ?? 'beranda';
$action = $_GET['action'] ?? '';

if ($action === 'logout') {
    $_SESSION['customer'] = null;
    $_SESSION['selected_class'] = null;
    $_SESSION['selected_schedule'] = null;
    $_SESSION['notice'] = 'Kamu berhasil keluar dari akun.';
    go('beranda');
}

$notice = $_SESSION['notice'] ?? '';
unset($_SESSION['notice']);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = $_POST['action'] ?? '';

    if ($postAction === 'register') {
        $name = trim($_POST['name'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $phone = trim($_POST['phone'] ?? '');
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Nama dan email yang valid wajib diisi.';
            $page = 'daftar';
        } else {
            $_SESSION['customer'] = ['name' => $name, 'email' => $email, 'phone' => $phone];
            $_SESSION['notice'] = 'Pendaftaran berhasil. Selamat datang!';
            go('dashboard');
        }
    }

    if ($postAction === 'login') {
        $name = trim($_POST['name'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Masukkan nama dan email dengan benar.';
            $page = 'masuk';
        } else {
            $_SESSION['customer'] = ['name' => $name, 'email' => $email, 'phone' => ''];
            $_SESSION['notice'] = 'Kamu berhasil masuk.';
            go('dashboard');
        }
    }

    if ($postAction === 'choose_class') {
        $classId = $_POST['class_id'] ?? '';
        if (!isset($classes[$classId])) {
            $error = 'Pilihan kelas tidak ditemukan.';
            $page = 'kelas';
        } else {
            $_SESSION['selected_class'] = $classId;
            $_SESSION['selected_schedule'] = null;
            go('jadwal');
        }
    }

    if ($postAction === 'choose_schedule') {
        if (!$_SESSION['customer']) {
            $_SESSION['notice'] = 'Silakan masuk atau daftar sebelum melakukan pemesanan.';
            go('masuk');
        }
        $classId = $_SESSION['selected_class'];
        $date = $_POST['booking_date'] ?? '';
        $time = $_POST['booking_time'] ?? '';
        $instructor = $_POST['instructor'] ?? '';

        $dateObject = DateTime::createFromFormat('Y-m-d', $date);
        if (!isset($classes[$classId]) || !$dateObject || $dateObject->format('Y-m-d') !== $date || $date < date('Y-m-d') || !in_array($time, $allowedTimes, true) || !in_array($instructor, $instructors, true)) {
            $error = 'Periksa kembali tanggal, jam, dan instruktur yang dipilih.';
            $page = 'jadwal';
        } else {
            $room = $classes[$classId]['room'];
            $check = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE booking_date = ? AND booking_time = ? AND instructor = ? AND room_name <> ? AND status <> 'Dibatalkan'");
            $check->execute([$date, $time, $instructor, $room]);
            if ((int)$check->fetchColumn() > 0) {
                $error = 'Instruktur tersebut sudah mengajar di ruangan lain pada jam yang sama. Silakan pilih instruktur atau jam lain.';
                $page = 'jadwal';
            } else {
                $_SESSION['selected_schedule'] = [
                    'date' => $date,
                    'time' => $time,
                    'instructor' => $instructor
                ];
                go('ringkasan');
            }
        }
    }

    if ($postAction === 'pay') {
        if (!$_SESSION['customer'] || !$_SESSION['selected_class'] || !$_SESSION['selected_schedule']) {
            $error = 'Data pemesanan belum lengkap. Silakan ulangi pemesanan.';
            $page = 'kelas';
        } else {
            $classId = $_SESSION['selected_class'];
            $class = $classes[$classId];
            $schedule = $_SESSION['selected_schedule'];
            $customerData = $_SESSION['customer'];

            try {
                $pdo->beginTransaction();

                $slotQuery = $pdo->prepare("SELECT id FROM booking_slots WHERE booking_date = ? AND booking_time = ? AND room_name = ? FOR UPDATE");
                $slotQuery->execute([$schedule['date'], $schedule['time'], $class['room']]);
                $slotId = $slotQuery->fetchColumn();

                if (!$slotId) {
                    $insertSlot = $pdo->prepare("INSERT INTO booking_slots (booking_date, booking_time, room_name) VALUES (?, ?, ?)");
                    $insertSlot->execute([$schedule['date'], $schedule['time'], $class['room']]);
                    $slotId = $pdo->lastInsertId();
                    // Lock the newly created slot for this transaction.
                    $slotQuery->execute([$schedule['date'], $schedule['time'], $class['room']]);
                    $slotId = $slotQuery->fetchColumn();
                }

                $countQuery = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE slot_id = ? AND status <> 'Dibatalkan'");
                $countQuery->execute([$slotId]);
                $participantCount = (int)$countQuery->fetchColumn();

                if ($participantCount >= 6) {
                    $pdo->rollBack();
                    $error = 'Maaf, kelas pada jadwal ini sudah penuh. Silakan pilih jadwal lain.';
                    $page = 'jadwal';
                } else {
                    $teacherCheck = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE booking_date = ? AND booking_time = ? AND instructor = ? AND room_name <> ? AND status <> 'Dibatalkan'");
                    $teacherCheck->execute([$schedule['date'], $schedule['time'], $schedule['instructor'], $class['room']]);
                    if ((int)$teacherCheck->fetchColumn() > 0) {
                        $pdo->rollBack();
                        $error = 'Instruktur sudah memiliki jadwal di ruangan lain pada waktu tersebut.';
                        $page = 'jadwal';
                    } else {
                        $bookingCode = 'TBS' . date('ymd') . strtoupper(bin2hex(random_bytes(3)));
                        $insertBooking = $pdo->prepare("INSERT INTO bookings (booking_code, customer_name, customer_email, class_id, class_name, room_name, booking_date, booking_time, instructor, price, status, slot_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Terkonfirmasi', ?)");
                        $insertBooking->execute([
                            $bookingCode,
                            $customerData['name'],
                            $customerData['email'],
                            $classId,
                            $class['name'],
                            $class['room'],
                            $schedule['date'],
                            $schedule['time'],
                            $schedule['instructor'],
                            $class['price'],
                            $slotId
                        ]);
                        $pdo->commit();

                        $_SESSION['last_booking'] = [
                            'booking_code' => $bookingCode,
                            'class_name' => $class['name'],
                            'room_name' => $class['room'],
                            'booking_date' => $schedule['date'],
                            'booking_time' => $schedule['time'],
                            'instructor' => $schedule['instructor'],
                            'price' => $class['price']
                        ];
                        $_SESSION['selected_class'] = null;
                        $_SESSION['selected_schedule'] = null;
                        go('berhasil');
                    }
                }
            } catch (Throwable $e) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                $error = 'Pemesanan belum berhasil disimpan. Silakan coba lagi. Detail: ' . $e->getMessage();
                $page = 'pembayaran';
            }
        }
    }
}

$customer = $_SESSION['customer'];
require __DIR__ . '/pages/layout.php';
