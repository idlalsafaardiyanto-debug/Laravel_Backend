<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Defaults
    |--------------------------------------------------------------------------
    |
    | Opsi ini mengontrol "guard" autentikasi default dan opsi reset kata
    | sandi untuk aplikasi Anda. 'web' adalah default yang disarankan agar
    | Auth::attempt() (verifikasi kredensial) tetap berfungsi.
    |
    */

    'defaults' => [
        // TETAPKAN 'web' sebagai default untuk memastikan Auth::attempt() berfungsi
        'guard' => 'web', 
        'passwords' => 'users',
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Guards
    |--------------------------------------------------------------------------
    |
    | Mendefinisikan setiap guard autentikasi untuk aplikasi Anda.
    |
    */

    'guards' => [
        // 1. Guard 'web': Menggunakan session driver (untuk Auth::attempt)
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
        
        // 2. Guard 'api': Menggunakan passport driver (untuk autentikasi token API)
        'api' => [
            'driver' => 'passport', // Atau 'sanctum' jika Anda menggunakannya
            'provider' => 'users',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Providers
    |--------------------------------------------------------------------------
    |
    | Mendefinisikan bagaimana pengguna diambil dari database.
    |
    */

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Resetting Passwords
    |--------------------------------------------------------------------------
    |
    | Konfigurasi untuk fitur reset kata sandi.
    |
    */

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Password Confirmation Timeout
    |--------------------------------------------------------------------------
    |
    | Batas waktu konfirmasi kata sandi.
    |
    */

    'password_timeout' => 10800,

];