<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ config('pondok.name') }} — Penginapan pondok kayu & joglo bernuansa alam sejuk di Candikuning, Bedugul, Bali. Pesan langsung dengan harga terbaik.">
    <title>@yield('title', config('pondok.name') . ' — Penginapan Sejuk di Bedugul, Bali')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-sand-50 text-stone-800 font-sans antialiased selection:bg-forest-700 selection:text-white">

    {{-- Top Navigation --}}
    @php
        $isHome = Route::is('home');
    @endphp
    <header id="mainNavbar"
            data-transparent-top="{{ $isHome ? 'true' : 'false' }}"
            class="{{ $isHome ? 'fixed top-0 inset-x-0 bg-transparent border-b border-transparent' : 'sticky top-0 bg-[#fbf8f6]/95 backdrop-blur-lg border-b border-sand-200/80 shadow-sm' }} z-40 transition-all duration-300 ease-in-out print:hidden">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 sm:h-18 flex items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="inline-flex items-center shrink-0 transition hover:opacity-90">
                @if ($isHome)
                    <img id="logoLight"
                         src="{{ asset('images/logo-light.png') }}"
                         alt="Pondok Kakyang Bedugul"
                         class="h-10 sm:h-11 w-auto object-contain">
                    <img id="logoDark"
                         src="{{ asset('images/logo-dark.png') }}"
                         alt="Pondok Kakyang Bedugul"
                         class="h-10 sm:h-11 w-auto object-contain hidden">
                @else
                    <img src="{{ asset('images/logo-dark.png') }}"
                         alt="Pondok Kakyang Bedugul"
                         class="h-10 sm:h-11 w-auto object-contain">
                @endif
            </a>

            <button type="button" id="mobileMenuBtn" aria-label="Buka menu navigasi" aria-expanded="false"
                    class="p-2.5 rounded-xl border transition-all duration-300 cursor-pointer {{ $isHome ? 'bg-black/25 backdrop-blur-md border-white/25 text-white hover:bg-black/40' : 'bg-white border-sand-200 text-stone-700 hover:bg-sand-100' }}">
                <svg id="menuIconOpen" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg id="menuIconClose" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Navigation Drawer --}}
        <div id="mobileMenu" class="hidden max-w-6xl mx-auto px-4 sm:px-6">
            <div class="sm:ml-auto sm:w-72 mt-1 mb-3 rounded-2xl border border-sand-200 bg-white/95 backdrop-blur-lg p-3.5 space-y-1 text-sm font-medium shadow-xl">
                <a href="{{ route('home') }}#pengalaman" class="mobile-nav-link block py-2.5 px-3.5 rounded-xl hover:bg-sand-100 text-stone-700 transition">Suasana &amp; Fasilitas</a>
                <a href="{{ route('rooms.index') }}" class="mobile-nav-link block py-2.5 px-3.5 rounded-xl hover:bg-sand-100 text-stone-700 transition">Kamar &amp; Produk</a>
                <a href="{{ route('home') }}#galeri" class="mobile-nav-link block py-2.5 px-3.5 rounded-xl hover:bg-sand-100 text-stone-700 transition">Galeri Foto</a>
                <a href="{{ route('home') }}#ulasan" class="mobile-nav-link block py-2.5 px-3.5 rounded-xl hover:bg-sand-100 text-stone-700 transition">Ulasan Tamu</a>
                <a href="{{ route('home') }}#lokasi" class="mobile-nav-link block py-2.5 px-3.5 rounded-xl hover:bg-sand-100 text-stone-700 transition">Lokasi &amp; Wisata</a>
                <a href="{{ route('home') }}#faq" class="mobile-nav-link block py-2.5 px-3.5 rounded-xl hover:bg-sand-100 text-stone-700 transition">Pertanyaan Umum (FAQ)</a>
                <div class="pt-2 border-t border-sand-100">
                    <a href="{{ route('home') }}#cek-tanggal"
                       class="mobile-nav-link block text-center py-2.5 px-4 rounded-xl bg-forest-900 hover:bg-forest-800 text-white font-semibold transition">
                        Cek Ketersediaan Tanggal
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-forest-950 text-sand-100 mt-16 sm:mt-24 print:hidden">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-12 grid grid-cols-1 md:grid-cols-12 gap-8">
            <div class="md:col-span-5">
                <div class="flex items-center gap-2.5 mb-3">
                    <span class="w-9 h-9 rounded-xl bg-teak-500 text-white flex items-center justify-center font-serif font-bold text-lg">PK</span>
                    <div>
                        <p class="font-serif font-bold text-lg text-white leading-tight">{{ config('pondok.name') }}</p>
                        <p class="text-xs text-sand-200/75">Candikuning, Baturiti, Tabanan</p>
                    </div>
                </div>
                <p class="text-sm text-sand-200/80 leading-relaxed max-w-md">
                    Pondok kayu dan joglo bernuansa pedesaan asri di dataran tinggi Bedugul. Pesan langsung melalui website resmi untuk konfirmasi cepat, bebas biaya perantara, dan pengalaman menginap yang tenang.
                </p>
            </div>

            <div class="md:col-span-3">
                <h3 class="font-semibold text-white mb-3 text-xs uppercase tracking-widest">Jelajahi</h3>
                <ul class="space-y-2 text-sm text-sand-200/80">
                    <li><a href="{{ route('home') }}#kamar" class="hover:text-white transition">Pilihan Kamar &amp; Pondok</a></li>
                    <li><a href="{{ route('availability') }}" class="hover:text-white transition">Cek Ketersediaan</a></li>
                    <li><a href="{{ route('home') }}#ulasan" class="hover:text-white transition">Ulasan Tamu</a></li>
                    <li><a href="{{ route('home') }}#lokasi" class="hover:text-white transition">Lokasi &amp; Wisata</a></li>
                    <li><a href="{{ route('home') }}#faq" class="hover:text-white transition">FAQ</a></li>
                </ul>
            </div>

            <div class="md:col-span-4">
                <h3 class="font-semibold text-white mb-3 text-xs uppercase tracking-widest">Kontak Resmi</h3>
                <p class="text-sm text-sand-200/80 leading-relaxed mb-4">{{ config('pondok.address') }}</p>
                <div class="flex flex-wrap gap-2.5">
                    <a href="https://wa.me/{{ config('pondok.whatsapp_number') }}?text={{ urlencode('Halo Pondok Kakyang Bedugul, saya ingin bertanya mengenai ketersediaan kamar.') }}"
                       target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold transition">
                        Chat WhatsApp
                    </a>
                    <a href="{{ config('pondok.instagram_url') }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-semibold transition">
                        Instagram {{ config('pondok.instagram_handle') }}
                    </a>
                </div>
            </div>
        </div>
        <div class="border-t border-white/10">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-sand-200/60">
                <p>&copy; {{ date('Y') }} {{ config('pondok.name') }}. Direct Booking System.</p>
                <a href="/admin" class="hover:text-sand-100 transition">Portal Admin</a>
            </div>
        </div>
    </footer>

    {{-- Floating Booking Button (Kiri Bawah, Compact sesuai ukuran teks) --}}
    @if (Route::is('home', 'availability'))
        <a href="{{ route('rooms.index') }}"
           class="fixed bottom-5 left-4 sm:left-6 z-40 inline-flex items-center gap-2 px-5 py-3 rounded-full bg-forest-900 hover:bg-forest-800 text-white text-xs sm:text-sm font-semibold shadow-lg shadow-black/25 transition transform hover:-translate-y-0.5 print:hidden">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span>Booking</span>
        </a>
    @endif

    {{-- Floating WhatsApp Icon Button (Kanan Bawah, Logo saja tanpa teks) --}}
    <a href="https://wa.me/{{ config('pondok.whatsapp_number') }}?text={{ urlencode('Halo Admin Pondok Kakyang Bedugul, saya ingin bertanya mengenai reservasi kamar.') }}"
       target="_blank" rel="noopener noreferrer"
       aria-label="Chat WhatsApp Pondok Kakyang"
       class="fixed bottom-5 right-4 sm:right-6 z-40 inline-flex items-center justify-center w-12 h-12 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white shadow-lg shadow-emerald-950/30 transition transform hover:-translate-y-0.5 print:hidden">
        <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
            <path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.49 0 .14 5.34.14 11.92c0 2.1.55 4.15 1.59 5.96L0 24l6.29-1.65a11.89 11.89 0 0 0 5.77 1.47h.01c6.57 0 11.92-5.35 11.92-11.93 0-3.18-1.24-6.17-3.47-8.41ZM12.06 21.8a9.87 9.87 0 0 1-5.04-1.38l-.36-.21-3.73.98.99-3.64-.23-.37a9.87 9.87 0 0 1-1.52-5.26c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 6.99 2.9a9.83 9.83 0 0 1 2.9 6.99c0 5.45-4.44 9.88-9.9 9.88Zm5.42-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.25-.46-2.38-1.47-.88-.78-1.47-1.75-1.64-2.05-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.61-.92-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.22 3.08c.15.2 2.1 3.21 5.08 4.5.71.31 1.26.49 1.69.63.71.22 1.36.19 1.87.12.57-.08 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35Z"/>
        </svg>
    </a>

    <script>
        (function () {
            const navbar = document.getElementById('mainNavbar');
            const btn = document.getElementById('mobileMenuBtn');
            const menu = document.getElementById('mobileMenu');
            const iconOpen = document.getElementById('menuIconOpen');
            const iconClose = document.getElementById('menuIconClose');
            const logoLight = document.getElementById('logoLight');
            const logoDark = document.getElementById('logoDark');
            const transparentTop = navbar?.dataset.transparentTop === 'true';

            function toggleDrawer(forceClose = false) {
                if (!menu) return;
                const willOpen = forceClose ? false : menu.classList.contains('hidden');
                menu.classList.toggle('hidden', !willOpen);
                iconOpen?.classList.toggle('hidden', willOpen);
                iconClose?.classList.toggle('hidden', !willOpen);
                btn?.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            }

            btn?.addEventListener('click', () => toggleDrawer());
            document.querySelectorAll('.mobile-nav-link').forEach(link => {
                link.addEventListener('click', () => toggleDrawer(true));
            });

            if (transparentTop && navbar && btn) {
                const updateNavbarOnScroll = () => {
                    const scrolled = window.scrollY > 36;
                    if (scrolled) {
                        navbar.classList.remove('bg-transparent', 'border-transparent');
                        navbar.classList.add('bg-[#fbf8f6]/95', 'backdrop-blur-lg', 'border-sand-200/80', 'shadow-sm');
                        btn.classList.remove('bg-black/25', 'backdrop-blur-md', 'border-white/25', 'text-white', 'hover:bg-black/40');
                        btn.classList.add('bg-white', 'border-sand-200', 'text-stone-700', 'hover:bg-sand-100');
                        logoLight?.classList.add('hidden');
                        logoDark?.classList.remove('hidden');
                    } else {
                        navbar.classList.add('bg-transparent', 'border-transparent');
                        navbar.classList.remove('bg-[#fbf8f6]/95', 'backdrop-blur-lg', 'border-sand-200/80', 'shadow-sm');
                        btn.classList.add('bg-black/25', 'backdrop-blur-md', 'border-white/25', 'text-white', 'hover:bg-black/40');
                        btn.classList.remove('bg-white', 'border-sand-200', 'text-stone-700', 'hover:bg-sand-100');
                        logoLight?.classList.remove('hidden');
                        logoDark?.classList.add('hidden');
                    }
                };
                updateNavbarOnScroll();
                window.addEventListener('scroll', updateNavbarOnScroll, { passive: true });
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>
