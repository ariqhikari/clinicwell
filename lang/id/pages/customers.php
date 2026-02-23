<?php

declare(strict_types=1);

return [

    'title' => 'Kelola pesanan & detail pelanggan',
    'content' => 'Di sinilah Anda dapat mengelola informasi pelanggan dan melihat riwayat pembelian mereka.',

    'overview' => 'Ikhtisar profil',
    'overview_description' => 'Gunakan alamat permanen di mana pelanggan dapat menerima surat.',
    'security_title' => 'Keamanan',
    'security_description' => 'Masukkan kata sandi acak yang akan digunakan pengguna ini untuk masuk ke akunnya.',
    'address_title' => 'Alamat',
    'address_description' => 'Alamat utama pelanggan ini. Alamat ini akan ditetapkan sebagai alamat pengiriman default.',
    'notification_title' => 'Pemberitahuan',
    'notification_description' => 'Beri tahu pelanggan Anda tentang akun mereka.',
    'marketing_email' => 'Pelanggan setuju untuk menerima email pemasaran.',
    'marketing_description' => 'Anda harus meminta izin kepada pelanggan Anda sebelum Anda berlangganan mereka ke email pemasaran Anda jika Anda mendapatkannya.',
    'send_credentials' => 'Kirim kredensial pelanggan.',
    'credential_description' => 'Sebuah email akan dikirim ke pelanggan ini dengan kredensial koneksi ini.',

    'period' => 'Pelanggan untuk :period',

    'modal' => [
        'title' => 'Arsipkan pelanggan ini',
        'description' => 'Apakah Anda yakin ingin menonaktifkan pelanggan ini? Semua datanya (pesanan & alamat) akan dihapus secara permanen dari toko Anda selamanya. Tindakan ini tidak bisa dibatalkan.',
        'success_message' => 'Anda telah berhasil mengarsipkan pelanggan ini, pelanggan ini tidak lagi tersedia di daftar pelanggan Anda.',
    ],

    'profile' => [
        'title' => 'Profil',
        'description' => 'Semua informasi publik pelanggan Anda dapat ditemukan di sini.',
        'account' => 'Akun',
        'account_description' => 'Kelola bagaimana informasi digunakan pada akun pelanggan.',
        'marketing' => 'Email Pemasaran',
        'two_factor' => 'Two-Factor Authentication',
    ],

    'addresses' => [
        'title' => 'Alamat',
        'shipping' => 'Alamat Pengiriman',
        'billing' => 'Alamat Pembayaran',
        'default' => 'Alamat Utama',
        'customer' => 'Alamat Pelanggan',
        'empty_text' => 'Pelanggan ini belum memiliki alamat pengiriman atau penagihan.',
    ],

    'orders' => [
        'placed' => 'Pesanan Ditempatkan',
        'total' => 'Total',
        'ship_to' => 'Dikirim ke',
        'order_number' => 'Memesan :number',
        'details' => 'Detail pesanan',
        'items' => 'Barang pesanan',
        'view' => 'Tampilan Pemesanan',
        'empty_text' => 'Tidak ada pesanan yang ditemukan...',
        'no_shipping' => 'Tidak ada metode pengiriman',
        'estimated' => 'Tanggal pengiriman',
    ],

];
