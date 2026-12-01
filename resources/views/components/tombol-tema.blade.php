{{--
    Tombol ganti mode terang/gelap.
    Kalau Flux sudah aktif di halaman, pakai Flux supaya pilihannya sama dengan menu Tampilan setelah login.
    Kalau belum (halaman tanpa Alpine), ganti class dan simpan ke kunci yang sama: flux.appearance.
--}}
<button
    type="button"
    aria-label="{{ __('Mode gelap') }}"
    title="{{ __('Ganti mode terang atau gelap') }}"
    data-tombol-tema
    onclick="
        const gelap = ! document.documentElement.classList.contains('dark');
        if (window.Flux && 'dark' in window.Flux) {
            window.Flux.dark = gelap;
        } else {
            document.documentElement.classList.toggle('dark', gelap);
            localStorage.setItem('flux.appearance', gelap ? 'dark' : 'light');
        }
    "
    {{ $attributes->class('inline-flex size-9 shrink-0 items-center justify-center rounded-lg text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-950 dark:text-zinc-300 dark:hover:bg-white/10 dark:hover:text-white') }}
>
    <flux:icon.moon variant="mini" class="size-5 dark:hidden" />
    <flux:icon.sun variant="mini" class="hidden size-5 dark:block" />
</button>
