<?php

declare(strict_types=1);

return [

    'title' => 'Kelola Katalog',
    'content' => 'Lebih dekat dengan penjualan pertama Anda dengan menambahkan dan mengelola produk.',
    'about_pricing' => 'Tentang tampilan harga',
    'about_pricing_content' => 'Semua harga dalam sen secara default. Untuk menghemat 10€ (atau 10$) Anda harus memasukkan 1000 sen agar format mata uang benar. Atau Anda dapat menulis pengambil dan penyetel yang mengubah harga ini dan menampilkannya dengan benar',

    'cost_per_items_help_text' => 'Pelanggan tidak akan melihat ini.',
    'safety_security_help_text' => 'Stok pengaman adalah batas stok produk Anda yang memberi peringatan jika stok produk akan segera habis.',
    'quantity_inventory' => 'Persediaan Kuantitas',
    'manage_inventories' => 'Kelola Inventaris',
    'inventory_name' => 'Nama inventaris',
    'product_can_returned' => 'Produk ini dapat dikembalikan',
    'product_can_returned_help_text' => 'Pengguna mempunyai pilihan untuk mengembalikan produk ini jika terdapat masalah atau ketidakpuasan.',
    'product_shipped' => 'Produk ini akan dikirimkan',
    'product_shipped_help_text' => 'Yakinkan untuk mengisi informasi mengenai pengiriman produk.',
    'weight_dimension_help_text' => 'Digunakan untuk menghitung biaya pengiriman saat checkout dan memberi label harga selama pemrosesan pesanan.',
    'status' => 'Status produk',
    'featured' => 'Status unggulan produk',
    'visible_help_text' => 'Produk ini akan disembunyikan dari semua saluran penjualan.',
    'featured_help_text' => 'Produk ini akan ditampilkan sebagai unggulan dari semua saluran penjualan.',
    'availability_description' => 'Tentukan tanggal publikasi agar produk Anda dijadwalkan di toko Anda.',
    'product_associations' => 'Asosiasi produk',
    'product_categories' => 'Kategori Produk',
    'no_category' => 'Tidak Ada Kategori',
    'no_category_text' => 'Mulailah dengan membuat kategori baru.',
    'new_category' => 'Kategori baru',
    'related_products' => 'Produk-produk terkait',
    'quantity_available' => 'Kuantitas Tersedia',
    'current_qty_inventory' => 'Kuantitas saat ini pada inventaris ini',

    'modals' => [
        'title' => 'Hapus :item ini',
        'message' => 'Apakah Anda yakin ingin menghapus produk ini? Semua informasi yang terkait dengan produk ini akan dihapus.',

        'variants' => [
            'title' => 'Manajemen stok untuk varian ini',
            'select' => 'Pilih inventaris',
        ],
    ],

    'variants' => [
        'title' => 'Variasi produk',
        'description' => 'Semua variasi produk Anda. Variasinya bisa mempunyai stok dan harga masing-masing.',
        'add' => 'Tambahkan varian',
        'variant_title' => 'Varian ~ :name',
        'empty' => 'Tidak ada varian yang ditemukan',
        'search_label' => 'Varian pencarian',
        'search_placeholder' => 'Cari varian produk',
        'variant_information' => 'Informasi varian',

        'actions' => [
            'update' => 'Perbarui varian',
            'update_stock' => 'Perbarui stok',
            'manage_inventory' => 'Kelola Inventaris',
        ],

        'modal' => [
            'title' => 'Tentang variasi',
            'description' => 'Nama varian dan harga. Jika harga kosong maka akan diterapkan harga produk.',
        ],
    ],

    'reviews' => [
        'title' => 'Ulasan pelanggan',
        'description' => 'Di sinilah Anda akan melihat ulasan pelanggan Anda dan peringkat yang diberikan pada produk Anda.',
        'view' => 'Ulasan untuk :product',
        'published' => 'Diterbitkan',
        'approved' => 'Tinjauan yang Disetujui',
        'approved_status' => 'Status disetujui',
        'approved_message' => 'Tinjau status disetujui diperbarui!',

        'subtitle' => 'Ulasan untuk produk ini.',
        'reviewer' => 'pengulas',
        'review' => 'Ulasan',
        'review_content' => 'Isi',
        'status' => 'Status',
        'rating' => 'Rating',

        'modal' => [
            'title' => 'Hapus Ulasan',
            'description' => 'Apakah Anda yakin ingin menghapus ulasan ini? Ulasan ini tidak dapat dipulihkan lagi.',
            'success_message' => 'Ulasan berhasil dihapus!',
        ],
    ],

    'attributes' => [
        'title' => 'Atribut Produk',
        'description' => 'Semua atribut yang terkait dengan produk ini.',
        'add' => 'Tambahkan atribut',
        'empty_values' => 'Tidak ada atribut',

        'session' => [
            'delete' => 'Atribut dihapus',
            'delete_message' => 'Anda telah berhasil menghapus atribut ini pada produk!',
            'delete_value' => 'Nilai atribut dihapus',
            'delete_value_message' => 'Anda telah berhasil menghapus nilai atribut ini!',
            'added' => 'Atribut Ditambahkan',
            'added_message' => 'Anda telah berhasil menambahkan atribut ke produk ini!',
        ],

        'modals' => [
            'title' => 'Tambahkan atribut baru dengan nilai',
            'input_placeholder' => 'Pilih atribut yang akan ditambahkan',
        ],
    ],

    'inventory' => [
        'title' => 'Atribut inventaris',
        'description' => 'Bidang yang terkait dengan manajemen stok di toko Anda.',
        'stock_title' => 'Manajemen stok',
        'stock_description' => 'Manajemen stok di berbagai inventaris Anda.',
        'empty' => 'Tidak ada penyesuaian yang dilakukan pada inventaris.',
        'movement' => 'Gerakan Kuantitas',
        'initial' => 'Persediaan awal',
    ],

    'seo' => [
        'title' => 'Optimisasi Mesin Pencarian',
        'description' => 'Tingkatkan peringkat Anda dan bagaimana halaman produk Anda akan muncul di hasil mesin pencari.',
        'sub_description' => 'Ini adalah pratinjau hasil mesin pencari Anda, mainkan saja!',
    ],

    'shipping' => [
        'description' => 'Informasi produk tentang produk yang dikembalikan atau tentukan apakah produk dapat dikirim ke pelanggan.',
        'package_dimension' => 'Dimensi paket',
        'package_dimension_description' => 'Membebankan biaya pengiriman tambahan berdasarkan dimensi paket yang tercakup di sini.',
    ],

    'related' => [
        'title' => 'produk sejenis',
        'description' => 'Semua produk yang dapat diidentifikasi serupa atau melengkapi produk Anda.',
        'empty' => 'Tidak ada produk serupa yang ditemukan',
        'add_content' => 'Mulailah dengan menambahkan produk terkait ke produk Anda.',

        'modal' => [
            'title' => 'Tambahkan Produk Serupa ke produk ini',
            'search' => 'Cari produk',
            'search_placeholder' => 'Cari produk berdasarkan nama',
            'action' => 'Tambahkan Produk Pilihan',
            'success_message' => 'Produk yang dipilih ditambahkan',
            'no_results' => 'Tidak ada produk yang ditemukan',
        ],
    ],

    'notifications' => [
        'create' => 'Produk berhasil ditambahkan!',
        'update' => 'Produk berhasil diperbarui!',
        'stock_update' => 'Stok Produk berhasil diperbarui!',
        'seo_update' => 'SEO Produk berhasil diperbarui!',
        'shipping_update' => 'Pengiriman produk berhasil diperbarui!',
        'variation_create' => 'Variasi produk berhasil ditambahkan!',
        'variation_delete' => 'Varian berhasil diperbarui!',
        'variation_update' => 'Varian berhasil diperbarui!',
        'related_added' => 'Produk telah berhasil ditambahkan ke produk terkait!',
        'remove_related' => 'Produk telah berhasil dihapus dari produk terkait!',
    ],

];
