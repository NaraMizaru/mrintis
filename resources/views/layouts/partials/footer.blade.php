{{--
    Footer putih membulat di atas latar biru, mengikuti referensi.
    Kontak resmi masih placeholder dan belum diganti data karangan.
--}}
<footer class="w-full bg-transparent">
    <div class="w-full rounded-t-[36px] bg-white pb-8 pt-10">
        <div class="mx-auto w-full max-w-[1180px] px-6 sm:px-10 lg:px-12">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-[44px] font-black leading-none tracking-[-0.04em] text-slate-900">MRINTIS</p>
                <p class="mt-2 font-bold text-[#0068d8]">Mulai, Kelola, Jualan.</p>
            </div>

            <nav class="flex flex-wrap items-center gap-x-6 gap-y-3 rounded-full bg-[#0787f5] px-6 py-3 text-sm font-bold text-white"
                 aria-label="Jelajahi Mrintis">
                <span>Jelajahi</span>
                <a class="hover:underline" href="{{ route('home') }}">Beranda</a>
                <a class="hover:underline" href="{{ route('about') }}">Tentang</a>
                <a class="hover:underline" href="{{ route('home') }}#fitur">Fitur</a>
                <a class="hover:underline" href="{{ route('marketplace') }}">Marketplace</a>
            </nav>
        </div>

        <div class="mt-10 grid gap-9 text-[15px] leading-6 text-slate-600 md:grid-cols-2 lg:grid-cols-[1.35fr_1fr_1fr_1.15fr]">
            <div>
                <p>
                    <strong class="text-slate-900">Mrintis</strong> membantu pemula memulai usaha dari nol,
                    UMKM mengelola dan menjual produknya, dan distributor menjangkau pelaku usaha lokal,
                    semua dalam satu platform.
                </p>
                <p class="mt-4">Berawal dari Sukabumi, untuk usaha kecil Indonesia yang mau naik kelas.</p>
            </div>

            <div>
                <h2 class="font-bold text-slate-900">Untuk Siapa?</h2>
                <ul class="mt-4 space-y-2">
                    <li><a class="hover:text-[#0068d8]" href="{{ route('register') }}">Saya Baru Mau Mulai Usaha</a></li>
                    <li><a class="hover:text-[#0068d8]" href="{{ route('register') }}">Saya Sudah Punya Usaha</a></li>
                    <li><a class="hover:text-[#0068d8]" href="{{ route('register') }}">Saya Distributor</a></li>
                    <li><a class="hover:text-[#0068d8]" href="{{ route('register') }}">Daftar Sekarang</a></li>
                </ul>
            </div>

            <div>
                <h2 class="font-bold text-slate-900">Bantuan</h2>
                <ul class="mt-4 space-y-2">
                    <li class="text-slate-400">Panduan Legalitas usaha</li>
                    <li class="text-slate-400">Modul Belajar</li>
                    <li><a class="hover:text-[#0068d8]" href="{{ route('about') }}">Pusat Bantuan</a></li>
                    <li><a class="hover:text-[#0068d8]" href="{{ route('about') }}">Hubungi Kami</a></li>
                </ul>
            </div>

            <div>
                <h2 class="font-bold text-slate-900">Ikuti Kami</h2>
                <p class="mt-4">Tips usaha, cerita UMKM, dan info terbaru dari Mrintis.</p>
                <ul class="mt-4 space-y-2">
                    <li>Instagram [@username_mrintis]</li>
                    <li>TikTok [@username_mrintis]</li>
                    <li>YouTube [Mrintis Official]</li>
                    <li>WhatsApp [nomor resmi]</li>
                    <li>Email: [email resmi]</li>
                    <li>Sukabumi, Indonesia</li>
                </ul>
            </div>
        </div>

        <div class="mt-10 flex flex-col gap-3 border-t border-slate-200 pt-6 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between">
            <p>© 2026 Mrintis. Seluruh hak cipta dilindungi.</p>
            <p>Kebijakan Privasi · Syarat &amp; Ketentuan</p>
        </div>
    </div>
    </div>
</footer>