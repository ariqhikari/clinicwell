<?php

declare(strict_types=1);

return [

    'title' => 'Atur produk Anda ke dalam berbagai koleksi',
    'content' => 'Buat dan kelola semua koleksi Anda untuk membantu pelanggan menemukan grup atau jenis produk dengan mudah.',
    'automatic' => 'Otomatis',
    'automatic_description' => 'Produk yang sesuai dengan ketentuan yang Anda tetapkan akan otomatis ditambahkan ke koleksi.',
    'manual' => 'Manual',
    'manual_description' => 'Tambahkan produk ke koleksi ini satu per satu.',
    'filter_type' => 'Jenis Koleksi',
    'product_conditions' => 'Kondisi Produk',

    'conditions' => [
        'title' => 'Kondisi',
        'products_match' => 'Produk harus sesuai:',
        'all' => 'Semua kondisi',
        'any' => 'Kondisi apapun',
        'rules' => 'Aturan',
        'choose_rule' => 'Pilih aturan',
        'select_operator' => 'Pilih Operator',
        'add' => 'Tambahkan kondisi',
        'add_another' => 'Tambahkan kondisi lain',
        'update' => 'Perbarui kondisi',
    ],

    'availability_description' => 'Tentukan tanggal publikasi agar koleksi Anda dijadwalkan di toko Anda.',

    'order' => [
        'alpha_asc' => 'Menurut Abjad, A-Z',
        'alpha_desc' => 'Menurut Abjad, Z-A',
        'price_asc' => 'Harga, Rendah ke Tinggi',
        'price_desc' => 'Harga, Tinggi ke Rendah',
        'created_asc' => 'Terbaru',
        'created_desc' => 'Terlama',
    ],

    'rules' => [
        'product_title' => 'Judul produk',
        'product_brand' => 'Merek produk',
        'product_category' => 'Kategori Produk',
        'product_price' => 'Harga produk',
        'compare_at_price' => 'Bandingkan harga',
        'inventory_stock' => 'Stok persediaan',
    ],

    'operator' => [
        'equals_to' => 'Sama dengan',
        'not_equals_to' => 'Tidak sama dengan',
        'less_than' => 'Kurang dari',
        'greater_than' => 'Lebih besar dari',
        'starts_with' => 'Dimulai dengan',
        'ends_with' => 'Berakhir dengan',
        'contains' => 'Mengandung',
        'not_contains' => 'Tidak berisi',
    ],

    'empty_collections' => 'Tidak ada produk dalam koleksi ini. Tambahkan atau ubah ketentuan untuk menambahkan produk secara dinamis.',

    'modal' => [
        'title' => 'Tambahkan Produk ke koleksi',
        'search' => 'Cari produk',
        'search_placeholder' => 'Cari produk berdasarkan nama',
        'action' => 'Tambahkan Produk Pilihan',
        'stock' => ':stock tersedia',
        'success_message' => 'Produk yang dipilih ditambahkan',
    ],
];
