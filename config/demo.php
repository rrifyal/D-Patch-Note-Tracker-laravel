<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Akun Demo
    |--------------------------------------------------------------------------
    |
    | Khusus demo/UAS. Bila `enabled` bernilai true dan email + password diisi,
    | halaman login menampilkan kotak "Akun demo" berisi kredensial dari .env
    | beserta tombol "Isi Akun Demo". Kredensial tidak pernah ditulis di kode.
    |
    */

    'enabled' => filter_var(env('APP_SHOW_DEMO', false), FILTER_VALIDATE_BOOLEAN),

    'email' => (string) env('DEMO_EMAIL', ''),

    'password' => (string) env('DEMO_PASSWORD', ''),

];
