# Alur pembayaran

## Yang sudah berjalan di aplikasi

1. Pengguna memilih produk, ukuran, dan jumlah, lalu menambahkannya ke keranjang.
2. Dari keranjang, pengguna membuka checkout, mengisi nama penerima, nomor telepon, alamat, dan memilih COD, Virtual Account, atau QRIS.
3. Server memvalidasi data dan membuat pesanan beserta snapshot nama produk, ukuran, jumlah, harga, total, alamat, dan metode pembayaran di tabel `orders` dan `order_items`.
4. Pengguna diarahkan ke halaman pembayaran milik pesanan. COD menampilkan instruksi bayar ke kurir. VA dan QRIS saat ini hanya tampilan demo; aplikasi belum menerbitkan nomor VA atau QR sungguhan.

## Batasan demo

Belum ada payment gateway/API yang terhubung. Karena itu pembayaran VA/QRIS tidak dapat diproses atau diverifikasi, dan statusnya tidak berubah otomatis. Jangan menganggap tampilan instruksi sebagai bukti pembayaran. Pesanan COD juga belum memiliki konfirmasi penerimaan dari kurir.

## Jika ditanya dosen tentang API

Jawaban yang akurat: “Saat ini saya sudah membuat alur checkout dan pencatatan pesanan di sisi Laravel, tetapi belum mengintegrasikan API pembayaran eksternal. Nomor Virtual Account dan QRIS asli harus dibuat oleh payment gateway.”

Untuk integrasi sungguhan, backend biasanya perlu melakukan langkah berikut:

1. Pilih payment gateway yang menyediakan metode VA dan QRIS, buat akun merchant dan aktifkan mode sandbox.
2. Simpan API key dan secret di environment server (`.env`), jangan pernah menaruhnya di JavaScript/browser atau repository.
3. Saat checkout VA/QRIS, backend mengirim permintaan pembuatan transaksi ke API gateway berisi ID pesanan unik, total, detail produk, dan metode yang diminta.
4. Simpan ID transaksi gateway, nomor VA atau payload/URL QRIS, batas waktu, dan status awal pada pesanan. Tampilkan data yang dikembalikan gateway pada halaman pembayaran.
5. Sediakan endpoint webhook publik khusus. Validasi tanda tangan webhook dengan secret, cek ID pesanan dan jumlah, lalu ubah status pembayaran hanya setelah notifikasi valid diterima. Buat pemrosesan idempoten agar notifikasi berulang tidak menggandakan perubahan.
6. Untuk halaman status, backend membaca status dari database sendiri. Jika perlu rekonsiliasi, backend meminta status transaksi ke API gateway menggunakan kredensial server.
7. Uji skenario berhasil, kedaluwarsa, gagal, nominal tidak cocok, tanda tangan salah, dan webhook duplikat di sandbox sebelum memakai kredensial produksi.

COD tidak memerlukan API pembayaran online; statusnya berubah setelah kurir atau admin mengonfirmasi pembayaran tunai. Endpoint/API internal Laravel juga dapat dibuat untuk mengelola pesanan, tetapi itu berbeda dari API gateway yang benar-benar memproses uang.

## Menyiapkan database lokal

Setelah mengambil perubahan ini, jalankan migrasi Laravel agar tabel pesanan tersedia:

```bash
php artisan migrate
```
