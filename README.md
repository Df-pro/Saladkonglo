<div align="center">

<img src="./docs/menu/logo-512.png" alt="Logo Salad Konglo" width="125">

<h1>Salad Konglo</h1>

<p>Proyek UAS Rekayasa Perangkat Lunak · Semester 5<br>
Dikembangkan bersama <strong>Jajip</strong> sebagai klien</p>

<p><a href="https://saladkonglo.my.id/">Beranda</a>   ·   <a href="https://saladkonglo.my.id/menu">Lihat menu</a>   ·   <a href="https://saladkonglo.my.id/tentang">Tentang Salad Konglo</a></p>
</div>

<p>Pelanggan bisa membandingkan harga dan isian salad roll sebelum memesan. Saat tombol <strong>Pesan via WhatsApp</strong> ditekan, nama produk sudah terisi di kolom pesan.</p>
<table align="center">
<tr>
<td width="33%" align="center"><img src="./docs/menu/egg-salad-roll.jpg" alt="Egg Salad Roll" width="245"><br><br><strong>Egg Salad Roll</strong><br>Rp30.000<br><br></td>
<td width="34%" align="center"><img src="./docs/menu/chicken-salad-roll.jpg" alt="Chicken Salad Roll" width="245"><br><br><strong>Chicken Salad Roll</strong><br>Rp35.000<br><br></td>
<td width="33%" align="center"><img src="./docs/menu/salad-roll.jpg" alt="Salad Roll" width="245"><br><br><strong>Salad Roll</strong><br>Rp25.000<br><br></td>
</tr>
</table>

<p align="center"><sub>Harga di atas mengikuti data awal aplikasi. Harga terbaru tersedia di halaman Menu.</sub></p>

<h2>Cara kerja website</h2>
<p><strong>Pelanggan</strong> bisa langsung membuka Beranda, Menu, dan Tentang tanpa membuat akun. Kalau masih ingin bertanya soal bahan atau jam buka, pelanggan bisa mengirim pesan umum lewat WhatsApp tanpa memilih produk terlebih dahulu.</p>
<p><strong>Pengelola</strong> bisa mengganti foto, harga, dan komposisi lewat panel admin. Misalnya, kalau Chicken Salad Roll habis, Jajip bisa menyembunyikannya dari katalog lalu menampilkannya lagi saat tersedia.</p>
<p>Konfirmasi dan pembayaran berlangsung lewat WhatsApp. Website tidak menyimpan riwayat pesanan.</p>
<h2>Tim proyek</h2>
<table>
<thead>
<tr>
<th>Peran</th>
<th>Nama</th>
</tr>
</thead>
<tbody>
<tr>
<td>Pengembangan website</td>
<td>Danish dan Azka</td>
</tr>
<tr>
<td>Pengujian</td>
<td>Zami</td>
</tr>
<tr>
<td>Desain antarmuka (UI)</td>
<td>Adrian</td>
</tr>
<tr>
<td>Klien</td>
<td>Jajip</td>
</tr>
<tr>
<td>Penyusunan SRS</td>
<td>Dwi</td>
</tr>
</tbody>
</table>
<h2>Teknologi</h2>
<p>Antarmuka menggunakan HTML, CSS, dan JavaScript. PHP menangani permintaan halaman dan API, sedangkan MySQL menyimpan data melalui PDO. Apache mengatur rute melalui <code>.htaccess</code>.</p>
<details>
<summary><strong>Jelajahi struktur proyek</strong></summary>

<table>
<thead>
<tr>
<th>Lokasi</th>
<th>Fungsi</th>
</tr>
</thead>
<tbody>
<tr>
<td><a href="DDL/saladkonglo.sql">DDL/saladkonglo.sql</a></td>
<td>Skema basis data</td>
</tr>
<tr>
<td><a href="SaladKonglo/index.php">SaladKonglo/index.php</a></td>
<td>Titik masuk website dan API</td>
</tr>
<tr>
<td><a href="SaladKonglo/inc.koneksi.php">SaladKonglo/inc.koneksi.php</a></td>
<td>Koneksi basis data dan fungsi pendukung</td>
</tr>
<tr>
<td><a href="SaladKonglo/pages/">SaladKonglo/pages/</a></td>
<td>Halaman, API, pengelolaan produk dan promo, serta instalasi</td>
</tr>
<tr>
<td><a href="SaladKonglo/pages/seed/">SaladKonglo/pages/seed/</a></td>
<td>Foto produk awal</td>
</tr>
<tr>
<td><a href="SaladKonglo/themes/">SaladKonglo/themes/</a></td>
<td>CSS, JavaScript, font, dan gambar</td>
</tr>
<tr>
<td><a href="SaladKonglo/upload/menu/">SaladKonglo/upload/menu/</a></td>
<td>Penyimpanan foto menu yang diunggah</td>
</tr>
</tbody>
</table>
</details>

<h2>Instalasi</h2>
<p>Siapkan Git, Bash, PHP 8.1 atau lebih baru dengan PHP CLI dan PDO MySQL, MySQL, serta Apache dengan <code>mod_rewrite</code> dan dukungan <code>.htaccess</code>. Di Windows, gunakan Git Bash untuk menjalankan skrip instalasi.</p>
<h3>1. Ambil kode proyek</h3>
<div><pre><code><a href="#cb1-1" aria-hidden="true" tabindex="-1"></a>git clone https://github.com/Df-pro/Saladkonglo.git
<a href="#cb1-2" aria-hidden="true" tabindex="-1"></a>cd Saladkonglo</code></pre></div>
<h3>2. Siapkan server dan basis data</h3>
<ol type="1">
<li>Arahkan <code>DocumentRoot</code> Apache ke folder <code>SaladKonglo/</code> di dalam repositori. Biarkan folder <code>DDL/</code> berada di luar direktori publik.</li>
<li>Buat basis data MySQL kosong dan akun yang dapat membuat tabel serta membaca dan menulis data di dalamnya.</li>
<li>Pastikan proses instalasi dapat membuat <code>SaladKonglo/config.php</code> dan menulis foto ke <code>SaladKonglo/upload/menu/</code>. Proses PHP pada server juga perlu membaca konfigurasi dan mengelola foto.</li>
</ol>
<blockquote>
<p><strong>Untuk pengujian lokal:</strong> konfigurasi bawaan mengalihkan pengunjung ke <code>https://saladkonglo.my.id</code>. Sebelum instalasi, sesuaikan aturan pengalihan di <code>SaladKonglo/.htaccess</code> dan nilai <code>origin</code> di <code>SaladKonglo/pages/setup.php</code> dengan alamat HTTPS lingkungan pengujian.</p>
</blockquote>
<h3>3. Jalankan instalasi dari direktori utama repositori</h3>
<div><pre><code><a href="#cb2-1" aria-hidden="true" tabindex="-1"></a>bash SaladKonglo/pages/pasang.sh</code></pre></div>
<p>Masukkan nama basis data, pengguna, kata sandi, host, port MySQL, email admin, dan kata sandi admin minimal 10 karakter. Skrip membaca skema SQL secara otomatis, membuat akun admin, dan memasukkan tiga produk awal beserta fotonya.</p>
<p>Simpan <code>SaladKonglo/config.php</code> hanya di lingkungan instalasi. File ini berisi kredensial basis data dan kunci aplikasi. Masukkan jalurnya ke <code>.gitignore</code> sebelum melakukan commit berikutnya.</p>
<h2>Pengujian</h2>
<table>
<thead>
<tr>
<th>Langkah uji</th>
<th>Hasil yang diharapkan</th>
</tr>
</thead>
<tbody>
<tr>
<td>Buka <code>/menu</code> pada instalasi baru</td>
<td>Egg Salad Roll, Chicken Salad Roll, dan Salad Roll tampil beserta foto dan harga</td>
</tr>
<tr>
<td>Buka detail Egg Salad Roll</td>
<td>Informasi bahan dan alergen dapat dibaca</td>
</tr>
<tr>
<td>Pilih tombol pemesanan</td>
<td>WhatsApp terbuka dengan tujuan nomor toko yang dikonfigurasi</td>
</tr>
<tr>
<td>Masuk ke <code>/admin</code>, ubah harga satu produk, lalu muat ulang katalog</td>
<td>Harga baru tampil pada menu pembeli</td>
</tr>
<tr>
<td>Sembunyikan produk lalu tampilkan kembali</td>
<td>Katalog mengikuti pengaturan admin</td>
</tr>
</tbody>
</table>
<p>Gunakan data uji saat demonstrasi dan kembalikan perubahan setelah selesai.</p>
