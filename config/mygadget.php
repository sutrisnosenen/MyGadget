<?php

/*
|--------------------------------------------------------------------------
| Identitas MyGadget
|--------------------------------------------------------------------------
|
| Semua nilai di bawah ini diambil dari file .env sehingga mudah diganti
| oleh pemilik aplikasi tanpa mengubah kode program.
|
*/

return [
    'name' => env('MYGADGET_NAME', 'MyGadget'),
    'tagline' => env('MYGADGET_TAGLINE', 'Sales Gadget Ramah dan Tepercaya'),

    // Nomor WhatsApp sales. Format yang disarankan: 628xxxxxxxxxx (tanpa +).
    'whatsapp' => env('MYGADGET_WHATSAPP', '6285185621387'),
    'email' => env('MYGADGET_EMAIL', 'halo@mygadget.test'),
    'instagram' => env('MYGADGET_INSTAGRAM', 'mygadget.id'),

    'store_name' => env('MYGADGET_STORE', 'MyGadget Official Store'),
    'store_city' => env('MYGADGET_STORE_CITY', 'Jakarta Selatan'),
    'operating_hours' => env('MYGADGET_HOURS', 'Senin - Sabtu, 09.00 - 20.00 WIB'),
];
