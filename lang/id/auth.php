<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are used during authentication for various
    | messages that we need to display to the user. You are free to modify
    | these language lines according to your application's requirements.
    |
    */

    'failed' => 'Email atau password anda salah.',
    'password' => 'Kata sandi yang diberikan salah.',
    'throttle' => 'Terlalu banyak upaya login. Silakan coba lagi dalam :seconds detik.',
    '2fa' => [
        'title'    => 'Otentikasi Dua Faktor',
        'required' => 'Otentikasi Dua Faktor diperlukan.',
        'back'     => 'Kembali',
        'continue' => 'Untuk melanjutkan, buka aplikasi Authenticator Anda dan berikan kode 2FA Anda.',
        'enable'   => 'Anda perlu mengaktifkan Otentikasi Dua Faktor.',

        'fail_confirm' => 'Kode untuk mengaktifkan Otentikasi Dua Faktor tidak valid.',
        'enabled'      => 'Otentikasi Dua Faktor telah diaktifkan untuk akun Anda.',
        'disabled'     => 'Otentikasi Dua Faktor telah dinonaktifkan untuk akun Anda.',

        'safe_device' => 'Kami tidak akan meminta kode Otentikasi Dua Faktor di perangkat ini untuk beberapa waktu.',

        'confirm'   => 'Konfirmasikan kode.',
        'switch_on' => 'Buka untuk mengaktifkan Otentikasi Dua Faktor.',

        'recovery_code' => [
            'used'      => 'Anda telah menggunakan Kode Pemulihan. Ingatlah untuk membuat ulang mereka jika Anda telah menggunakan hampir semuanya.',
            'depleted'  => 'Anda telah menggunakan semua Kode Pemulihan Anda. Silakan gunakan metode autentikasi alternatif untuk melanjutkan.',
            'generated' => 'Anda telah membuat satu set Kode Pemulihan baru. Kumpulan kode sebelumnya telah dibatalkan.',
        ],
    ]

];
