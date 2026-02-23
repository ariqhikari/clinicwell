<?php

declare(strict_types=1);

return [

    'login' => [
        'title' => 'Selamat Datang kembali !',
        'or' => 'Atau',
        'return_landing' => 'Kembali ke halaman arahan',
        'forgot_password' => 'Lupa kata sandi Anda?',
        'action' => 'Gabung',
    ],

    'reset' => [
        'title' => 'Setel ulang kata sandi',
        'message' => 'Masukkan email Anda dan kata sandi baru yang ingin Anda gunakan untuk mengakses akun Anda.',
        'action' => 'Perbarui kata sandi',
    ],

    'email' => [
        'title' => 'Mereset password Anda',
        'message' => 'Masukkan alamat email yang Anda gunakan saat membuat akun dan kami akan mengirimkan instruksi untuk mengatur ulang kata sandi Anda.',
        'action' => 'Kirim email pengaturan ulang kata sandi',
        'return_to_login' => 'Kembali ke halaman login',
        'mail' => [
            'content' => 'Anda menerima email ini karena kami menerima permintaan pengaturan ulang kata sandi untuk akun Anda.',
            'action' => 'Setel ulang kata sandi',
            'message' => 'Jika Anda tidak meminta pengaturan ulang kata sandi, tidak ada tindakan lebih lanjut yang diperlukan.',
        ],
    ],

    'two_factor' => [
        'title' => 'Masuk dengan Two-Factor',
        'subtitle' => 'Otentikasi Akun Anda',
        'authentication_code' => 'Harap konfirmasi akses ke akun Anda dengan memasukkan kode otentikasi yang disediakan oleh aplikasi pengautentikasi Anda.',
        'recovery_code' => 'Harap konfirmasikan akses ke akun Anda dengan memasukkan salah satu kode pemulihan darurat Anda.',
        'remember' => 'Tidak dapat mengingat kode ini?',
        'use_recovery_code' => 'Gunakan kode pemulihan',
        'use_authentication_code' => 'Gunakan kode otentikasi',
        'action' => 'Masuk',
    ],

    'account' => [
        'meta_title' => 'Akun Profil',
        'title' => 'Profil saya',

        'device_title' => 'Perangkat',
        'device_description' => 'Anda saat ini masuk ke perangkat ini. Jika Anda tidak mengenali perangkat, keluarlah untuk menjaga keamanan akun Anda.',
        'empty_device' => 'Jika perlu, Anda dapat keluar dari semua sesi browser lainnya di seluruh perangkat Anda.',
        'current_device' => 'Alat ini',
        'device_last_activity' => 'Terakhir aktif',
        'device_location' => 'Tidak dapat memulihkan lokasi ini.',
        'device_enabled_feature' => 'Driver sesi database diperlukan untuk mengaktifkan fitur ini.',

        'password_title' => 'Perbarui Kata Sandi',
        'password_description' => 'Pastikan akun Anda menggunakan kata sandi yang panjang dan acak agar tetap aman.',
        'password_helper_validation' => 'Kata sandi Anda harus lebih dari 8 karakter dan harus berisi minimal 1 huruf besar, 1 huruf kecil, dan 1 digit.',

        'two_factor_title' => 'Two Factor Authentication',
        'two_factor_description' => 'Setelah memasukkan kata sandi Anda, verifikasi identitas Anda dengan metode otentikasi kedua.',
        'two_factor_enabled' => 'Anda telah mengaktifkan two factor authentication.',
        'two_factor_disabled' => 'Anda belum mengaktifkan two factor authentication.',
        'two_factor_install_message' => 'Untuk memanfaatkan two factor authentication, Anda harus menginstal aplikasi Google Authenticator di ponsel cerdas Anda.',
        'two_factor_secure' => 'Dengan two factor authentication, hanya Anda yang dapat mengakses akun Anda — meskipun orang lain mengetahui kata sandi Anda.',
        'two_factor_activation_message' => 'Jika autentikasi dua faktor diaktifkan, Anda akan dimintai token acak yang aman selama autentikasi. Anda dapat mengambil token ini dari aplikasi Google Authenticator ponsel Anda.',
        'two_factor_is_enabled' => 'Otentikasi dua faktor sekarang diaktifkan. Pindai kode QR berikut menggunakan aplikasi pengautentikasi ponsel Anda.',
        'two_factor_store_recovery_codes' => 'Simpan kode pemulihan ini di pengelola kata sandi yang aman. Mereka dapat digunakan untuk memulihkan akses ke akun Anda jika perangkat otentikasi dua faktor Anda hilang.',

        'profile_title' => 'Informasi Profil',
        'profile_description' => 'Perbarui informasi profil dan alamat email akun Anda.',
    ],
];
