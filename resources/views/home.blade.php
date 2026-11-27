@extends('layouts.app')

@section('title', config('pondok.name') . ' — Penginapan Sejuk di Bedugul, Bali')

@section('content')
    @php
        $today = \Carbon\Carbon::today()->format('Y-m-d');
        $defaultCheckIn = \Carbon\Carbon::today()->addDay()->format('Y-m-d');
        $defaultCheckOut = \Carbon\Carbon::today()->addDays(2)->format('Y-m-d');
    @endphp

    {{-- 1. HERO SECTION --}}
    <section class="relative overflow-hidden bg-forest-950 text-white min-h-[86svh] sm:min-h-[82vh] flex flex-col justify-end">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1510798831971-661eb04b3739?auto=format&fit=crop&w=1800&q=80"
                 alt="Suasana Pondok Kakyang Bedugul"
                 class="w-full h-full object-cover opacity-65">
            <div class="absolute inset-0 bg-gradient-to-t from-forest-950 via-forest-950/55 to-black/35"></div>
        </div>

        <div class="relative w-full max-w-6xl mx-auto px-4 sm:px-6 pt-32 pb-8 sm:pt-36 sm:pb-14">
            <div class="max-w-xl">
                <p class="text-[11px] sm:text-xs font-medium uppercase tracking-[0.22em] text-sand-200/85 mb-2.5">
                    Candikuning, Bedugul &mdash; Bali
                </p>

                <h1 class="font-serif text-[2.1rem] sm:text-5xl lg:text-[3.4rem] font-semibold leading-[1.14] tracking-[-0.015em] text-white mb-3.5">
                    Ketenangan Malam di Sejuknya Bedugul
                </h1>

                <p class="font-sans text-sm sm:text-base text-white/80 font-normal leading-relaxed mb-6">
                    Pondok kayu asri di tengah taman hijau Candikuning. Lima menit dari Danau Beratan, dengan air hangat dan reservasi langsung tanpa perantara.
                </p>

                <div class="grid grid-cols-2 sm:inline-flex gap-3 mb-7 sm:mb-9">
                    <a href="#kamar"
                       class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full bg-white text-forest-950 hover:bg-sand-100 font-semibold text-xs sm:text-sm transition shadow-lg shadow-black/20 whitespace-nowrap">
                        Pilih Pondok
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                    <a href="#pengalaman"
                       class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full border border-white/40 bg-white/10 hover:bg-white/20 backdrop-blur-sm text-white font-medium text-xs sm:text-sm transition whitespace-nowrap">
                        Tentang Pondok
                    </a>
                </div>
            </div>

            {{-- Clean Minimalist Booking Bar --}}
            <div id="cek-tanggal" class="bg-white/95 backdrop-blur-md text-stone-800 rounded-2xl p-3.5 sm:p-4 shadow-2xl shadow-black/25 max-w-4xl">
                <form action="{{ route('availability') }}" method="GET" class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-3 items-end">
                    <div>
                        <label for="hero_check_in" class="block text-[10px] font-semibold uppercase tracking-wider text-stone-500 mb-1">
                            Check-in
                        </label>
                        <input type="date" id="hero_check_in" name="check_in"
                               min="{{ $today }}" value="{{ $defaultCheckIn }}" required
                               class="w-full px-3 py-2.5 rounded-xl border border-sand-200 bg-sand-50/80 text-xs sm:text-sm font-medium text-forest-950 focus:outline-none focus:ring-2 focus:ring-forest-700">
                    </div>

                    <div>
                        <label for="hero_check_out" class="block text-[10px] font-semibold uppercase tracking-wider text-stone-500 mb-1">
                            Check-out
                        </label>
                        <input type="date" id="hero_check_out" name="check_out"
                               min="{{ $defaultCheckIn }}" value="{{ $defaultCheckOut }}" required
                               class="w-full px-3 py-2.5 rounded-xl border border-sand-200 bg-sand-50/80 text-xs sm:text-sm font-medium text-forest-950 focus:outline-none focus:ring-2 focus:ring-forest-700">
                    </div>

                    <div>
                        <label for="hero_guests" class="block text-[10px] font-semibold uppercase tracking-wider text-stone-500 mb-1">
                            Tamu
                        </label>
                        <select id="hero_guests" name="guests"
                                class="w-full px-3 py-2.5 rounded-xl border border-sand-200 bg-sand-50/80 text-xs sm:text-sm font-medium text-forest-950 focus:outline-none focus:ring-2 focus:ring-forest-700">
                            <option value="1">1 Tamu</option>
                            <option value="2" selected>2 Tamu</option>
                            <option value="3">3 Tamu</option>
                            <option value="4">4 Tamu</option>
                        </select>
                    </div>

                    <button type="submit"
                            class="w-full px-4 py-2.5 rounded-xl bg-forest-900 hover:bg-forest-800 text-white font-semibold text-xs sm:text-sm transition flex items-center justify-center gap-1.5 shadow-sm cursor-pointer h-[42px]">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
                        </svg>
                        <span>Cek Tanggal</span>
                    </button>
                </form>
            </div>
        </div>
    </section>

    {{-- 2. PENGALAMAN & KEUNGGULAN (Mobile Horizontal Snap Carousel) --}}
    <section id="pengalaman" class="max-w-6xl mx-auto px-4 sm:px-6 pt-12 sm:pt-18">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-teak-600 block mb-1.5">Nuansa Autentik Candikuning</span>
                <h2 class="font-serif text-2xl sm:text-4xl font-bold text-forest-950 leading-tight">
                    Lebih dari Sekadar Tempat Menginap
                </h2>
            </div>
            <p class="text-xs sm:text-sm text-stone-600 max-w-md">
                Suasana pedesaan Bedugul yang tenang dan ramah—cocok untuk <em>healing</em>, liburan keluarga, maupun <em>workcation</em> jauh dari macet Bali selatan.
            </p>
        </div>

        @php
            $experiences = [
                [
                    'tag' => 'Arsitektur Tradisional',
                    'title' => 'Pondok Kayu & Joglo Asri',
                    'desc' => 'Unit pondok beraksen kayu hangat dengan teras pribadi menghadap taman bunga dan kebun hijau.',
                    'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
                ],
                [
                    'tag' => 'Kenyamanan Pegunungan',
                    'title' => 'Air Hangat & Udara 18°C',
                    'desc' => 'Setiap kamar mandi dilengkapi water heater 24 jam agar tetap nyaman di tengah sejuknya kabut Bedugul.',
                    'icon' => 'M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z',
                ],
                [
                    'tag' => 'Sajian Hangat',
                    'title' => 'Kuliner Lokal & Kopi Pagi',
                    'desc' => 'Nikmati sarapan hangat, teh/kopi Bali, pisang goreng, hingga sajian khas Bedugul seperti mujair nyat-nyat.',
                    'icon' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
                ],
                [
                    'tag' => 'Direct Booking',
                    'title' => '0% Komisi & Anti-Bentrok',
                    'desc' => 'Harga resmi langsung dari pengelola dengan kalender real-time dan bukti invoice instan.',
                    'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
                ],
            ];
        @endphp

        <div class="flex md:grid md:grid-cols-4 gap-3.5 sm:gap-4 overflow-x-auto snap-x snap-mandatory no-scrollbar -mx-4 px-4 md:mx-0 md:px-0 pb-2">
            @foreach ($experiences as $exp)
                <div class="snap-start shrink-0 w-[76vw] sm:w-[46vw] md:w-auto bg-white rounded-2xl p-5 border border-sand-200/90 shadow-sm flex flex-col">
                    <div class="flex items-center justify-between mb-3">
                        <span class="w-9 h-9 rounded-xl bg-forest-100 text-forest-800 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $exp['icon'] }}"/>
                            </svg>
                        </span>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-teak-600">{{ $exp['tag'] }}</span>
                    </div>
                    <h3 class="font-serif font-bold text-base sm:text-lg text-forest-950 mb-1.5">{{ $exp['title'] }}</h3>
                    <p class="text-xs sm:text-sm text-stone-600 leading-relaxed">{{ $exp['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 3. KATALOG KAMAR / PONDOK --}}
    <section id="kamar" class="max-w-6xl mx-auto px-4 sm:px-6 pt-14 sm:pt-20">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-7">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-teak-600 block mb-1.5">Akomodasi Pilihan</span>
                <h2 class="font-serif text-2xl sm:text-4xl font-bold text-forest-950">Kamar &amp; Pondok Kami</h2>
            </div>
            <p class="text-xs sm:text-sm text-stone-600 max-w-md">
                Tap kartu kamar untuk melihat galeri foto lengkap, fasilitas, dan simulasi total biaya menginap.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
            @forelse ($rooms as $room)
                <x-room-card :room="$room" />
            @empty
                <div class="col-span-full bg-white rounded-2xl p-8 text-center border border-sand-200 text-stone-500">
                    Belum ada tipe kamar aktif yang tersedia saat ini.
                </div>
            @endforelse
        </div>
    </section>

    {{-- 4. GALERI SUASANA (Bento Mobile-First Showcase) --}}
    <section id="galeri" class="max-w-6xl mx-auto px-4 sm:px-6 pt-14 sm:pt-20">
        <div class="flex items-end justify-between gap-4 mb-6">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-teak-600 block mb-1.5">Galeri Suasana</span>
                <h2 class="font-serif text-2xl sm:text-4xl font-bold text-forest-950">Pagi &amp; Senja di Bedugul</h2>
            </div>
            <a href="{{ config('pondok.instagram_url') }}" target="_blank" rel="noopener noreferrer"
               class="text-xs sm:text-sm font-semibold text-forest-800 hover:text-forest-950 underline underline-offset-4 shrink-0">
                {{ config('pondok.instagram_handle') }} &rarr;
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4">
            <div class="col-span-2 row-span-2 relative aspect-[4/3] md:aspect-auto md:h-full rounded-3xl overflow-hidden bg-sand-100 group">
                <img src="https://images.unsplash.com/photo-1587061949409-02df41d5e562?auto=format&fit=crop&w=1000&q=80"
                     alt="Teras Pondok Kayu Bedugul"
                     loading="lazy"
                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <div class="absolute inset-x-0 bottom-0 p-4 bg-gradient-to-t from-black/70 to-transparent text-white">
                    <span class="text-[10px] uppercase tracking-widest text-amber-200 font-semibold">Teras Pribadi</span>
                    <p class="font-serif font-bold text-sm sm:text-base">Sudut Tenang Menikmati Teh Pagi</p>
                </div>
            </div>

            <div class="relative aspect-square rounded-2xl sm:rounded-3xl overflow-hidden bg-sand-100 group">
                <img src="https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=700&q=80"
                     alt="Interior Kamar Hangat"
                     loading="lazy"
                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
            </div>

            <div class="relative aspect-square rounded-2xl sm:rounded-3xl overflow-hidden bg-sand-100 group">
                <img src="https://images.unsplash.com/photo-1449158743715-0a90ebb6d2d8?auto=format&fit=crop&w=700&q=80"
                     alt="Suasana Kabut Pegunungan"
                     loading="lazy"
                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
            </div>

            <div class="col-span-2 relative aspect-[16/9] rounded-2xl sm:rounded-3xl overflow-hidden bg-sand-100 group">
                <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=900&q=80"
                     alt="Area Taman Pondok Kakyang"
                     loading="lazy"
                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <div class="absolute inset-x-0 bottom-0 p-3.5 bg-gradient-to-t from-black/65 to-transparent text-white">
                    <p class="font-serif font-semibold text-xs sm:text-sm">Dikelilingi Kebun Asri Candikuning</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. ULASAN TAMU (Swipeable on Mobile, Grid on Desktop) --}}
    <section id="ulasan" class="max-w-6xl mx-auto px-4 sm:px-6 pt-14 sm:pt-20">
        <div class="bg-forest-950 text-white rounded-3xl p-5 sm:p-10 relative overflow-hidden">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6 sm:mb-8">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-semibold text-amber-300 mb-3">
                        &#9733; 5.0 / 5.0 &bull; Ulasan Tamu Google Maps
                    </span>
                    <h2 class="font-serif text-2xl sm:text-4xl font-bold">Cerita Tamu Kami</h2>
                </div>
                <a href="{{ config('pondok.maps_link') }}" target="_blank" rel="noopener noreferrer"
                   class="text-xs sm:text-sm font-semibold text-sand-200 hover:text-white underline underline-offset-4">
                    Buka di Google Maps &rarr;
                </a>
            </div>

            <div class="flex md:grid md:grid-cols-2 gap-4 overflow-x-auto snap-x snap-mandatory no-scrollbar -mx-2 px-2 md:mx-0 md:px-0 pb-1">
                @foreach ($reviews as $review)
                    <div class="snap-start shrink-0 w-[80vw] sm:w-[60vw] md:w-auto bg-white/10 backdrop-blur-sm border border-white/15 rounded-2xl p-5 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-1 text-amber-400 mb-3" aria-label="Rating {{ $review->rating }} dari 5">
                                @for ($i = 0; $i < $review->rating; $i++)
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.955a1 1 0 00.95.69h4.158c.969 0 1.371 1.24.588 1.81l-3.364 2.444a1 1 0 00-.364 1.118l1.286 3.955c.3.921-.755 1.688-1.54 1.118l-3.364-2.444a1 1 0 00-1.176 0l-3.364 2.444c-.784.57-1.838-.197-1.539-1.118l1.285-3.955a1 1 0 00-.364-1.118L2.07 9.382c-.783-.57-.38-1.81.588-1.81h4.158a1 1 0 00.95-.69l1.286-3.955z"/>
                                    </svg>
                                @endfor
                            </div>
                            <p class="text-xs sm:text-sm text-sand-50 leading-relaxed mb-4">
                                &ldquo;{{ $review->comment }}&rdquo;
                            </p>
                        </div>
                        <div class="flex items-center justify-between text-xs text-sand-200/80 pt-3 border-t border-white/10">
                            <span class="font-semibold text-white">{{ $review->guest_name }}</span>
                            <span>{{ $review->source }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. LOKASI & WISATA SEKITAR --}}
    <section id="lokasi" class="max-w-6xl mx-auto px-4 sm:px-6 pt-14 sm:pt-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 items-start">
            <div class="lg:col-span-5">
                <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-teak-600 block mb-1.5">Lokasi Strategis</span>
                <h2 class="font-serif text-2xl sm:text-3xl font-bold text-forest-950 mb-2">Dekat Ikon Wisata Bedugul</h2>
                <p class="text-xs sm:text-sm text-stone-600 leading-relaxed mb-5">
                    {{ config('pondok.address') }}
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-2.5">
                    @foreach (config('pondok.nearby_attractions') as $place)
                        <div class="bg-white rounded-2xl p-3.5 sm:p-4 border border-sand-200 flex items-start justify-between gap-3">
                            <div>
                                <h3 class="font-semibold text-xs sm:text-sm text-forest-950">{{ $place['name'] }}</h3>
                                <p class="text-[11px] sm:text-xs text-stone-500 mt-0.5">{{ $place['detail'] }}</p>
                            </div>
                            <span class="shrink-0 px-2.5 py-1 rounded-full bg-forest-100 text-forest-800 text-[11px] font-semibold">
                                {{ $place['distance'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="bg-white p-2 rounded-3xl border border-sand-200 shadow-sm overflow-hidden">
                    <iframe
                        title="Peta Lokasi Pondok Kakyang Bedugul"
                        src="{{ config('pondok.maps_embed_url') }}"
                        class="w-full h-72 sm:h-[400px] rounded-2xl border-0"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </section>

    {{-- 7. FAQ SINGKAT (Mobile Accordion) --}}
    <section id="faq" class="max-w-4xl mx-auto px-4 sm:px-6 pt-14 sm:pt-20">
        <div class="text-center mb-7">
            <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-teak-600 block mb-1.5">Informasi Tamu</span>
            <h2 class="font-serif text-2xl sm:text-3xl font-bold text-forest-950">Pertanyaan yang Sering Diajukan</h2>
        </div>

        @php
            $faqs = [
                [
                    'q' => 'Jam berapa waktu check-in dan check-out di Pondok Kakyang?',
                    'a' => 'Waktu check-in mulai pukul 14.00 WITA dan check-out maksimal pukul 12.00 WITA. Jika berencana tiba lebih awal atau larut malam, silakan tulis di kolom permintaan khusus saat memesan.',
                ],
                [
                    'q' => 'Apakah kamar dilengkapi air hangat dan Wi-Fi?',
                    'a' => 'Ya, seluruh unit kamar kami dilengkapi kamar mandi pribadi dengan water heater (air hangat), akses Wi-Fi gratis, serta area parkir untuk motor dan mobil.',
                ],
                [
                    'q' => 'Bagaimana cara pembayaran setelah memilih kamar?',
                    'a' => 'Anda bisa langsung membayar secara online melalui QRIS, Virtual Account Bank (BCA, BNI, BRI, Mandiri), atau E-Wallet (GoPay/ShopeePay). Status pesanan langsung terverifikasi otomatis dan Anda memperoleh bukti booking digital.',
                ],
                [
                    'q' => 'Apakah bisa bertanya dulu ke admin sebelum memesan?',
                    'a' => 'Tentu! Anda dapat menekan tombol "Tanya WA" kapan saja untuk menanyakan kondisi kamar, rute menuju lokasi, atau pemesanan rombongan.',
                ],
            ];
        @endphp

        <div class="space-y-3">
            @foreach ($faqs as $faq)
                <details class="group bg-white rounded-2xl border border-sand-200 p-4 sm:p-5">
                    <summary class="flex items-center justify-between gap-3 cursor-pointer list-none font-semibold text-sm sm:text-base text-forest-950">
                        <span>{{ $faq['q'] }}</span>
                        <span class="w-6 h-6 rounded-full bg-sand-100 text-forest-900 flex items-center justify-center shrink-0 group-open:rotate-45 transition">
                            +
                        </span>
                    </summary>
                    <p class="mt-3 pt-3 border-t border-sand-100 text-xs sm:text-sm text-stone-600 leading-relaxed">
                        {{ $faq['a'] }}
                    </p>
                </details>
            @endforeach
        </div>
    </section>

    {{-- 8. FINAL CTA BANNER --}}
    <section class="max-w-6xl mx-auto px-4 sm:px-6 pt-14 sm:pt-20">
        <div class="bg-sand-100 border border-sand-200 rounded-3xl p-6 sm:p-10 text-center">
            <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-teak-600 block mb-2">Rencanakan Staycation Anda</span>
            <h2 class="font-serif text-2xl sm:text-3xl font-bold text-forest-950 mb-3">
                Siap Menikmati Pagi Sejuk di Bedugul?
            </h2>
            <p class="text-xs sm:text-sm text-stone-600 max-w-lg mx-auto mb-6">
                Amankan tanggal menginap Anda langsung lewat website resmi Pondok Kakyang—proses cepat kurang dari 2 menit.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="#cek-tanggal"
                   class="w-full sm:w-auto px-6 py-3 rounded-xl bg-forest-900 hover:bg-forest-800 text-white font-bold text-sm transition shadow-sm">
                    Cek Ketersediaan Sekarang
                </a>
                <a href="https://wa.me/{{ config('pondok.whatsapp_number') }}?text={{ urlencode('Halo Admin Pondok Kakyang Bedugul, saya ingin menanyakan ketersediaan kamar.') }}"
                   target="_blank" rel="noopener noreferrer"
                   class="w-full sm:w-auto px-6 py-3 rounded-xl border border-sand-200 bg-white hover:bg-sand-50 text-forest-950 font-bold text-sm transition">
                    Chat WhatsApp Admin
                </a>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    (function () {
        const checkIn = document.getElementById('hero_check_in');
        const checkOut = document.getElementById('hero_check_out');
        if (!checkIn || !checkOut) return;

        checkIn.addEventListener('change', function () {
            if (!checkIn.value) return;
            const nextDay = new Date(checkIn.value);
            nextDay.setDate(nextDay.getDate() + 1);
            const minOut = nextDay.toISOString().split('T')[0];
            checkOut.min = minOut;
            if (!checkOut.value || checkOut.value <= checkIn.value) {
                checkOut.value = minOut;
            }
        });
    })();
</script>
@endpush
