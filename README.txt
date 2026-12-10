THE BALANCE STUDIO - FULL PROJECT

FOLDER
- customer/   : website customer
- admin/      : dashboard pemilik/admin
- instruktur/ : dashboard instruktur
- database/   : SQL database
- README.txt  : petunjuk

INSTALLATION
1. Extract this folder to C:\xampp\htdocs\the-balance-studio
2. Run Apache and MySQL in XAMPP.
3. Database yang digunakan: the_balance_studio.
4. Jika database dan tabel bookings serta booking_slots sudah ada dari paket customer sebelumnya, JANGAN import SQL ulang.
5. Jika belum ada, import database/the_balance_studio.sql melalui phpMyAdmin.
6. Customer:   http://localhost/the-balance-studio/customer/
7. Admin:      http://localhost/the-balance-studio/admin/
8. Instruktur: http://localhost/the-balance-studio/instruktur/

DEMO ACCESS
Admin:
- Username: admin
- Password: admin123

Instruktur:
- Pilih Ayu, Nadia, atau Maya.
- Login instruktur saat ini hanya pemilihan nama (belum memakai password).

BOOKING / DATABASE
- Admin dan instruktur membaca data dari tabel bookings dan booking_slots yang sama dengan website customer.
- Admin dapat mencari booking dan memperbarui status menjadi Terkonfirmasi, Selesai, atau Dibatalkan.
- Pembatalan mempertahankan catatan booking di database.
- Instruktur hanya melihat booking yang ditugaskan kepada nama instruktur yang dipilih.
- Kapasitas sesi: maksimal 6 peserta.
- Jam tersedia customer: 08:00, 11:00, 13:00, 14:30. Tidak ada pilihan pukul 14:00.
- Ruang: Ruang Mat Pilates, Ruang Reformer Pilates, Ruang Yoga.
- Pembayaran QRIS masih simulasi, tidak ada transaksi uang sungguhan.

CATATAN KEAMANAN / BATASAN PROTOTIPE
- Login customer masih berbasis session dan belum memiliki tabel users/password permanen.
- Login admin menggunakan kredensial demo hardcoded; ganti sebelum dipakai di lingkungan nyata.
- Login instruktur masih pemilihan nama tanpa password.
- Belum ada fitur manajemen akun/staf, edit harga/kelas, ekspor laporan, atau gateway pembayaran.
- Cocok sebagai prototype tugas kuliah/lokal, bukan deployment produksi.
