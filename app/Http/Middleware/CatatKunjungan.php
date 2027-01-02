<?php

namespace App\Http\Middleware;

use App\Actions\Urunan\KenaliBot;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class CatatKunjungan
{
    /**
     * Catat satu kunjungan per peramban per hari.
     *
     * Yang disimpan hanya sidik acak dari ID session, bukan alamat IP atau data pribadi.
     * Sidiknya ikut terbawa saat login, jadi orang yang mampir lalu masuk tetap dihitung sekali.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $this->perluDicatat($request, $response)) {
            return $response;
        }

        $session = $request->session();
        $tanggal = now()->toDateString();
        $idUser = $request->user()?->id;
        $tanda = $tanggal.'|'.($idUser ?? 'tamu');

        if ($session->get('kunjungan_tercatat') === $tanda) {
            return $response;
        }

        $sidik = $session->get('kunjungan_sidik')
            ?? hash_hmac('sha256', $session->getId(), (string) config('app.key'));

        DB::table('kunjungan')->insertOrIgnore([
            'tanggal' => $tanggal,
            'pengunjung' => $sidik,
            'user_id' => $idUser,
            'created_at' => now(),
        ]);

        if ($idUser !== null) {
            DB::table('kunjungan')
                ->where('tanggal', $tanggal)
                ->where('pengunjung', $sidik)
                ->whereNull('user_id')
                ->update(['user_id' => $idUser]);
        }

        $session->put(['kunjungan_tercatat' => $tanda, 'kunjungan_sidik' => $sidik]);

        return $response;
    }

    /**
     * Hanya halaman yang benar-benar dibuka orang lewat peramban.
     *
     * Peramban modern selalu mengirim Sec-Fetch-Mode di HTTPS, sedangkan pemindai
     * yang menyamar sebagai peramban umumnya tidak.
     */
    private function perluDicatat(Request $request, Response $response): bool
    {
        return $request->isMethod('GET')
            && $request->hasSession()
            && $response->isSuccessful()
            && ! $request->hasHeader('X-Livewire')
            && ! $request->expectsJson()
            && ! str_contains((string) $request->header('Sec-Purpose'), 'prefetch')
            && $request->hasHeader('Sec-Fetch-Mode')
            && ! KenaliBot::cek($request->userAgent());
    }
}
