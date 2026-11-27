@extends('layouts.app')

@section('title', 'Daftar Kamar & Layanan — ' . config('pondok.name'))

@section('content')
    @php
        $today = \Carbon\Carbon::today()->format('Y-m-d');
        $defaultCheckIn = \Carbon\Carbon::today()->addDay()->format('Y-m-d');
        $defaultCheckOut = \Carbon\Carbon::today()->addDays(2)->format('Y-m-d');
    @endphp

    <section class="bg-forest-950 text-white py-10 sm:py-14">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-sand-200 hover:text-white mb-4">
                &larr; Kembali ke Beranda
            </a>
            <h1 class="font-serif text-3xl sm:text-4xl font-semibold mb-2">Kamar &amp; Layanan Pondok</h1>
            <p class="text-sm sm:text-base text-sand-100/80 max-w-xl">
                Pilih unit pondok kayu atau kabin keluarga sesuai kebutuhan Anda, lalu tentukan tanggal menginap untuk pembayaran langsung.
            </p>

            <form action="{{ route('availability') }}" method="GET"
                  class="mt-6 bg-white/95 backdrop-blur text-stone-800 rounded-2xl p-3.5 sm:p-4 grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-3 items-end shadow-xl max-w-4xl">
                <div>
                    <label for="list_check_in" class="block text-[10px] font-semibold uppercase tracking-wider text-stone-500 mb-1">Check-in</label>
                    <input type="date" id="list_check_in" name="check_in" min="{{ $today }}" value="{{ $defaultCheckIn }}" required
                           class="w-full px-3 py-2.5 rounded-xl border border-sand-200 bg-sand-50 text-xs sm:text-sm font-medium">
                </div>
                <div>
                    <label for="list_check_out" class="block text-[10px] font-semibold uppercase tracking-wider text-stone-500 mb-1">Check-out</label>
                    <input type="date" id="list_check_out" name="check_out" min="{{ $defaultCheckIn }}" value="{{ $defaultCheckOut }}" required
                           class="w-full px-3 py-2.5 rounded-xl border border-sand-200 bg-sand-50 text-xs sm:text-sm font-medium">
                </div>
                <div>
                    <label for="list_guests" class="block text-[10px] font-semibold uppercase tracking-wider text-stone-500 mb-1">Tamu</label>
                    <select id="list_guests" name="guests" class="w-full px-3 py-2.5 rounded-xl border border-sand-200 bg-sand-50 text-xs sm:text-sm font-medium">
                        <option value="1">1 Tamu</option>
                        <option value="2" selected>2 Tamu</option>
                        <option value="3">3 Tamu</option>
                        <option value="4">4 Tamu</option>
                    </select>
                </div>
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-forest-900 hover:bg-forest-800 text-white text-xs sm:text-sm font-semibold transition cursor-pointer h-[42px]">
                    Filter Tersedia
                </button>
            </form>
        </div>
    </section>

    {{-- Daftar Kamar --}}
    <section class="max-w-6xl mx-auto px-4 sm:px-6 pt-10 sm:pt-12">
        <div class="mb-6">
            <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-teak-600 block mb-1">Akomodasi</span>
            <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-forest-950">Pilihan Unit Pondok</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($rooms as $room)
                <x-room-card :room="$room" />
            @empty
                <div class="col-span-full bg-white rounded-2xl p-8 text-center border border-sand-200 text-stone-500">
                    Belum ada kamar aktif saat ini.
                </div>
            @endforelse
        </div>
    </section>

    {{-- Produk & Layanan Tambahan --}}
    <section class="max-w-6xl mx-auto px-4 sm:px-6 pt-14 sm:pt-16">
        <div class="mb-6">
            <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-teak-600 block mb-1">Layanan &amp; Produk Lokal</span>
            <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-forest-950">Tersedia Selama Menginap</h2>
        </div>

        @php
            $products = [
                [
                    'name' => 'Kuliner Hangat Pondok',
                    'price' => 'Mulai Rp 25.000',
                    'desc' => 'Sajian rumahan hangat seperti mujair nyat-nyat khas Bali, nasi goreng, capcay, serta teh panas dan pisang goreng.',
                ],
                [
                    'name' => 'Paket Api Unggun & Kopi Bedugul',
                    'price' => 'Request ke Admin',
                    'desc' => 'Nikmati malam sejuk Bedugul dengan seduhan kopi lokal hangat dan camilan di area taman bersama keluarga.',
                ],
                [
                    'name' => 'Sewa Motor & Info Wisata',
                    'price' => 'Mulai Rp 85.000 / hari',
                    'desc' => 'Eksplorasi Danau Beratan, Kebun Raya Bedugul, dan kebun stroberi Candikuning dengan mudah dari penginapan.',
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
            @foreach ($products as $item)
                <div class="bg-white rounded-2xl p-5 border border-sand-200 shadow-sm flex flex-col justify-between">
                    <div>
                        <span class="inline-block px-2.5 py-1 rounded-full bg-forest-100 text-forest-800 text-[11px] font-semibold mb-3">
                            {{ $item['price'] }}
                        </span>
                        <h3 class="font-serif text-lg font-semibold text-forest-950 mb-1.5">{{ $item['name'] }}</h3>
                        <p class="text-xs sm:text-sm text-stone-600 leading-relaxed">{{ $item['desc'] }}</p>
                    </div>
                    <a href="https://wa.me/{{ config('pondok.whatsapp_number') }}?text={{ urlencode('Halo Admin Pondok Kakyang, saya ingin bertanya tentang ' . $item['name']) }}"
                       target="_blank" rel="noopener noreferrer"
                       class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-forest-800 hover:text-forest-950">
                        Tanya via WhatsApp &rarr;
                    </a>
                </div>
            @endforeach
        </div>
    </section>
@endsection

@push('scripts')
<script>
    (function () {
        const checkIn = document.getElementById('list_check_in');
        const checkOut = document.getElementById('list_check_out');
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
