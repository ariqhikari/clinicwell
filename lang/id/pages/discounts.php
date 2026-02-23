<?php

declare(strict_types=1);

return [

    'title' => 'Kelola diskon dan promosi',
    'description' => 'Buat & Kelola kode diskon dan promosi yang berlaku saat checkout atau pesanan pelanggan.',

    'actions' => [
        'create' => 'Buat kode',
        'update' => 'Perbarui kode :code',
    ],

    'empty_message' => 'Tidak ada diskon yang ditemukan...',
    'search' => 'Cari kode diskon',
    'name_helptext' => 'Pelanggan akan memasukkan kode diskon ini saat checkout.',
    'percentage' => 'Persentase',
    'fixed_amount' => 'Jumlah tetap',
    'applies_to' => 'Berlaku untuk',
    'entire_order' => 'Seluruh pesanan',
    'specific_products' => 'Produk tertentu',
    'select_products' => 'Pilih produk',
    'min_requirement' => 'Persyaratan minimal',
    'none' => 'Tidak ada',
    'min_amount' => 'Jumlah pembelian minimum (:currency)',
    'min_value' => 'Nilai Minimal yang Diperlukan',
    'applies_only_selected' => 'Hanya berlaku untuk produk tertentu.',
    'min_quantity' => 'Jumlah minimum item',
    'customer_eligibility' => 'Kelayakan pelanggan',
    'everyone' => 'Setiap orang',
    'specific_customers' => 'Pelanggan tertentu',
    'select_customers' => 'Pilih pelanggan',
    'usage_limits' => 'Batasan penggunaan',
    'usage_label' => 'Batasi berapa kali diskon ini dapat digunakan secara total',
    'usage_value' => 'Nilai batas penggunaan',
    'limit_one_per_user' => 'Batasi hingga satu penggunaan per pelanggan',
    'active_dates' => 'Tanggal aktif',
    'start_date' => 'Tanggal Mulai',
    'choose_start_date' => 'Pilih periode tanggal mulai',
    'end_date' => 'Tanggal Berakhir',
    'choose_end_date' => 'Pilih tanggal akhir',
    'empty_code' => 'Belum ada informasi yang dimasukkan.',
    'count_items' => ':count item',
    'min_purchase' => 'Minimal pembelian sebesar',

    'modals' => [
        'stock_available' => ':stock tersedia',
        'add_products' => 'Tambahkan Produk',
        'add_selected_products' => 'Tambahkan Produk Pilihan',
        'search_product' => 'Cari produk berdasarkan nama',

        'add_customers' => 'Tambahkan Pelanggan',
        'search_customer' => 'Cari pelanggan berdasarkan nama',
        'add_selected_customers' => 'Tambahkan Pelanggan Terpilih',

        'remove' => [
            'title' => 'Hapus kode ini',
            'description' => 'Apakah Anda yakin ingin menghapus kode ini? Semua data ini akan dihapus. Tindakan ini tidak bisa dibatalkan.',
            'success_message' => 'Hapus kode diskon berhasil!',
        ],
    ],

    'active_today' => 'Aktif hari ini',
    'active_from_today' => 'Aktif mulai hari ini',
    'active_from' => 'Aktif dari :date',
    'active_date' => 'Aktif :date',
    'active_from_to' => 'Aktif dari :start sampai :end',
    'one_per_customer' => 'satu per pelanggan',

    'add_message' => 'Kode diskon :code berhasil dibuat!',
    'update_message' => 'Kode diskon :code berhasil diperbarui!',

];
