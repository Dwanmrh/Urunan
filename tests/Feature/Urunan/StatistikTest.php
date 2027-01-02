<?php

use App\Models\Grup;
use App\Models\Tagihan;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

const PERAMBAN = 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.0 Mobile/15E148 Safari/604.1';

beforeEach(function () {
    config(['urunan.admin_emails' => ['admin@urunan.test']]);

    $this->withHeaders(['User-Agent' => PERAMBAN, 'Sec-Fetch-Mode' => 'navigate']);
});

test('kunjungan dicatat sekali per pengunjung per hari', function () {
    $this->get(route('home'))->assertOk();
    $this->get(route('home'))->assertOk();
    $this->get(route('login'))->assertOk();

    expect(DB::table('kunjungan')->count())->toBe(1);
    expect(DB::table('kunjungan')->first()->user_id)->toBeNull();
});

test('kunjungan pengguna yang login dicatat dengan id-nya', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('dashboard'))->assertOk();

    expect(DB::table('kunjungan')->where('user_id', $user->id)->count())->toBe(1);
});

test('orang yang mampir lalu login tetap dihitung satu kunjungan', function () {
    $user = User::factory()->create();

    $this->get(route('home'))->assertOk();
    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])->assertRedirect();
    $this->get(route('dashboard'))->assertOk();

    expect(DB::table('kunjungan')->count())->toBe(1)
        ->and(DB::table('kunjungan')->value('user_id'))->toBe($user->id);
});

test('orang yang datang lagi besok dihitung sebagai kunjungan baru', function () {
    $this->get(route('home'))->assertOk();
    $this->travel(1)->days();
    $this->get(route('home'))->assertOk();

    expect(DB::table('kunjungan')->count())->toBe(2);
});

test('bot dan pengambil pratinjau link tidak dihitung', function (string $peramban) {
    $this->withHeaders(['User-Agent' => $peramban])->get(route('home'))->assertOk();

    expect(DB::table('kunjungan')->count())->toBe(0);
})->with([
    'Google' => 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)',
    'WhatsApp' => 'WhatsApp/2.23.20.0',
    'Facebook dan Instagram' => 'facebookexternalhit/1.1 (+http://www.facebook.com/externalhit_uatext.php)',
    'Telegram' => 'TelegramBot (like TwitterBot)',
    'curl' => 'curl/8.5.0',
    'tanpa nama' => '',
]);

test('peramban dalam aplikasi Instagram dan WhatsApp tetap dihitung', function (string $peramban) {
    $this->withHeaders(['User-Agent' => $peramban])->get(route('home'))->assertOk();

    expect(DB::table('kunjungan')->count())->toBe(1);
})->with([
    'Instagram' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148 Instagram 350.0.0.0 (iPhone14,5; iOS 18_0; id_ID)',
    'Android' => 'Mozilla/5.0 (Linux; Android 15; SM-A556E; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/131.0.0.0 Mobile Safari/537.36',
]);

test('pemindai yang menyamar sebagai peramban tidak dihitung', function () {
    $this->withoutHeader('Sec-Fetch-Mode')->get(route('home'))->assertOk();

    expect(DB::table('kunjungan')->count())->toBe(0);
});

test('jumlah orang dan tagihan dalam bahasa Inggris memakai bentuk tunggal', function () {
    app()->setLocale('en');

    expect(trans_choice(':jumlah orang', 1, ['jumlah' => 1]))->toBe('1 person')
        ->and(trans_choice(':jumlah orang', 2, ['jumlah' => 2]))->toBe('2 people')
        ->and(trans_choice(':jumlah tagihan', 1, ['jumlah' => 1]))->toBe('1 bill')
        ->and(trans_choice(':jumlah tagihan', 0, ['jumlah' => 0]))->toBe('0 bills')
        ->and(trans_choice(':jumlah anggota', 1, ['jumlah' => 1]))->toBe('1 member');
});

test('hanya admin yang bisa membuka halaman statistik', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('statistik.index'))
        ->assertForbidden();

    $this->actingAs(User::factory()->create(['email' => 'admin@urunan.test']))
        ->get(route('statistik.index'))
        ->assertOk()
        ->assertSee('Statistik Udunan');
});

test('halaman statistik menghitung yang sedang online dari session aktif', function () {
    $admin = User::factory()->create(['email' => 'admin@urunan.test']);
    $lain = User::factory()->create();

    $sesi = fn (string $id, ?int $idUser, int $waktu, string $peramban = PERAMBAN): array => [
        'id' => $id,
        'user_id' => $idUser,
        'ip_address' => null,
        'user_agent' => $peramban,
        'payload' => '',
        'last_activity' => $waktu,
    ];

    DB::table('sessions')->insert([
        $sesi('a', $admin->id, now()->getTimestamp()),
        $sesi('b', $lain->id, now()->subMinute()->getTimestamp()),
        $sesi('c', null, now()->getTimestamp()),
        $sesi('bot', null, now()->getTimestamp(), 'Googlebot/2.1'),
        $sesi('d', null, now()->subHour()->getTimestamp()),
    ]);

    $this->actingAs($admin);

    expect(Livewire::test('pages::statistik.index')->instance()->online)
        ->toBe(['pengunjung' => 3, 'pengguna' => 2]);
});

test('statistik menghitung tingkat pelunasan dan pemakaian fitur', function () {
    $admin = User::factory()->create(['email' => 'admin@urunan.test', 'info_bayar' => [['jenis' => 'BCA', 'nomor' => '123456', 'atas_nama' => 'Admin']]]);
    $grup = Grup::buatUntuk($admin, 'Kos');
    $raka = $grup->anggota()->create(['nama' => 'Raka']);
    $grup->anggota()->create(['nama' => 'Bima']);

    $this->actingAs($admin);
    Livewire::test('pages::tagihan.form', ['grup' => $grup])->set('judul', 'Wifi')->set('total', '90.000')->set('ulangi', true)->call('simpan');
    Tagihan::sole()->tandaiLunas($raka, $admin);

    $halaman = Livewire::test('pages::statistik.index');

    expect($halaman->instance()->tingkatPelunasan)->toBe(50)
        ->and($halaman->instance()->fitur)->toBe(['rutinAktif' => 1, 'isiRekening' => 1, 'grupAktif' => 1]);

    $halaman->assertSee(__('Pemakaian fitur'))->assertSee('Kos');
});

test('menu profil tampil dengan pintasan dan tombol keluar', function () {
    $this->actingAs(User::factory()->create(['name' => 'Dwan']))
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee(__('Info pembayaran'))
        ->assertSee(__('Belum diisi'))
        ->assertSee('data-test="logout-button"', false);
});
