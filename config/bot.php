<?php

/*
|--------------------------------------------------------------------------
| Asisten chat (bot AI)
|--------------------------------------------------------------------------
| 'guide' adalah teks panduan toko yang dibaca bot. EDIT isinya agar sesuai
| kebijakan toko yang sebenarnya: bot hanya menjawab dari teks ini, data FAQ,
| produk, dan cabang. Semakin akurat teks ini, semakin akurat jawaban bot.
*/
return [
    // Batas total panggilan AI per hari (melindungi kuota gratis). Lewat batas -> jawaban cadangan dari FAQ.
    'daily_limit' => (int) env('BOT_DAILY_LIMIT', 800),

    'guide' => <<<'TXT'
CARA ORDER
1. Katalog dan keranjang bisa dipakai tanpa akun. Login atau daftar baru diminta saat checkout, dan email akun harus sudah diverifikasi.
2. Pilih produk, klik "Tambah ke Keranjang", buka Keranjang, lalu lanjut ke Checkout.
3. Di checkout, isi atau pilih alamat pengiriman dan pilih metode pengiriman. Ongkir dihitung otomatis dari berat barang dan kota tujuan.
4. Setelah pesanan dibuat, lakukan pembayaran dari halaman detail pesanan sebelum batas waktu (lihat INFO TOKO). Pesanan yang belum dibayar melewati batas itu dibatalkan otomatis.
5. Pantau status di menu Pesanan Saya.

PEMBAYARAN
Cara dan batas waktu pembayaran dijelaskan di bagian INFO TOKO (mengikuti pengaturan sistem). Jangan menyebut metode bayar atau bank tertentu kalau tidak tertulis di data. Status pembayaran dan pesanan bisa dilihat di halaman detail pesanan.

STOK
Stok dihitung saat pembayaran dikonfirmasi. Jika ternyata stok tidak cukup, pesanan tidak bisa dikonfirmasi dan tim admin akan menghubungi pelanggan.

STATUS PESANAN
Urutannya: menunggu bayar, dikonfirmasi, diproses, dikirim, selesai. Nama kurir dan nomor resi muncul di halaman detail pesanan setelah pesanan dikirim.

PEMBATALAN
Pelanggan bisa membatalkan sendiri selama pesanan masih menunggu pembayaran. Jika sudah dibayar, pembatalan harus diajukan ke admin lewat WhatsApp sebelum pesanan dikirim, karena ada pengembalian dana dan stok yang perlu diurus admin.

INVOICE
Invoice PDF bisa diunduh dari halaman detail pesanan di menu Pesanan Saya.

PEMBELIAN PARTAI BESAR DAN HARGA KHUSUS
Harga di website adalah harga resmi per produk. Untuk pembelian partai besar atau permintaan harga khusus, pelanggan perlu menghubungi admin lewat WhatsApp atau halaman Kontak. Bot tidak bisa memberi diskon atau harga khusus.

GARANSI
Garansi aktif otomatis saat pesanan berstatus selesai. Lama garansi mengikuti pengaturan tiap produk; jika produk tidak punya pengaturan sendiri, dipakai garansi standar toko (lihat INFO TOKO).

SERVIS DAN KLAIM GARANSI
Login, buka menu Garansi di akun, lalu klik "Ajukan servis" dan isi keluhan. Produk yang masih dalam masa garansi diservis gratis. Di luar garansi, admin memberi estimasi biaya yang harus disetujui pelanggan sebelum pengerjaan.

RETUR
Retur hanya untuk pesanan yang sudah selesai, diajukan maksimal 7 hari sejak pesanan selesai, dan satu retur per pesanan. Pengajuan disetujui atau ditolak admin, dan refund yang disetujui ditransfer manual oleh admin. Pengajuan lewat tombol "Ajukan Retur" di halaman retur pada akun pelanggan.
TXT,
];
