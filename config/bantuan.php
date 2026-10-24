<?php

/*
|--------------------------------------------------------------------------
| Konfigurasi Pusat Bantuan
|--------------------------------------------------------------------------
|
| Kontak yang ditampilkan kepada peminjam.
| Nilai kontak diatur melalui file .env.
|
*/

return [
    'whatsapp' => env('BANTUAN_WHATSAPP', ''),
    'email' => env('BANTUAN_EMAIL', ''),
    'jam' => env(
        'BANTUAN_JAM',
        'Senin - Jumat, 08.00 - 16.00'
    ),
];