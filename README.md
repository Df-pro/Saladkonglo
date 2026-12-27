<div align="center"><img src="SaladKonglo/themes/images/logo-512.png" alt="Logo Salad Konglo" width="88"><h1>Salad Konglo</h1><p>Proyek UAS Rekayasa Perangkat Lunak · Semester 5<br>
Dikembangkan bersama <strong>Jajip</strong> sebagai klien</p><a href="https://saladkonglo.my.id/">Beranda</a>   ·  
<a href="https://saladkonglo.my.id/menu">Lihat menu</a>   ·  
<a href="https://saladkonglo.my.id/tentang">Tentang Salad Konglo</a>
</div>
Kami membuat website ini supaya pelanggan bisa melihat harga dan isi setiap salad roll sebelum menghubungi Jajip. Begitu pelanggan memilih menu, WhatsApp terbuka dengan nama produk yang sudah terisi. Pelanggan tinggal melengkapi pesan dan mengirimnya.
<table>
<tr>
<td width="33%" align="center"><img src="SaladKonglo/pages/seed/egg-salad-roll.jpg" alt="Egg Salad Roll" width="100%"><br><br><strong>Egg Salad Roll</strong><br>Rp30.000<br><br></td>
<td width="34%" align="center"><img src="SaladKonglo/pages/seed/chicken-salad-roll.jpg" alt="Chicken Salad Roll" width="100%"><br><br><strong>Chicken Salad Roll</strong><br>Rp35.000<br><br></td>
<td width="33%" align="center"><img src="SaladKonglo/pages/seed/salad-roll.jpg" alt="Salad Roll" width="100%"><br><br><strong>Salad Roll</strong><br>Rp25.000<br><br></td>
</tr>
</table><p align="center"><sub>Harga di atas mengikuti data awal aplikasi. Harga terbaru tersedia di halaman Menu.</sub></p>Cara kerja website
Pelanggan bisa langsung membuka Beranda, Menu, dan Tentang tanpa membuat akun. Kalau masih ingin bertanya soal bahan atau jam buka, pelanggan bisa mengirim pesan umum lewat WhatsApp tanpa memilih produk terlebih dahulu.

Pengelola bisa mengganti foto, harga, dan komposisi lewat panel admin. Misalnya, kalau Chicken Salad Roll habis, Jajip bisa menyembunyikannya dari katalog lalu menampilkannya lagi saat tersedia.

Konfirmasi dan pembayaran berlangsung lewat WhatsApp. Website tidak menyimpan riwayat pesanan.
Tim proyek
Peran	Nama
Pengembangan website	Danish dan Azka
Pengujian	Zami
Desain antarmuka (UI)	Adrian
Klien	Jajip
Penyusunan SRS	Dwi
Teknologi
Antarmuka menggunakan HTML, CSS, dan JavaScript. PHP menangani permintaan halaman dan API, sedangkan MySQL menyimpan data melalui PDO. Apache mengatur rute melalui .htaccess.
<details>
<summary><strong>Jelajahi struktur proyek</strong></summary>Lokasi	Fungsi
[saladkonglo.sql](DDL/saladkonglo.sql)	Skema basis data
[index.php](SaladKonglo/index.php)	Titik masuk website dan API
[inc.koneksi.php](SaladKonglo/inc.koneksi.php)	Koneksi basis data dan fungsi pendukung
[](SaladKonglo/pages/)	Halaman, API, pengelolaan produk dan promo, serta instalasi
[](SaladKonglo/pages/seed/)	Foto produk awal
[](SaladKonglo/themes/)	CSS, JavaScript, font, dan gambar
[](SaladKonglo/upload/menu/)	Penyimpanan foto menu yang diunggah
</details>Instalasi
Siapkan Git, Bash, PHP 8.1 atau lebih baru dengan PHP CLI dan PDO MySQL, MySQL, serta Apache dengan mod_rewrite dan dukungan .htaccess. Di Windows, gunakan Git Bash untuk menjalankan skrip instalasi.
1. Ambil kode proyek
git clone https://github.com/Df-pro/Saladkonglo.git
cd Saladkonglo
2. Siapkan server dan basis data
1. Arahkan DocumentRoot Apache ke folder SaladKonglo/ di dalam repositori. Biarkan folder DDL/ berada di luar direktori publik.
2. Buat basis data MySQL kosong dan akun yang dapat membuat tabel serta membaca dan menulis data di dalamnya.
3. Pastikan proses instalasi dapat membuat SaladKonglo/config.php dan menulis foto ke SaladKonglo/upload/menu/. Proses PHP pada server juga perlu membaca konfigurasi dan mengelola foto.
Untuk pengujian lokal: konfigurasi bawaan mengalihkan pengunjung ke https://saladkonglo.my.id. Sebelum instalasi, sesuaikan aturan pengalihan di SaladKonglo/.htaccess dan nilai origin di SaladKonglo/pages/setup.php dengan alamat HTTPS lingkungan pengujian.

3. Jalankan instalasi dari direktori utama repositori
bash SaladKonglo/pages/pasang.sh
Masukkan nama basis data, pengguna, kata sandi, host, port MySQL, email admin, dan kata sandi admin minimal 10 karakter. Skrip membaca skema SQL secara otomatis, membuat akun admin, dan memasukkan tiga produk awal beserta fotonya.

Simpan SaladKonglo/config.php hanya di lingkungan instalasi. File ini berisi kredensial basis data dan kunci aplikasi. Masukkan jalurnya ke .gitignore sebelum melakukan commit berikutnya.
Pengujian
Langkah uji	Hasil yang diharapkan
Buka /menu pada instalasi baru	Egg Salad Roll, Chicken Salad Roll, dan Salad Roll tampil beserta foto dan harga
Buka detail Egg Salad Roll	Informasi bahan dan alergen dapat dibaca
Pilih tombol pemesanan	WhatsApp terbuka dengan tujuan nomor toko yang dikonfigurasi
Masuk ke /admin, ubah harga satu produk, lalu muat ulang katalog	Harga baru tampil pada menu pembeli
Sembunyikan produk lalu tampilkan kembali	Katalog mengikuti pengaturan admin
Gunakan data uji saat demonstrasi dan kembalikan perubahan setelah selesai.
