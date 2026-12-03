<?php

namespace App\Http\Controllers;

use App\Actions\Telegram\KirimPesanTelegram;
use App\Actions\Telegram\TanganiUpdateTelegram;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use RuntimeException;
use Throwable;

class TelegramWebhookController extends Controller
{
    /**
     * Terima update dari Telegram lewat webhook (dipakai di server).
     *
     * Telegram menyertakan kode rahasia yang didaftarkan lewat telegram:webhook, jadi
     * permintaan dari pihak lain ditolak. Kesalahan saat memproses dicatat tanpa token,
     * tapi tetap dijawab sukses supaya Telegram tidak mengirim ulang update yang sama.
     */
    public function __invoke(Request $request): Response
    {
        $rahasia = (string) config('services.telegram.webhook_secret');

        abort_unless(KirimPesanTelegram::aktif() && $rahasia !== '', 404);
        abort_unless(hash_equals($rahasia, (string) $request->header('X-Telegram-Bot-Api-Secret-Token')), 403);

        try {
            TanganiUpdateTelegram::tangani($request->all());
        } catch (Throwable $e) {
            report(new RuntimeException('Gagal memproses update Telegram: '.KirimPesanTelegram::samarkan($e->getMessage())));
        }

        return response()->noContent();
    }
}
