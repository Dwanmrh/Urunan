<?php

namespace App\Console\Commands;

use App\Actions\Telegram\KirimPesanTelegram;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;

#[Signature('telegram:webhook {--hapus : Hapus webhook supaya bot bisa didengarkan lagi lewat telegram:dengarkan}')]
#[Description('Daftarkan alamat webhook bot Telegram, dijalankan sekali di server')]
class AturWebhookTelegram extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        if (! KirimPesanTelegram::aktif()) {
            $this->error('Isi TELEGRAM_BOT_TOKEN dan TELEGRAM_BOT_USERNAME di .env dulu.');

            return self::FAILURE;
        }

        if ($this->option('hapus')) {
            return $this->kirim('deleteWebhook', [], 'Webhook dihapus.');
        }

        $rahasia = (string) config('services.telegram.webhook_secret');

        if (! preg_match('/^[A-Za-z0-9_-]{16,256}$/', $rahasia)) {
            $this->error('Isi TELEGRAM_WEBHOOK_SECRET di .env: 16 sampai 256 karakter, hanya huruf, angka, _ dan -.');

            return self::FAILURE;
        }

        $alamat = route('telegram.webhook');

        if (! str_starts_with($alamat, 'https://')) {
            $this->error("Webhook butuh alamat https, sekarang {$alamat}. Cek APP_URL di .env.");

            return self::FAILURE;
        }

        return $this->kirim('setWebhook', [
            'url' => $alamat,
            'secret_token' => $rahasia,
            'allowed_updates' => ['message'],
            'drop_pending_updates' => true,
        ], "Webhook terpasang di {$alamat}.");
    }

    /**
     * Panggil satu method Bot API lalu tampilkan hasilnya.
     *
     * @param  array<string, mixed>  $data
     */
    private function kirim(string $method, array $data, string $pesanBerhasil): int
    {
        try {
            $respons = KirimPesanTelegram::http()->timeout(15)->post(KirimPesanTelegram::url($method), $data);
        } catch (ConnectionException $e) {
            $this->error('Tidak bisa menghubungi Telegram: '.KirimPesanTelegram::samarkan($e->getMessage()));

            return self::FAILURE;
        }

        return $this->hasil($respons, $pesanBerhasil);
    }

    private function hasil(Response $respons, string $pesanBerhasil): int
    {
        if ($respons->successful() && $respons->json('ok') === true) {
            $this->info($pesanBerhasil);

            return self::SUCCESS;
        }

        $this->error('Telegram menolak (status '.$respons->status().'): '.$respons->json('description', '-'));

        return self::FAILURE;
    }
}
