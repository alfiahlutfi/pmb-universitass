🎓 PMB UNIVERSITAS (SISTEM PENERIMAAN MAHASISWA BARU)

👩‍💻 DEVELOPER
Alfiah Lutfi Sabilah (2488010032)

📌 DESKRIPSI
Sistem Penerimaan Mahasiswa Baru berbasis web menggunakan PHP dan MySQL dengan sistem login multi role (admin dan mahasiswa) serta tampilan modern, premium, dan responsif.

✨ FITUR

👨‍🎓 MAHASISWA
- 📝 Registrasi akun
- 🔐 Login dan logout
- 📄 Mengisi formulir pendaftaran
- 📤 Upload berkas (foto, ijazah, rapor)
- 🎯 Melihat hasil seleksi
- 💳 Upload bukti pembayaran
- 📢 Melihat informasi ospek

🧑‍💼 ADMIN
- 🔐 Login admin
- 📊 Dashboard statistik pendaftar
- ✔️ Verifikasi pendaftaran mahasiswa
- 💰 Konfirmasi pembayaran
- 📁 Monitoring data mahasiswa

🔑 AKUN LOGIN

🧑‍💼 ADMIN
Email: admin@gmail.com
Password: admin123

👨‍🎓 MAHASISWA
Email: taesan@gmail.com
Password: taesan123

🗄️ DATABASE
Nama database: pmb_universitas2

Tabel:
- users
- pendaftaran
- pembayaran
- berkas

⚙️ INSTALASI
1. Masukkan project ke folder htdocs (XAMPP)
2. Import database pmb_universitas2 ke phpMyAdmin
3. Atur koneksi database di config/koneksi.php
4. Jalankan Apache dan MySQL
5. Buka browser:
   http://localhost/pmb-universitas2/

📁 STRUKTUR FOLDER
pmb-universitas/
- admin/
- mahasiswa/
- auth/
- config/
- uploads/
- index.php

🛠️ TEKNOLOGI
- PHP Native
- MySQL
- Bootstrap 5
- Bootstrap Icons
- Chart.js
- CSS Animation

📌 CATATAN
- Password menggunakan md5 (untuk pembelajaran)
- Sistem bisa dikembangkan ke Laravel / API
- Disarankan PHP versi 8+
