<?php

/*
|--------------------------------------------------------------------------
| Konfigurasi tampilan & identitas CafeVenue
|--------------------------------------------------------------------------
| Ubah teks di bawah ini tanpa menyentuh file Blade.
| 'spotlight' adalah teks kartu mengambang di hero landing page
| (pengganti tulisan "Ramadan Fest" yang bersifat musiman).
*/

return [
    'tagline' => 'Platform booking venue cafe untuk bazar & event',

    'spotlight' => [
        'title' => 'Bazar Kampus Kreatif',
        'subtitle' => 'Booking terkonfirmasi ✓',
    ],

    'contact_email' => env('CAFEVENUE_CONTACT_EMAIL', 'halo@cafevenue.id'),
];
