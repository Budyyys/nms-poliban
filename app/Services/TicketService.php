<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TicketService
{
    /**
     * Kirim pesan teks ke grup Telegram yang sudah dikonfigurasi.
     *
     * @param  string  $message  Isi pesan, mendukung format HTML dasar Telegram
     *                           (<b>bold</b>, <i>italic</i>, <code>code</code>).
     * @return bool  true kalau berhasil terkirim, false kalau gagal.
     */
    public static function send(string $message): bool
    {
        $token  = config('services.telegram.bot_token');
        $chatId = config('services.telegram.chat_id');

        if (!$token || !$chatId) {
            Log::warning('Ticket service: bot_token atau chat_id belum dikonfigurasi di .env');
            return false;
        }

        try {
            $response = Http::post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id'    => $chatId,
                'text'       => $message,
                'parse_mode' => 'HTML',
            ]);

            if (!$response->successful()) {
                Log::error('Ticket service gagal mengirim pesan', [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);
                return false;
            }

            return true;
        } catch (\Throwable $e) {
            // Sengaja di-catch agar kegagalan kirim Telegram TIDAK menggagalkan
            // proses utama (assign tiket tetap sukses walau notifikasi gagal terkirim).
            Log::error('Ticket service exception: ' . $e->getMessage());
            return false;
        }
    }
}