<?php

declare(strict_types=1);

return [
    'permissions' => [
        'new' => 'Izin baru',
        'new_description' => 'Tambahkan izin baru dan langsung tetapkan peran ini',
        'labels' => [
            'name' => 'Nama izin (dalam huruf kecil)',
        ],
    ],

    'roles' => [
        'new' => 'Tambahkan peran baru',
        'new_description' => 'Tambahkan peran baru dan tetapkan izin untuk administrator.',
        'labels' => [
            'name' => 'Nama (dalam huruf kecil)',
        ],
        'confirm_delete_msg' => 'Apakah Anda yakin ingin menghapus peran ini? Semua pengguna yang memiliki peran ini tidak lagi dapat mengakses tindakan yang diberikan oleh peran ini',
    ],

    'attributes' => [
        'new_value' => 'Tambahkan nilai baru untuk :attribute',
        'key_description' => 'Kuncinya akan digunakan untuk nilai dalam penyimpanan formulir (opsi, radio, dll.). Harus dalam format slug',
        'update_value' => 'Perbarui nilai untuk :name',
    ],

    'inventories' => [
        'confirm_delete_msg' => 'Apakah Anda yakin ingin menghapus inventaris ini? Semua data ini akan dihapus. Tindakan ini tidak bisa dibatalkan',
    ],

    'mailable' => [
        'delete_title' => 'Hapus :class Mailable',
        'confirm_delete_msg' => 'Apakah Anda yakin ingin menghapus kelas Mailable ini? Jika kelas ini digunakan dalam proyek Anda, tindakan ini akan membuat bug di situs Anda',
        'delete_template' => 'Hapus :template Templat',
        'confirm_delete_template' => 'Apakah Anda yakin ingin menghapus Templat ini?',
    ],

    'payment_method' => [
        'update_title' => 'Perbarui metode pembayaran',
    ],
];
