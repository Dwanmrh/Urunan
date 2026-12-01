<?php

test('halaman depan punya tombol mode gelap', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('data-tombol-tema', false);
});

test('pilihan bahasa di halaman depan hanya ada di header', function () {
    $html = $this->get(route('home'))->getContent();

    expect(substr_count($html, 'aria-label="'.__('Pilih bahasa').'"'))->toBe(1);
});

test('halaman login punya tombol mode gelap dan pilihan bahasa', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('data-tombol-tema', false)
        ->assertSee(route('bahasa.ganti', 'en'), false);
});
