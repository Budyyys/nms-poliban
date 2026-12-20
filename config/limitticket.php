<?php

// Taruh file ini di: config/nms.php
// Lalu jalankan `php artisan config:cache` setelah deploy kalau config di-cache di production.

return [

    /*
    |--------------------------------------------------------------------------
    | Kuota Kerja Harian per Teknisi
    |--------------------------------------------------------------------------
    |
    | Jumlah maksimal tiket yang boleh di-assign ke satu teknisi PADA HARI
    | YANG SAMA (dihitung dari kolom ticket_assignments.assigned_at).
    | Berlaku sama untuk semua teknisi.
    |
    | Bisa dioverride lewat .env tanpa ubah kode:
    |   NMS_DAILY_TICKET_QUOTA=3
    |
    */

    'daily_ticket_quota' => env('NMS_DAILY_TICKET_QUOTA', 3),

];