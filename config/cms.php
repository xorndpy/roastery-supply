<?php

/**
 * Definisi pengaturan situs (PRD 6.5: tidak ada konten yang di-hardcode).
 * Nilai disimpan di tabel `settings` (key/value). Bagian 'default' dipakai bila belum diisi.
 * type: text | textarea | url | email | number | image | select (select wajib punya 'options' => [nilai => label])
 */
return [
    'settings' => [
        'Umum' => [
            'site_name' => ['label' => 'Nama Usaha', 'type' => 'text', 'default' => 'Roastery Supply', 'max' => 100],
            'tagline'   => ['label' => 'Tagline', 'type' => 'text', 'default' => 'Mesin kopi profesional untuk kedai kopi serius.', 'max' => 160],
            'site_logo' => ['label' => 'Logo', 'type' => 'image', 'ratio' => '1/1', 'help' => 'PNG/JPG/WEBP, maks 2 MB.'],
            'site_favicon' => ['label' => 'Favicon (ikon tab browser)', 'type' => 'image', 'ratio' => '1/1', 'help' => 'Kotak (1:1), PNG disarankan, minimal 128 x 128 px. Kosongkan untuk memakai ikon bawaan.'],
        ],
        'Kontak' => [
            'contact_email'   => ['label' => 'Email', 'type' => 'email'],
            'contact_phone'   => ['label' => 'Telepon', 'type' => 'text', 'max' => 30],
            'order_notify_email' => ['label' => 'Email Notifikasi Pesanan', 'type' => 'text', 'max' => 200, 'help' => 'Penerima email "pesanan baru" dan "pembayaran masuk". Pisahkan dengan koma untuk beberapa alamat. Kosong = toko tidak menerima email pesanan.'],
            'contact_whatsapp' => ['label' => 'WhatsApp', 'type' => 'text', 'max' => 20, 'help' => 'Format 628xxxxxxxxxx (tanpa + dan spasi).'],
            'contact_address' => ['label' => 'Alamat', 'type' => 'textarea', 'max' => 500],
            'contact_hours' => ['label' => 'Jam Operasional', 'type' => 'text', 'default' => 'Senin – Sabtu, 08.00 – 17.00 WIB', 'max' => 100],
        ],
        'Media Sosial' => [
            'social_instagram' => ['label' => 'Instagram', 'type' => 'url'],
            'social_facebook'  => ['label' => 'Facebook', 'type' => 'url'],
            'social_tiktok'    => ['label' => 'TikTok', 'type' => 'url'],
            'social_linkedin' => ['label' => 'LinkedIn', 'type' => 'url'],
            'social_youtube'   => ['label' => 'YouTube', 'type' => 'url'],
        ],
        'Rekening Pembayaran' => [
            'bank_name'           => ['label' => 'Nama Bank', 'type' => 'text', 'max' => 50],
            'bank_account_number' => ['label' => 'Nomor Rekening', 'type' => 'text', 'max' => 40],
            'bank_account_name'   => ['label' => 'Atas Nama', 'type' => 'text', 'max' => 100],
            'payment_note'        => ['label' => 'Catatan Pembayaran', 'type' => 'textarea', 'max' => 500, 'help' => 'Tampil di halaman pesanan customer.'],
        ],
        'Keuangan' => [
            'tax_enabled' => ['label' => 'PPN', 'type' => 'select', 'options' => ['0' => 'Tidak dipakai', '1' => 'Harga sudah termasuk PPN'], 'default' => '0', 'help' => 'Bila aktif, laba rugi memisahkan PPN keluaran dari pendapatan dan invoice menampilkan bagian PPN. Total pesanan tidak berubah.'],
            'company_npwp' => ['label' => 'NPWP', 'type' => 'text', 'max' => 30, 'help' => 'Tampil di invoice. Kosongkan bila belum PKP.'],
            'tax_rate' => ['label' => 'Tarif PPN (%)', 'type' => 'number', 'default' => '11', 'max' => 100, 'help' => 'Dipakai bila PPN aktif. Perkiraan biaya payment gateway diatur di config/finance.php.'],
        ],
        'Servis & Garansi' => [
            'warranty_default_months' => ['label' => 'Masa garansi bawaan (bulan)', 'type' => 'number', 'default' => '12', 'max' => 120, 'help' => 'Dipakai untuk produk yang masa garansinya tidak diisi. Isi 0 di produk bila tanpa garansi.'],
        ],
        'WhatsApp' => [
            'wa_enabled' => ['label' => 'Notifikasi WhatsApp', 'type' => 'select', 'options' => ['0' => 'Nonaktif', '1' => 'Aktif'], 'default' => '0', 'help' => 'Butuh WHATSAPP_TOKEN (Fonnte) di .env server. Tanpa token, pengaturan ini tidak berpengaruh.'],
            'wa_store_number' => ['label' => 'Nomor WhatsApp toko', 'type' => 'text', 'max' => 20, 'help' => 'Penerima notifikasi pesanan baru, pembayaran masuk, dan tiket servis. Format 08xx atau 628xx.'],
        ],
        'Invoice (PDF)' => [
            'invoice_logo'   => ['label' => 'Logo Invoice', 'type' => 'image', 'ratio' => '3/1', 'help' => 'Opsional. Kosongkan untuk memakai Logo utama. Disarankan logo mendatar dengan latar putih/transparan.'],
            'invoice_thanks' => ['label' => 'Pesan Penutup', 'type' => 'textarea', 'max' => 300, 'default' => 'Kami selalu berkomitmen memberikan layanan terbaik untuk Anda.', 'help' => 'Tampil di bawah ucapan terima kasih pada invoice.'],
            'invoice_slogan' => ['label' => 'Slogan Footer', 'type' => 'text', 'max' => 60, 'help' => 'Teks kecil di kanan bawah invoice, mis. BREW BETTER. LIVE BETTER. Kosongkan untuk menyembunyikan.'],
        ],
        'Pengiriman' => [
            'free_shipping_min' => ['label' => 'Gratis ongkir untuk belanja minimal (Rp)', 'type' => 'number', 'max' => 1000000000, 'step' => 1000,
                'help' => 'Kosongkan atau 0 untuk menonaktifkan. Dihitung dari belanja setelah diskon voucher.'],
        ],
        'Cicilan' => [
            'installment_rate' => ['label' => 'Bunga cicilan flat per bulan (%)', 'type' => 'text', 'max' => 5, 'default' => '1.5',
                'help' => 'Dipakai untuk estimasi "mulai Rp X/bulan" di halaman produk. Hanya perkiraan, bukan penawaran resmi leasing.'],
        ],
        'Analitik' => [
            'ga4_id'        => ['label' => 'Google Analytics 4 (Measurement ID)', 'type' => 'text', 'max' => 20, 'help' => 'Format G-XXXXXXXXXX. Kosongkan untuk menonaktifkan.'],
            'meta_pixel_id' => ['label' => 'Meta Pixel ID', 'type' => 'text', 'max' => 20, 'help' => 'Hanya angka. Kosongkan untuk menonaktifkan.'],
        ],
        'Halaman Tentang' => [
            'team_1_photo' => ['label' => 'Tim 1 - Foto', 'type' => 'image', 'ratio' => '1/1', 'help' => 'Foto potret 800 x 1000 px, maks 2 MB.'],
            'team_1_name' => ['label' => 'Tim 1 - Nama', 'type' => 'text', 'max' => 80, 'help' => 'Kosong = tidak tampil.'],
            'team_1_role' => ['label' => 'Tim 1 - Peran', 'type' => 'text', 'max' => 80],
            'team_2_photo' => ['label' => 'Tim 2 - Foto', 'type' => 'image', 'ratio' => '1/1', 'help' => 'Foto potret 800 x 1000 px, maks 2 MB.'],
            'team_2_name' => ['label' => 'Tim 2 - Nama', 'type' => 'text', 'max' => 80, 'help' => 'Kosong = tidak tampil.'],
            'team_2_role' => ['label' => 'Tim 2 - Peran', 'type' => 'text', 'max' => 80],
            'team_3_photo' => ['label' => 'Tim 3 - Foto', 'type' => 'image', 'ratio' => '1/1', 'help' => 'Foto potret 800 x 1000 px, maks 2 MB.'],
            'team_3_name' => ['label' => 'Tim 3 - Nama', 'type' => 'text', 'max' => 80, 'help' => 'Kosong = tidak tampil.'],
            'team_3_role' => ['label' => 'Tim 3 - Peran', 'type' => 'text', 'max' => 80],
            'team_4_photo' => ['label' => 'Tim 4 - Foto', 'type' => 'image', 'ratio' => '1/1', 'help' => 'Foto potret 800 x 1000 px, maks 2 MB.'],
            'team_4_name' => ['label' => 'Tim 4 - Nama', 'type' => 'text', 'max' => 80, 'help' => 'Kosong = tidak tampil.'],
            'team_4_role' => ['label' => 'Tim 4 - Peran', 'type' => 'text', 'max' => 80],
            'team_5_photo' => ['label' => 'Tim 5 - Foto', 'type' => 'image', 'ratio' => '1/1', 'help' => 'Foto potret 800 x 1000 px, maks 2 MB.'],
            'team_5_name' => ['label' => 'Tim 5 - Nama', 'type' => 'text', 'max' => 80, 'help' => 'Kosong = tidak tampil.'],
            'team_5_role' => ['label' => 'Tim 5 - Peran', 'type' => 'text', 'max' => 80],
            'team_6_photo' => ['label' => 'Tim 6 - Foto', 'type' => 'image', 'ratio' => '1/1', 'help' => 'Foto potret 800 x 1000 px, maks 2 MB.'],
            'team_6_name' => ['label' => 'Tim 6 - Nama', 'type' => 'text', 'max' => 80, 'help' => 'Kosong = tidak tampil.'],
            'team_6_role' => ['label' => 'Tim 6 - Peran', 'type' => 'text', 'max' => 80],
            'about_vision' => ['label' => 'Visi', 'type' => 'textarea', 'max' => 500, 'help' => 'Kosong = bagian visi tidak tampil.'],
            'about_mission' => ['label' => 'Misi', 'type' => 'textarea', 'max' => 1500, 'help' => 'Satu baris = satu poin misi.'],
            'about_title'    => ['label' => 'Label Halaman', 'type' => 'text', 'default' => 'Tentang Kami', 'max' => 120, 'help' => 'Teks kecil di atas judul utama, juga dipakai sebagai judul tab browser.'],
            'about_headline' => ['label' => 'Judul Utama', 'type' => 'text', 'default' => 'Mitra peralatan kopi untuk usaha yang mengutamakan kualitas.', 'max' => 140],
            'about_lead'     => ['label' => 'Paragraf Pembuka', 'type' => 'textarea', 'rows' => 3, 'max' => 400,
                'default' => 'Kami menyediakan espresso machine, grinder, dan perlengkapan barista dengan garansi resmi, didukung layanan konsultasi, instalasi, dan purna jual bagi kedai kopi serta roastery di Indonesia.'],
            'about_body'     => ['label' => 'Profil Usaha', 'type' => 'textarea', 'max' => 5000, 'rows' => 10,
                'default' => "Peralatan adalah fondasi operasional sebuah kedai kopi. Karena itu, kami memandang penjualan mesin bukan sebagai transaksi sesaat, melainkan awal dari hubungan jangka panjang dengan pelaku usaha yang mengandalkan peralatannya setiap hari.\n\nSetiap rekomendasi kami susun berdasarkan kebutuhan nyata Anda: kapasitas produksi, konsep usaha, ketersediaan ruang, dan anggaran. Seluruh produk dipasok dari distributor resmi dan dilengkapi garansi, sehingga keaslian dan perlindungannya terjamin.\n\nKami menyadari bahwa kedai yang berhenti beroperasi berarti kehilangan pendapatan. Dukungan teknisi, ketersediaan suku cadang, serta pendampingan instalasi dan pelatihan barista kami siapkan agar peralatan Anda dapat bekerja optimal dalam jangka panjang.",
                'help' => 'Pisahkan paragraf dengan baris kosong. Tambahkan tahun berdiri, jumlah cabang, atau pencapaian hanya bila datanya benar.'],
            'about_photo'    => ['label' => 'Foto Profil Usaha', 'type' => 'image', 'ratio' => '4/3', 'help' => 'Disarankan landscape 1200 x 900 px (JPG/WEBP, ideal di bawah 300 KB). Mis. showroom, gudang, atau tim. Kosongkan bila belum ada: bagian ini tetap tampil rapi tanpa foto.'],
            'about_header_bg' => ['label' => 'Foto Utama Halaman Tentang', 'type' => 'image', 'ratio' => '8/5', 'help' => 'Tampil di sisi kanan bagian atas halaman Tentang. Disarankan 1600 x 1000 px (JPG/WEBP, ideal di bawah 350 KB). Kosongkan untuk memakai pola biji kopi.'],
        ],
        'Tampilan Produk' => [
            'footer_payments' => ['label' => 'Metode Pembayaran di Footer', 'type' => 'text', 'max' => 300, 'help' => 'Pisahkan dengan koma, contoh: BCA, Mandiri, QRIS. Isi hanya yang benar-benar diterima.'],
            'login_image' => ['label' => 'Foto Halaman Login', 'type' => 'image', 'ratio' => '1/1', 'help' => 'Panel kiri halaman masuk/daftar. Foto potret, maks 2 MB. Kosong = latar cokelat polos.'],
            'flash_sale_bg' => ['label' => 'Latar Flash Sale (tema)', 'type' => 'image', 'ratio' => '12/5', 'help' => 'Menutupi seluruh panel oranye. 1600 x 700 px, JPG/WEBP, maks 2 MB. Kosong = oranye bawaan.'],
            'ticker_text' => ['label' => 'Teks Berjalan', 'type' => 'textarea', 'max' => 500, 'help' => 'Satu baris = satu kalimat. Kosong = otomatis dari judul banner, gratis ongkir, dan tagline.'],
            'flash_sale_image' => ['label' => 'Gambar Flash Sale', 'type' => 'image', 'ratio' => '13/14', 'help' => 'Tampil di kiri panel flash sale (desktop). PNG transparan disarankan, 520 x 560 px, maks 2 MB. Kosong = gambar bawaan.'],
            'card_ratio' => ['label' => 'Rasio Foto Kartu Produk', 'type' => 'select', 'default' => 'portrait',
                'options' => ['portrait' => 'Potret 4:5 (disarankan, memanjang ke bawah)', 'square' => 'Persegi 1:1', 'landscape' => 'Lebar 4:3'],
                'help' => 'Berlaku untuk semua kartu produk di beranda, katalog, dan rekomendasi. Mesin dan grinder umumnya paling pas di Potret.'],
            'card_fit' => ['label' => 'Mode Foto Kartu Produk', 'type' => 'select', 'default' => 'contain',
                'options' => ['contain' => 'Utuh: seluruh produk terlihat (disarankan)', 'cover' => 'Penuh: mengisi kotak, tepi foto bisa terpotong'],
                'help' => 'Pilih Utuh kalau ukuran foto produk Anda beragam.'],
        ],
        'Beranda' => [
            'hero_text'        => ['label' => 'Teks Pengantar Hero', 'type' => 'textarea', 'rows' => 3, 'max' => 300, 'default' => 'Espresso machine, grinder, dan perlengkapan barista dengan garansi resmi serta layanan sparepart.', 'help' => 'Kalimat di bawah judul besar di beranda.'],
            'home_intro_title' => ['label' => 'Beranda: Judul Perkenalan', 'type' => 'text', 'max' => 140, 'default' => 'Mitra peralatan kopi untuk usaha yang mengutamakan kualitas.'],
            'home_intro_body'  => ['label' => 'Beranda: Teks Perkenalan', 'type' => 'textarea', 'rows' => 4, 'max' => 600, 'default' => 'Kami menyediakan espresso machine, grinder, dan perlengkapan barista dari distributor resmi, lengkap dengan konsultasi, instalasi, dan layanan purna jual bagi kedai kopi serta roastery di Indonesia.'],
        ],
        'Header Halaman' => [
            'header_bg_katalog' => ['label' => 'Header Kategori Produk', 'type' => 'image', 'ratio' => '3/1',
                'help' => 'Cadangan banner halaman kategori yang belum punya foto sendiri. Rasio 3:1 (mis. 1920 x 640 px, JPG/WEBP, maks 2 MB). Beranda produk tidak memakai foto ini: ia memakai slider dari menu Banner & Promo.'],
            'header_bg_kontak'  => ['label' => 'Header Kontak', 'type' => 'image', 'ratio' => '16/6',
                'help' => 'Disarankan 1920 x 640 px. Kosongkan untuk latar polos.'],
            'header_bg_faq'     => ['label' => 'Header FAQ', 'type' => 'image', 'ratio' => '16/6',
                'help' => 'Disarankan 1920 x 640 px. Kosongkan untuk latar polos.'],
            'header_bg_cabang'  => ['label' => 'Header Cabang', 'type' => 'image', 'ratio' => '16/6',
                'help' => 'Disarankan 1920 x 640 px. Kosongkan untuk latar polos.'],
        ],
        'SEO' => [
            'meta_title'       => ['label' => 'Meta Title', 'type' => 'text', 'max' => 70],
            'meta_description' => ['label' => 'Meta Description', 'type' => 'textarea', 'max' => 170, 'rows' => 2],
            'og_image'         => ['label' => 'Gambar pratinjau tautan', 'type' => 'image', 'ratio' => '1200/630',
                'help' => 'Tampil saat tautan situs dibagikan lewat WhatsApp, Facebook, dll. Disarankan 1200 x 630 px. Kosongkan untuk memakai logo.'],
        ],
    ],
];
