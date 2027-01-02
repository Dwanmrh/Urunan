<?php

namespace App\Actions\Urunan;

class KenaliBot
{
    /**
     * Potongan nama yang umum dipakai bot, perayap, pemindai, dan pengambil pratinjau link.
     */
    private const string POLA = '/bot\b|bot[\/;_-]|crawl|spider|slurp|scan|preview|facebookexternalhit|facebookcatalog|meta-external|whatsapp\/|headless|lighthouse|pingdom|uptime|monitor|curl|wget|python|httpx|axios|okhttp|go-http|java\/|libwww|guzzle|node-fetch|postman|censys|zgrab|masscan|nmap|feed/i';

    /**
     * Apakah nama peramban ini milik mesin, bukan orang?
     */
    public static function cek(?string $peramban): bool
    {
        return blank($peramban) || preg_match(self::POLA, $peramban) === 1;
    }
}
