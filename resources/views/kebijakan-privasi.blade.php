<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark scroll-smooth">
    <head>
        @include('partials.head', ['title' => 'Kebijakan Privasi'])
        <meta name="description" content="Kebijakan Privasi Udunan: data apa yang dikumpulkan, untuk apa dipakai, dan bagaimana kamu bisa mengelolanya.">
    </head>
    <body class="min-h-screen bg-white text-zinc-700 antialiased dark:bg-zinc-950 dark:text-zinc-300">
        <header class="border-b border-zinc-200/70 dark:border-white/10">
            <div class="mx-auto flex max-w-3xl items-center justify-between px-5 py-4 sm:px-8">
                <x-app-logo href="{{ route('home') }}" />
                <a href="{{ route('home') }}" class="text-sm font-medium text-indigo-700 underline-offset-4 hover:underline dark:text-indigo-300">Kembali ke beranda</a>
            </div>
        </header>

        <main class="mx-auto max-w-3xl px-5 py-10 sm:px-8 sm:py-14">
            <h1 class="text-3xl font-bold tracking-tight text-zinc-950 dark:text-white">Kebijakan Privasi</h1>
            <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-400">Terakhir diperbarui: 3 Desember 2026</p>

            <p class="mt-8 leading-relaxed">
                Udunan adalah aplikasi untuk mencatat tagihan patungan, membagi biayanya, dan mengingatkan siapa yang belum bayar.
                Halaman ini menjelaskan data apa yang kami simpan, untuk apa, dan apa yang bisa kamu lakukan terhadap datamu.
            </p>

            <div class="mt-10 space-y-10 leading-relaxed">
                <section>
                    <h2 class="text-xl font-semibold text-zinc-950 dark:text-white">1. Siapa yang mengelola</h2>
                    <p class="mt-3">
                        Udunan dikelola secara pribadi oleh Muhammad Ridwan Hidayatullah di Indonesia.
                        Pertanyaan tentang privasi bisa dikirim ke
                        <a href="mailto:ridwanhh10@gmail.com" class="font-medium text-indigo-700 underline underline-offset-4 dark:text-indigo-300">ridwanhh10@gmail.com</a>.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-semibold text-zinc-950 dark:text-white">2. Data yang kami kumpulkan</h2>
                    <ul class="mt-3 list-disc space-y-3 pl-5">
                        <li>
                            <strong class="text-zinc-950 dark:text-white">Data akun.</strong>
                            Nama, alamat email, dan kata sandi (disimpan dalam bentuk terenkripsi satu arah, bukan teks asli).
                            Pilihan bahasa dan tampilan juga disimpan.
                        </li>
                        <li>
                            <strong class="text-zinc-950 dark:text-white">Masuk dengan Google.</strong>
                            Kalau kamu memilih masuk dengan Google, kami menerima nama, alamat email, dan ID akun Google-mu.
                            Kami tidak meminta akses ke Gmail, Drive, kontak, atau data Google lainnya.
                        </li>
                        <li>
                            <strong class="text-zinc-950 dark:text-white">Data keamanan (opsional).</strong>
                            Kalau kamu mengaktifkannya: passkey dan pengaturan verifikasi dua langkah.
                        </li>
                        <li>
                            <strong class="text-zinc-950 dark:text-white">Telegram (opsional).</strong>
                            Kalau kamu menyambungkan Telegram untuk menerima pengingat, kami menyimpan ID obrolan Telegram-mu.
                        </li>
                        <li>
                            <strong class="text-zinc-950 dark:text-white">Isi yang kamu catat.</strong>
                            Grup, nama anggota, tagihan beserta rinciannya, catatan pembayaran, dan informasi pembayaran yang kamu isi sendiri (misalnya nomor rekening atau dompet digital untuk menerima transfer).
                        </li>
                        <li>
                            <strong class="text-zinc-950 dark:text-white">Bukti pembayaran.</strong>
                            Gambar bukti transfer yang kamu unggah. Berkasnya disimpan di penyimpanan yang tidak bisa dibuka langsung lewat alamat web publik.
                        </li>
                        <li>
                            <strong class="text-zinc-950 dark:text-white">Data sesi login.</strong>
                            Selama kamu masuk, kami menyimpan data sesi di server, termasuk alamat IP dan jenis peramban (browser),
                            untuk menjaga keamanan akun. Data ini terhapus saat sesi berakhir atau kamu keluar.
                        </li>
                        <li>
                            <strong class="text-zinc-950 dark:text-white">Notifikasi.</strong>
                            Pemberitahuan di dalam aplikasi, misalnya tagihan baru atau pengingat bayar.
                        </li>
                        <li>
                            <strong class="text-zinc-950 dark:text-white">Statistik kunjungan.</strong>
                            Kami menghitung kunjungan unik per hari memakai kode acak yang diturunkan dari ID sesi,
                            ditambah ID akunmu bila kamu sedang masuk. Alamat IP tidak disimpan di tabel statistik ini.
                        </li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-xl font-semibold text-zinc-950 dark:text-white">3. Untuk apa data dipakai</h2>
                    <ul class="mt-3 list-disc space-y-2 pl-5">
                        <li>Membuat dan mengamankan akunmu, termasuk verifikasi email dan reset kata sandi.</li>
                        <li>Menghitung pembagian tagihan dan menampilkan siapa yang sudah atau belum membayar.</li>
                        <li>Mengirim notifikasi dan pengingat (di aplikasi, lewat email, dan lewat Telegram bila kamu menyambungkannya).</li>
                        <li>Memahami seberapa sering aplikasi dipakai, dalam jumlah gabungan.</li>
                    </ul>
                    <p class="mt-3">Kami tidak menjual datamu dan tidak memakainya untuk iklan.</p>
                </section>

                <section>
                    <h2 class="text-xl font-semibold text-zinc-950 dark:text-white">4. Layanan pihak ketiga</h2>
                    <p class="mt-3">Agar Udunan berfungsi, sebagian data diproses oleh layanan berikut:</p>
                    <ul class="mt-3 list-disc space-y-2 pl-5">
                        <li><strong class="text-zinc-950 dark:text-white">Google</strong>: untuk fitur masuk dengan Google.</li>
                        <li><strong class="text-zinc-950 dark:text-white">Brevo</strong>: untuk mengirim email (verifikasi akun, reset kata sandi, notifikasi). Alamat emailmu dikirim ke layanan ini saat email dikirim.</li>
                        <li><strong class="text-zinc-950 dark:text-white">Telegram</strong>: hanya kalau kamu menyambungkannya, untuk mengirim pengingat.</li>
                        <li><strong class="text-zinc-950 dark:text-white">Hostinger</strong>: penyedia hosting tempat aplikasi dan datanya berjalan.</li>
                    </ul>
                    <p class="mt-3">
                        Penggunaan dan pemindahan informasi yang diterima dari Google API oleh Udunan mematuhi
                        <a href="https://developers.google.com/terms/api-services-user-data-policy" rel="noopener noreferrer" target="_blank" class="font-medium text-indigo-700 underline underline-offset-4 dark:text-indigo-300">Kebijakan Data Pengguna Layanan Google API</a>,
                        termasuk persyaratan Penggunaan Terbatas.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-semibold text-zinc-950 dark:text-white">5. Siapa yang bisa melihat datamu</h2>
                    <p class="mt-3">
                        Anggota grup yang sama bisa melihat isi grup itu: tagihan, pembagian, dan status pembayaran.
                        Orang di luar grup tidak bisa melihatnya. Kami tidak membagikan datamu ke pihak lain di luar layanan pada bagian 4,
                        kecuali diwajibkan oleh hukum yang berlaku.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-semibold text-zinc-950 dark:text-white">6. Cookie</h2>
                    <p class="mt-3">
                        Udunan memakai cookie yang diperlukan agar aplikasi berjalan: menjaga sesi login dan melindungi formulir dari penyalahgunaan.
                        Pilihan bahasa dan tampilan juga bisa tersimpan di perangkatmu. Kami tidak memasang cookie iklan.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-semibold text-zinc-950 dark:text-white">7. Penyimpanan dan keamanan</h2>
                    <p class="mt-3">
                        Koneksi ke Udunan memakai HTTPS. Kata sandi disimpan terenkripsi satu arah.
                        Data disimpan selama akunmu aktif. Tidak ada sistem yang bisa dijamin sepenuhnya aman,
                        tapi kami berusaha menjaga datamu dengan praktik keamanan yang wajar.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-semibold text-zinc-950 dark:text-white">8. Hakmu atas data</h2>
                    <ul class="mt-3 list-disc space-y-2 pl-5">
                        <li>Mengubah nama, email, dan kata sandi lewat menu Pengaturan.</li>
                        <li>Memutus sambungan Telegram kapan saja.</li>
                        <li>
                            Menghapus akunmu lewat Pengaturan, bagian hapus akun. Yang ikut terhapus: data akun, notifikasi,
                            dan grup yang kamu buat beserta seluruh tagihan, pembayaran, dan foto bukti di dalamnya
                            (grup itu juga hilang bagi anggota lain). Di grup buatan orang lain, nama dan catatan tagihanmu
                            tetap ada agar perhitungan grup tidak rusak, tapi tidak lagi terhubung ke akunmu.
                        </li>
                        <li>
                            Kalau kamu mendaftar lewat Google dan belum pernah membuat kata sandi, buat dulu lewat
                            "Lupa kata sandi" di halaman masuk, karena penghapusan akun meminta kata sandi.
                        </li>
                        <li>Meminta salinan atau penghapusan data lewat email di bagian 1.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-xl font-semibold text-zinc-950 dark:text-white">9. Perubahan kebijakan</h2>
                    <p class="mt-3">
                        Kalau kebijakan ini berubah, versi terbarunya ditampilkan di halaman ini dengan tanggal pembaruan yang baru.
                    </p>
                </section>
            </div>
        </main>

        <footer class="border-t border-zinc-200/70 dark:border-white/5">
            <div class="mx-auto max-w-3xl px-5 py-8 text-sm sm:px-8">
                <p>&copy; {{ now()->year }} {{ config('app.name') }}.</p>
            </div>
        </footer>
    </body>
</html>
